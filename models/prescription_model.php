<?php
require_once __DIR__ . '/db.php';

function prescription_json_path() {
    return __DIR__ . '/prescriptions.json';
}

function prescription_has_table() {
    global $conn;
    if (!$conn) {
        return false;
    }

    $res = mysqli_query($conn, "SHOW TABLES LIKE 'prescriptions'");
    return ($res && mysqli_num_rows($res) > 0);
}

function getAll() {
    global $conn;
    $rows = array();

    if ($conn && prescription_has_table()) {
        $sql = "SELECT * FROM prescriptions ORDER BY id DESC";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = prescription_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $decoded = json_decode((string)$data, true);
    return is_array($decoded) ? $decoded : array();
}

function saveAll($rows) {
    $file = prescription_json_path();
    $json = json_encode(array_values($rows));
    if ($json === false) {
        return false;
    }
    return file_put_contents($file, $json) !== false;
}

function getById($id) {
    global $conn;
    $id = (int)$id;

    if ($conn && prescription_has_table()) {
        $stmt = mysqli_prepare($conn, "SELECT * FROM prescriptions WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $res = mysqli_stmt_get_result($stmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                mysqli_stmt_close($stmt);
                if ($row) {
                    return $row;
                }
            } else {
                mysqli_stmt_close($stmt);
            }
        }
    }

    $rows = getAll();
    foreach ($rows as $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            return $row;
        }
    }

    return null;
}

function save($data) {
    global $conn;

    $rows = getAll();
    $newId = empty($rows) ? 1 : max(array_column($rows, 'id')) + 1;

    $record = array(
        'id'          => $newId,
        'order_id'    => (string)($data['order_id'] ?? ''),
        'medicine'    => (string)($data['medicine'] ?? ''),
        'doctor'      => (string)($data['doctor'] ?? ''),
        'doctor_reg'  => (string)($data['doctor_reg'] ?? ''),
        'issue_date'  => (string)($data['issue_date'] ?? ''),
        'valid_until' => (string)($data['valid_until'] ?? ''),
        'file_path'   => (string)($data['file_path'] ?? ''),
        'note'        => (string)($data['note'] ?? ''),
        'uploaded'    => (string)($data['uploaded'] ?? date('Y-m-d')),
        'status'      => (string)($data['status'] ?? 'Pending')
    );

    if ($conn && prescription_has_table()) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO prescriptions (order_id, medicine, doctor, doctor_reg, issue_date, valid_until, file_path, note, uploaded, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssssssssss",
                $record['order_id'],
                $record['medicine'],
                $record['doctor'],
                $record['doctor_reg'],
                $record['issue_date'],
                $record['valid_until'],
                $record['file_path'],
                $record['note'],
                $record['uploaded'],
                $record['status']
            );
            $ok = mysqli_stmt_execute($stmt);
            $insertId = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            if ($ok && $insertId > 0) {
                $record['id'] = (int)$insertId;
            }
        }
    }

    $rows[] = $record;
    return saveAll($rows);
}

function update($id, $data) {
    global $conn;
    $id = (int)$id;

    $existing = getById($id);
    if ($existing === null) {
        return false;
    }

    $status = isset($data['status']) ? (string)$data['status'] : (string)($existing['status'] ?? 'Pending');
    $note   = isset($data['note']) ? (string)$data['note'] : (string)($existing['note'] ?? '');

    if ($conn && prescription_has_table()) {
        $stmt = mysqli_prepare($conn, "UPDATE prescriptions SET status = ?, note = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssi", $status, $note, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    $rows = getAll();
    foreach ($rows as $key => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            $rows[$key]['status'] = $status;
            $rows[$key]['note']   = $note;
            saveAll($rows);
            return true;
        }
    }

    return false;
}

function delete($id) {
    global $conn;
    $id = (int)$id;

    if ($conn && prescription_has_table()) {
        $stmt = mysqli_prepare($conn, "DELETE FROM prescriptions WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    $rows = getAll();
    foreach ($rows as $key => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            unset($rows[$key]);
            return saveAll($rows);
        }
    }

    return false;
}

function total() {
    global $conn;
    if ($conn && prescription_has_table()) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM prescriptions");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            return (int)($row['total'] ?? 0);
        }
    }

    return count(getAll());
}
?>
