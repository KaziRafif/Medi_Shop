<?php
require_once __DIR__ . '/db.php';

function checkout_orders_json_path() {
    return __DIR__ . '/orders.json';
}

function checkout_has_column($column) {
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
        $res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $rows[] = $row;
            }
            return $rows;
        }
    }

    $file = checkout_orders_json_path();
    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);
    $decoded = json_decode((string)$data, true);
    return is_array($decoded) ? $decoded : array();
}

function saveAll($rows) {
    $file = checkout_orders_json_path();
    $json = json_encode(array_values($rows));
    if ($json === false) {
        return false;
    }
    return file_put_contents($file, $json) !== false;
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

    $order = array(
        'id'         => $newId,
        'customer'   => (string)($data['customer'] ?? ''),
        'phone'      => (string)($data['phone'] ?? ''),
        'address'    => (string)($data['address'] ?? ''),
        'city'       => (string)($data['city'] ?? ''),
        'total'      => (string)($data['total'] ?? '0 tk'),
        'payment'    => (string)($data['payment'] ?? 'Cash'),
        'order_date' => (string)($data['order_date'] ?? date('Y-m-d')),
        'status'     => (string)($data['status'] ?? 'Pending'),
        'type'       => (string)($data['type'] ?? 'Home delivery'),
        'rider'      => (string)($data['rider'] ?? 'Raju'),
        'items_count'=> (int)($data['items_count'] ?? 0)
    );

    if ($conn) {
        $hasType  = checkout_has_column('type');
        $hasRider = checkout_has_column('rider');

        if ($hasType && $hasRider) {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (customer, total, payment, order_date, status, type, rider)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssss",
                    $order['customer'],
                    $order['total'],
                    $order['payment'],
                    $order['order_date'],
                    $order['status'],
                    $order['type'],
                    $order['rider']
                );
                mysqli_stmt_execute($stmt);
                $insertId = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt);
                if ($insertId > 0) {
                    $order['id'] = (int)$insertId;
                }
            }
        } else {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (customer, total, payment, order_date, status)
                 VALUES (?, ?, ?, ?, ?)"
            );
            if ($stmt) {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssss",
                    $order['customer'],
                    $order['total'],
                    $order['payment'],
                    $order['order_date'],
                    $order['status']
                );
                mysqli_stmt_execute($stmt);
                $insertId = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt);
                if ($insertId > 0) {
                    $order['id'] = (int)$insertId;
                }
            }
        }
    }

    $rows[] = $order;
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

    if ($conn) {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    $rows = getAll();
    foreach ($rows as $key => $row) {
        if ((int)($row['id'] ?? 0) === $id) {
            $rows[$key]['status'] = $status;
            saveAll($rows);
            return true;
        }
    }

    return false;
}

function delete($id) {
    global $conn;
    $id = (int)$id;

    if ($conn) {
        $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE id = ?");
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
    if ($conn) {
        $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
        if ($res) {
            $row = mysqli_fetch_assoc($res);
            return (int)($row['total'] ?? 0);
        }
    }

    return count(getAll());
}
?>
