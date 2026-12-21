<<<<<<< HEAD
=======
<<<<<<< HEAD
<?php
require_once __DIR__ . '/db.php';

function order_json_path() {
    return __DIR__ . '/orders.json';
}

function order_has_column($column) {
    global $conn;
    if (!$conn) {
        return false;
    }

    $col = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE '{$col}'");
    return ($res && mysqli_num_rows($res) > 0);
}

function getAll() {
    global $conn;
    $rows = array();

    if ($conn) {
        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = order_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $decoded = json_decode((string)$data, true);
    return is_array($decoded) ? $decoded : array();
}

function saveAll($rows) {
    $file = order_json_path();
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
        $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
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

    $all = getAll();
    foreach ($all as $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            return $row;
        }
    }

    return null;
}

function update($id, $data) {
    global $conn;
    $id = (int)$id;

    $existing = getById($id);
    if ($existing === null) {
        return false;
    }

    $rider  = isset($data['rider']) ? (string)$data['rider'] : (string)($existing['rider'] ?? '');
    $status = isset($data['status']) ? (string)$data['status'] : (string)($existing['status'] ?? 'Pending');

    $ok = false;

    if ($conn) {
        if (order_has_column('rider')) {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET rider = ?, status = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssi", $rider, $status, $id);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "si", $status, $id);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }

    $rows = getAll();
    foreach ($rows as $i => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            $rows[$i]['rider']  = $rider;
            $rows[$i]['status'] = $status;
            break;
        }
    }
    saveAll($rows);

    return $ok;
}

function total() {
    global $conn;
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            return (int)($row['total'] ?? 0);
        }
    }

    return count(getAll());
}


function ph_order_get_all() {
    $rows = getAll();
    $mapped = array();

    foreach ($rows as $row) {
        $mapped[] = array(
            'id'           => (string)($row['id'] ?? ''),
            'customer'     => (string)($row['customer'] ?? ($row['customer_name'] ?? 'Customer')),
            'type'         => (string)($row['type'] ?? ($row['delivery_type'] ?? 'Home delivery')),
            'prescription' => (string)($row['prescription'] ?? ($row['prescription_status'] ?? 'Pending')),
            'payment'      => (string)($row['payment'] ?? ($row['payment_status'] ?? 'Awaiting')),
            'status'       => (string)($row['status'] ?? 'On hold'),
        );
    }

    return $mapped;
}

function ph_order_update_status($id, $newStatus) {
    global $conn;
    $id = (int)$id;
    $status = (string)$newStatus;

    if ($id <= 0) {
        return false;
    }

    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>

?>
=======
>>>>>>> origin/main
<?php
require_once __DIR__ . '/db.php';

function order_json_path() {
    return __DIR__ . '/orders.json';
}

function order_has_column($column) {
    global $conn;
    if (!$conn) {
        return false;
    }

    $col = mysqli_real_escape_string($conn, $column);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE '{$col}'");
    return ($res && mysqli_num_rows($res) > 0);
}

function getAll() {
    global $conn;
    $rows = array();

    if ($conn) {
        $sql = "SELECT * FROM orders ORDER BY id DESC";
        $res = mysqli_query($conn, $sql);
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = order_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $decoded = json_decode((string)$data, true);
    return is_array($decoded) ? $decoded : array();
}

function saveAll($rows) {
    $file = order_json_path();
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
        $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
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

    $all = getAll();
    foreach ($all as $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            return $row;
        }
    }

    return null;
}

function update($id, $data) {
    global $conn;
    $id = (int)$id;

    $existing = getById($id);
    if ($existing === null) {
        return false;
    }

    $rider  = isset($data['rider']) ? (string)$data['rider'] : (string)($existing['rider'] ?? '');
    $status = isset($data['status']) ? (string)$data['status'] : (string)($existing['status'] ?? 'Pending');

    $ok = false;

    if ($conn) {
        if (order_has_column('rider')) {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET rider = ?, status = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssi", $rider, $status, $id);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "si", $status, $id);
                $ok = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }

    $rows = getAll();
    foreach ($rows as $i => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            $rows[$i]['rider']  = $rider;
            $rows[$i]['status'] = $status;
            break;
        }
    }
    saveAll($rows);

    return $ok;
}

function total() {
    global $conn;
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            return (int)($row['total'] ?? 0);
        }
    }

    return count(getAll());
}


function ph_order_get_all() {
    $rows = getAll();
    $mapped = array();

    foreach ($rows as $row) {
        $mapped[] = array(
            'id'           => (string)($row['id'] ?? ''),
            'customer'     => (string)($row['customer'] ?? ($row['customer_name'] ?? 'Customer')),
            'type'         => (string)($row['type'] ?? ($row['delivery_type'] ?? 'Home delivery')),
            'prescription' => (string)($row['prescription'] ?? ($row['prescription_status'] ?? 'Pending')),
            'payment'      => (string)($row['payment'] ?? ($row['payment_status'] ?? 'Awaiting')),
            'status'       => (string)($row['status'] ?? 'On hold'),
        );
    }

    return $mapped;
}

function ph_order_update_status($id, $newStatus) {
    global $conn;
    $id = (int)$id;
    $status = (string)$newStatus;

    if ($id <= 0) {
        return false;
    }

    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok;
}
?>

?>
<<<<<<< HEAD
=======
>>>>>>> origin/main
>>>>>>> origin/main
