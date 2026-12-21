<?php
require_once __DIR__ . '/db.php';

function limit_json_path() {
    return __DIR__ . '/purchase_limits.json';
}

function getAll() {
    global $conn;

    if ($conn) {
        $rows = array();
        $sql = "SELECT id, medicine, customer, max_qty, period FROM purchase_limits ORDER BY id DESC";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = limit_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $rows = json_decode((string)$data, true);
    return is_array($rows) ? $rows : array();
}

function saveAll($rows) {
    $file = limit_json_path();
    $json = json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }

    return file_put_contents($file, $json, LOCK_EX) !== false;
}

function getById($id) {
    global $conn;
    $id = (int)$id;

    if ($conn) {
        $sql = "SELECT id, medicine, customer, max_qty, period FROM purchase_limits WHERE id = $id LIMIT 1";
        $res = mysqli_query($conn, $sql);
        if ($res && mysqli_num_rows($res) > 0) {
            return mysqli_fetch_assoc($res);
        }
    }

    foreach (getAll() as $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            return $row;
        }
    }
    return null;
}

function save($data) {
    global $conn;

    $medicine = (string)($data['medicine'] ?? '');
    $customer = (string)($data['customer'] ?? '');
    $max_qty  = (int)($data['max_qty'] ?? 0);
    $period   = (string)($data['period'] ?? '');

    $dbOk = false;
    $insertId = 0;

    if ($conn) {
        $medEsc  = mysqli_real_escape_string($conn, $medicine);
        $custEsc = mysqli_real_escape_string($conn, $customer);
        $perEsc  = mysqli_real_escape_string($conn, $period);

        $sql = "INSERT INTO purchase_limits (medicine, customer, max_qty, period)
                VALUES ('$medEsc', '$custEsc', $max_qty, '$perEsc')";
        $dbOk = mysqli_query($conn, $sql);
        if ($dbOk) {
            $insertId = (int)mysqli_insert_id($conn);
        }
    }

    $rows = getAll();
    $newId = $insertId > 0 ? $insertId : (empty($rows) ? 1 : max(array_column($rows, 'id')) + 1);

    $rows[] = array(
        'id'       => $newId,
        'medicine' => $medicine,
        'customer' => $customer,
        'max_qty'  => $max_qty,
        'period'   => $period
    );
    saveAll($rows);

    return $conn ? $dbOk : true;
}

function update($id, $data) {
    global $conn;
    $id = (int)$id;

    $existing = getById($id);
    if ($existing === null) {
        return false;
    }

    $medicine = isset($data['medicine']) ? (string)$data['medicine'] : (string)$existing['medicine'];
    $customer = isset($data['customer']) ? (string)$data['customer'] : (string)$existing['customer'];
    $max_qty  = isset($data['max_qty']) ? (int)$data['max_qty'] : (int)$existing['max_qty'];
    $period   = isset($data['period']) ? (string)$data['period'] : (string)$existing['period'];

    $dbOk = false;
    if ($conn) {
        $medEsc  = mysqli_real_escape_string($conn, $medicine);
        $custEsc = mysqli_real_escape_string($conn, $customer);
        $perEsc  = mysqli_real_escape_string($conn, $period);

        $sql = "UPDATE purchase_limits
                SET medicine = '$medEsc', customer = '$custEsc', max_qty = $max_qty, period = '$perEsc'
                WHERE id = $id";
        $dbOk = mysqli_query($conn, $sql);
    }

    $rows = getAll();
    foreach ($rows as $key => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            $rows[$key]['medicine'] = $medicine;
            $rows[$key]['customer'] = $customer;
            $rows[$key]['max_qty']  = $max_qty;
            $rows[$key]['period']   = $period;
            saveAll($rows);
            break;
        }
    }

    return $conn ? $dbOk : true;
}

function delete($id) {
    global $conn;
    $id = (int)$id;

    $dbOk = false;
    if ($conn) {
        $sql = "DELETE FROM purchase_limits WHERE id = $id";
        $dbOk = mysqli_query($conn, $sql);
    }

    $rows = getAll();
    foreach ($rows as $key => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            unset($rows[$key]);
            saveAll($rows);
            break;
        }
    }

    return $conn ? $dbOk : true;
}

function total() {
    global $conn;
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM purchase_limits");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            return (int)($row['total'] ?? 0);
        }
    }
    return count(getAll());
}

function limit_get_all() { return getAll(); }
function limit_get_by_id($id) { return getById($id); }
function limit_create($data) { return save($data); }
function limit_update($id, $data) { return update($id, $data); }
function limit_delete($id) { return delete($id); }
?>
