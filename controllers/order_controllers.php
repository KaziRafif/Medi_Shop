<<<<<<< HEAD
<?php
session_start();
require_once __DIR__ . '/../models/order_model.php';

function order_riders_for_type($type) {
    if ($type === 'Pickup') {
        return array('Not needed');
    }
    return array('Raju', 'Ratul', 'Rahul');
}

function order_statuses_for_type($type) {
    if ($type === 'Pickup') {
        return array('Ready', 'Pending');
    }
    return array('Pending', 'Ready', 'On the Way', 'Delivered');
}

function order_prepare_rows($rows) {
    $prepared = array();
    foreach ($rows as $row) {
        $type = isset($row['type']) && $row['type'] !== '' ? (string)$row['type'] : 'Home delivery';
        $row['type']     = $type;
        $row['rider']    = isset($row['rider']) && $row['rider'] !== '' ? (string)$row['rider'] : ($type === 'Pickup' ? 'Not needed' : 'Raju');
        $row['status']   = isset($row['status']) && $row['status'] !== '' ? (string)$row['status'] : 'Pending';
        $row['riders']   = order_riders_for_type($type);
        $row['statuses'] = order_statuses_for_type($type);
        $prepared[] = $row;
    }
    return $prepared;
}

$orders = order_prepare_rows(getAll());
$errors = array();
$search = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;

    $order_id = isset($_POST['order_id']) ? trim((string)$_POST['order_id']) : '';
    $status   = isset($_POST['status']) ? trim((string)$_POST['status']) : '';
    $rider    = isset($_POST['rider']) ? trim((string)$_POST['rider']) : '';

    $found = false;

    foreach ($orders as $order) {
        if ((string)($order['id'] ?? '') === $order_id) {
            $found = true;

            if ($status === '' || !in_array($status, $order['statuses'], true)) {
                $errors[] = "Invalid status selected for order #" . $order_id . ".";
            }

            if ($order['type'] === 'Home delivery') {
                if ($rider === '' || !in_array($rider, $order['riders'], true)) {
                    $errors[] = "Invalid rider selected for order #" . $order_id . ".";
                }
            } else {
                $rider = 'Not needed';
            }

            if (empty($errors)) {
                if (update((int)$order_id, array('rider' => $rider, 'status' => $status))) {
                    $_SESSION['success'] = "Order #" . $order_id . " updated successfully.";
                } else {
                    $dbErr = $conn ? mysqli_error($conn) : 'No DB connection';
                    $_SESSION['error'] = "Update failed for order #" . $order_id . ". " . $dbErr;
                }
            } else {
                $_SESSION['errors'] = $errors;
            }

            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Order not found.";
    }

    $_SESSION['orders_view_data'] = order_prepare_rows(getAll());
    header("Location: ../views/AdminOrders.php");
    exit();
}

$filtered_orders = $orders;
if (array_key_exists('search', $_GET)) {
    $search = trim((string)$_GET['search']);

    if ($search !== '') {
        $keyword = strtolower($search);
        $filtered_orders = array();

        foreach ($orders as $order) {
            $id_match       = strpos(strtolower((string)($order['id'] ?? '')), $keyword) !== false;
            $customer_match = strpos(strtolower((string)($order['customer'] ?? '')), $keyword) !== false;
            $type_match     = strpos(strtolower((string)($order['type'] ?? '')), $keyword) !== false;
            $status_match   = strpos(strtolower((string)($order['status'] ?? '')), $keyword) !== false;

            if ($id_match || $customer_match || $type_match || $status_match) {
                $filtered_orders[] = $order;
            }
        }
    }
}

$_SESSION['orders_view_data'] = $filtered_orders;
$_SESSION['order_search']     = $search;

header("Location: ../views/AdminOrders.php");
exit();
=======
<?php
session_start();
require_once __DIR__ . '/../models/order_model.php';

function order_riders_for_type($type) {
    if ($type === 'Pickup') {
        return array('Not needed');
    }
    return array('Raju', 'Ratul', 'Rahul');
}

function order_statuses_for_type($type) {
    if ($type === 'Pickup') {
        return array('Ready', 'Pending');
    }
    return array('Pending', 'Ready', 'On the Way', 'Delivered');
}

function order_prepare_rows($rows) {
    $prepared = array();
    foreach ($rows as $row) {
        $type = isset($row['type']) && $row['type'] !== '' ? (string)$row['type'] : 'Home delivery';
        $row['type']     = $type;
        $row['rider']    = isset($row['rider']) && $row['rider'] !== '' ? (string)$row['rider'] : ($type === 'Pickup' ? 'Not needed' : 'Raju');
        $row['status']   = isset($row['status']) && $row['status'] !== '' ? (string)$row['status'] : 'Pending';
        $row['riders']   = order_riders_for_type($type);
        $row['statuses'] = order_statuses_for_type($type);
        $prepared[] = $row;
    }
    return $prepared;
}

$orders = order_prepare_rows(getAll());
$errors = array();
$search = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    global $conn;

    $order_id = isset($_POST['order_id']) ? trim((string)$_POST['order_id']) : '';
    $status   = isset($_POST['status']) ? trim((string)$_POST['status']) : '';
    $rider    = isset($_POST['rider']) ? trim((string)$_POST['rider']) : '';

    $found = false;

    foreach ($orders as $order) {
        if ((string)($order['id'] ?? '') === $order_id) {
            $found = true;

            if ($status === '' || !in_array($status, $order['statuses'], true)) {
                $errors[] = "Invalid status selected for order #" . $order_id . ".";
            }

            if ($order['type'] === 'Home delivery') {
                if ($rider === '' || !in_array($rider, $order['riders'], true)) {
                    $errors[] = "Invalid rider selected for order #" . $order_id . ".";
                }
            } else {
                $rider = 'Not needed';
            }

            if (empty($errors)) {
                if (update((int)$order_id, array('rider' => $rider, 'status' => $status))) {
                    $_SESSION['success'] = "Order #" . $order_id . " updated successfully.";
                } else {
                    $dbErr = $conn ? mysqli_error($conn) : 'No DB connection';
                    $_SESSION['error'] = "Update failed for order #" . $order_id . ". " . $dbErr;
                }
            } else {
                $_SESSION['errors'] = $errors;
            }

            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Order not found.";
    }

    $_SESSION['orders_view_data'] = order_prepare_rows(getAll());
    header("Location: ../views/AdminOrders.php");
    exit();
}

$filtered_orders = $orders;
if (array_key_exists('search', $_GET)) {
    $search = trim((string)$_GET['search']);

    if ($search !== '') {
        $keyword = strtolower($search);
        $filtered_orders = array();

        foreach ($orders as $order) {
            $id_match       = strpos(strtolower((string)($order['id'] ?? '')), $keyword) !== false;
            $customer_match = strpos(strtolower((string)($order['customer'] ?? '')), $keyword) !== false;
            $type_match     = strpos(strtolower((string)($order['type'] ?? '')), $keyword) !== false;
            $status_match   = strpos(strtolower((string)($order['status'] ?? '')), $keyword) !== false;

            if ($id_match || $customer_match || $type_match || $status_match) {
                $filtered_orders[] = $order;
            }
        }
    }
}

$_SESSION['orders_view_data'] = $filtered_orders;
$_SESSION['order_search']     = $search;

header("Location: ../views/AdminOrders.php");
exit();
>>>>>>> origin/main
