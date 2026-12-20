<?php
require_once __DIR__ . '/db.php';

function med_json_path() {
    return __DIR__ . '/medicines.json';
}

function getAll() {
    global $conn;
    $rows = array();

    if ($conn) {
        $res = mysqli_query($conn, "SELECT * FROM medicines ORDER BY id DESC");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = med_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $decoded = json_decode((string)$data, true);
    return is_array($decoded) ? $decoded : array();
}

function saveAll($rows) {
    $file = med_json_path();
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
        $stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE id = ?");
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

    foreach (getAll() as $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            return $row;
        }
    }

    return null;
}

function save($data) {
    global $conn;
    if (!$conn) {
        return false;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO medicines (name, category, vendor, price, stock, expiry, low_stock, description, image)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) {
        return false;
    }

    $name   = (string)$data['name'];
    $cat    = (string)$data['category'];
    $vendor = (string)$data['vendor'];
    $price  = (string)$data['price'];
    $stock  = (int)$data['stock'];
    $expiry = (string)$data['expiry'];
    $low    = (int)($data['low_stock'] ?? 10);
    $desc   = (string)($data['description'] ?? '');
    $img    = (string)($data['image'] ?? '');

    mysqli_stmt_bind_param($stmt, "ssssisiss", $name, $cat, $vendor, $price, $stock, $expiry, $low, $desc, $img);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        saveAll(getAll());
    }

    return $ok;
}

function update($id, $data) {
    global $conn;
    if (!$conn) {
        return false;
    }

    $id = (int)$id;
    $existing = getById($id);
    if ($existing === null) {
        return false;
    }

    $img = !empty($data['image']) ? (string)$data['image'] : (string)($existing['image'] ?? '');

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE medicines
         SET name = ?, category = ?, vendor = ?, price = ?, stock = ?, expiry = ?, low_stock = ?, description = ?, image = ?
         WHERE id = ?"
    );
    if (!$stmt) {
        return false;
    }

    $name   = (string)$data['name'];
    $cat    = (string)$data['category'];
    $vendor = (string)$data['vendor'];
    $price  = (string)$data['price'];
    $stock  = (int)$data['stock'];
    $expiry = (string)$data['expiry'];
    $low    = (int)($data['low_stock'] ?? 10);
    $desc   = (string)($data['description'] ?? '');

    mysqli_stmt_bind_param($stmt, "ssssisissi", $name, $cat, $vendor, $price, $stock, $expiry, $low, $desc, $img, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        saveAll(getAll());
    }

    return $ok;
}

function med_delete($id) {
    global $conn;
    if (!$conn) {
        return false;
    }

    $id = (int)$id;
    $stmt = mysqli_prepare($conn, "DELETE FROM medicines WHERE id = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($ok && $affected > 0) {
        saveAll(getAll());
        return true;
    }

    return false;
}

function total() {
    global $conn;
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM medicines");
        $row = $res ? mysqli_fetch_assoc($res) : null;
        return (int)($row['total'] ?? 0);
    }

    return count(getAll());
}

function lowStockCount() {
    global $conn;
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM medicines WHERE stock <= low_stock");
        $row = $res ? mysqli_fetch_assoc($res) : null;
        return (int)($row['total'] ?? 0);
    }

    return 0;
}
?>
