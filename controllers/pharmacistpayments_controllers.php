<?php
session_start();

if (!isset($_SESSION['pharmacist_payments']) || !is_array($_SESSION['pharmacist_payments'])) {
    $_SESSION['pharmacist_payments'] = [
        ['id' => '1042', 'customer' => 'Siyam', 'amount' => '৳ 340', 'method' => 'bKash',          'trx_id' => '8F2K91LQ', 'status' => 'Awaiting'],
        ['id' => '1044', 'customer' => 'Sakib', 'amount' => '৳ 120', 'method' => 'Nagad',          'trx_id' => '7D1X44PA', 'status' => 'Awaiting'],
        ['id' => '1043', 'customer' => 'Rafi',  'amount' => '৳ 85',  'method' => 'Cash on pickup', 'trx_id' => '-',        'status' => 'Confirmed'],
    ];
}

if (isset($_GET['action'], $_GET['id'])) {
    $action = $_GET['action'];
    $id     = (string)$_GET['id'];
    foreach ($_SESSION['pharmacist_payments'] as &$p) {
        if ((string)$p['id'] === $id) {
            if ($action === 'confirm') {
                $p['status'] = 'Confirmed';
                $_SESSION['success'] = "Payment for order #$id confirmed.";
            } elseif ($action === 'reject') {
                $p['status'] = 'Rejected';
                $_SESSION['success'] = "Payment for order #$id rejected.";
            }
            break;
        }
    }
    unset($p);
    header("Location: ../controllers/pharmacistpayments_controllers.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_payment'])) {
    $trx_id = trim($_POST['trx_id'] ?? '');
    $act    = ($_POST['payment_action'] ?? 'confirm') === 'reject' ? 'Rejected' : 'Confirmed';

    if ($trx_id === '') {
        $_SESSION['error'] = "Transaction ID is required.";
        header("Location: ../controllers/pharmacistpayments_controllers.php");
        exit();
    }

    $updated = false;
    foreach ($_SESSION['pharmacist_payments'] as &$p) {
        if (strcasecmp((string)$p['trx_id'], $trx_id) === 0) {
            $p['status'] = $act;
            $updated = true;
            break;
        }
    }
    unset($p);

    if ($updated) {
        $_SESSION['success'] = "Transaction $trx_id marked as $act.";
    } else {
        $_SESSION['error'] = "Transaction ID not found.";
    }

    header("Location: ../controllers/pharmacistpayments_controllers.php");
    exit();
}

$filter = strtolower(trim($_GET['status'] ?? 'all'));
if (!in_array($filter, ['all', 'pending', 'confirmed'], true)) {
    $filter = 'all';
}

$rows = $_SESSION['pharmacist_payments'];
if ($filter === 'pending') {
    $rows = array_values(array_filter($rows, fn($r) => ($r['status'] ?? '') === 'Awaiting'));
} elseif ($filter === 'confirmed') {
    $rows = array_values(array_filter($rows, fn($r) => ($r['status'] ?? '') === 'Confirmed'));
}

$_SESSION['payments_view_data'] = $rows;
$_SESSION['payment_filter']   = $filter;

header("Location: ../views/PharmacistPayments.php");
exit();
