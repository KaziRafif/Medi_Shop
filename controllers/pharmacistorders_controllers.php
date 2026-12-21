<?php
session_start();
require_once __DIR__ . '/../models/order_model.php';

if (isset($_GET['handover'])) {
    $id = trim((string)$_GET['handover']);

    if ($id !== '' && ph_order_update_status($id, 'Handed over')) {
        $_SESSION['success'] = "Order #$id marked as handed over.";
    } else {
        $_SESSION['error'] = "Order not found or update failed.";
    }

    header("Location: ../controllers/pharmacistorders_controllers.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $id     = trim((string)($_POST['order_id'] ?? ''));
    $status = trim((string)($_POST['order_status'] ?? 'on_hold'));

    $map = [
        'on_hold'     => 'On hold',
        'ready'       => 'Ready',
        'handed_over' => 'Handed over',
    ];
    $newStatus = $map[$status] ?? 'On hold';

    if ($id !== '' && ph_order_update_status($id, $newStatus)) {
        $_SESSION['success'] = "Order #$id updated to $newStatus.";
    } else {
        $_SESSION['error'] = "Order not found.";
    }

    header("Location: ../controllers/pharmacistorders_controllers.php");
    exit();
}

$_SESSION['pharmacist_orders_view_data'] = ph_order_get_all();
header("Location: ../views/PharmacistOrders.php");
exit();
