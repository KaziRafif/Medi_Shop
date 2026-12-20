<?php
session_start();
require_once __DIR__ . '/../models/purchaselimit_model.php';

if (isset($_GET['delete']) && ctype_digit($_GET['delete'])) {
    if (limit_delete((int)$_GET['delete'])) {
        $_SESSION['success'] = "Purchase limit removed.";
    } else {
        $_SESSION['error'] = "Failed to remove limit.";
    }
    header("Location: ../views/PharmacistPurchaseLimit.php");
    exit();
}

if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $row = limit_get_by_id((int)$_GET['edit']);
    if ($row) {
        $_SESSION['edit_limit'] = [
            'edit_id'  => $row['id'],
            'medicine' => $row['medicine'],
            'customer' => $row['customer'],
            'max_qty'  => $row['max_qty'],
            'period'   => $row['period'],
        ];
    }
    $_SESSION['limits_view_data'] = limit_get_all();
    header("Location: ../views/PharmacistPurchaseLimit.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_limit'])) {
    $edit_id  = trim($_POST['edit_id'] ?? '');
    $medicine = trim($_POST['medicine'] ?? '');
    $customer = trim($_POST['customer'] ?? '');
    $max_qty  = (int)($_POST['max_qty'] ?? 0);
    $period   = trim($_POST['period'] ?? 'Per order');

    $errors = [];
    if ($medicine === '') $errors[] = "Medicine is required.";
    if ($customer === '') $errors[] = "Customer is required.";
    if ($max_qty < 1)     $errors[] = "Maximum quantity must be at least 1.";

    if (!empty($errors)) {
        $_SESSION['errors']    = $errors;
        $_SESSION['old_limit'] = [
            'edit_id'  => $edit_id,
            'medicine' => $medicine,
            'customer' => $customer,
            'max_qty'  => $max_qty,
            'period'   => $period,
        ];
        $_SESSION['limits_view_data'] = limit_get_all();
        header("Location: ../views/PharmacistPurchaseLimit.php");
        exit();
    }

    $payload = [
        'medicine' => $medicine,
        'customer' => $customer,
        'max_qty'  => $max_qty,
        'period'   => $period,
    ];

    if ($edit_id !== '' && ctype_digit($edit_id)) {
        $ok = limit_update((int)$edit_id, $payload);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? "Purchase limit updated." : "Failed to update limit.";
    } else {
        $ok = limit_create($payload);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? "Purchase limit saved." : "Failed to save limit.";
    }

    header("Location: ../views/PharmacistPurchaseLimit.php");
    exit();
}

$_SESSION['limits_view_data'] = limit_get_all();
header("Location: ../views/PharmacistPurchaseLimit.php");
exit();
?>
