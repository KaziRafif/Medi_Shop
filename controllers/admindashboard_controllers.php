<?php
session_start();
require_once __DIR__ . '/../models/medicine_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? trim((string)$_POST['action']) : '';

    if ($action === 'add_medicine') {
        header("Location: ../controllers/adminmedicines_controllers.php");
        exit();
    } elseif ($action === 'add_category') {
        header("Location: ../views/AdminCategories.php");
        exit();
    } elseif ($action === 'manage_orders') {
        header("Location: ../views/AdminOrders.php");
        exit();
    } elseif ($action === 'manage_pharmacists') {
        header("Location: ../views/AdminPharmacist.php");
        exit();
    } else {
        $_SESSION['error'] = "Invalid quick action.";
        header("Location: ../views/Admindeshboard.php");
        exit();
    }
}

global $conn;

$totalMedicines = total();

$registeredUsers = isset($_SESSION['customers']) && is_array($_SESSION['customers'])
    ? count($_SESSION['customers'])
    : 2;

$totalOrders = 0;
$pendingOrders = 0;
$recentOrders = [];

if ($conn) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $totalOrders = (int)$row['c'];
    }

    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM orders WHERE status = 'Pending'");
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $pendingOrders = (int)$row['c'];
    }

    $res = mysqli_query(
        $conn,
        "SELECT id, customer, total, payment, order_date AS date, status
         FROM orders
         ORDER BY id DESC
         LIMIT 5"
    );
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $recentOrders[] = $row;
        }
    }
}


$reviews = isset($_SESSION['reviews']) && is_array($_SESSION['reviews'])
    ? $_SESSION['reviews']
    : [];
$pendingReviews = 0;
foreach ($reviews as $review) {
    if (isset($review['status']) && $review['status'] === 'Pending') {
        $pendingReviews++;
    }
}

$newFeedback = count($reviews);

$expiringSoon = isset($_SESSION['expiring_medicines']) && is_array($_SESSION['expiring_medicines'])
    ? count($_SESSION['expiring_medicines'])
    : 2;

$damagedStock = isset($_SESSION['damaged_reports']) && is_array($_SESSION['damaged_reports'])
    ? count($_SESSION['damaged_reports'])
    : 0;

$_SESSION['dashboard_view_data'] = [
    'totalMedicines'  => $totalMedicines,
    'registeredUsers' => $registeredUsers,
    'totalOrders'     => $totalOrders,
    'pendingOrders'   => $pendingOrders,
    'pendingReviews'  => $pendingReviews,
    'newFeedback'     => $newFeedback,
    'expiringSoon'    => $expiringSoon,
    'damagedStock'    => $damagedStock,
    'recentOrders'    => $recentOrders,
];

header("Location: ../views/Admindeshboard.php");
exit();
