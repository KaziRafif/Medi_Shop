<?php
session_start();

if (!isset($_SESSION['pharmacist_rx_records']) || !is_array($_SESSION['pharmacist_rx_records'])) {
    $_SESSION['pharmacist_rx_records'] = [
        ['id' => '1042', 'medicine' => 'Amoxicillin 500mg', 'customer' => 'Siyam', 'quantity' => 10, 'doctor' => 'Dr. Arif Mahmud, BMDC-22814', 'status' => 'Pending'],
        ['id' => '1043', 'medicine' => 'Napa 500mg',        'customer' => 'Rafi',  'quantity' => 20, 'doctor' => 'Dr. Karim, BMDC-19421',       'status' => 'Verified'],
        ['id' => '1044', 'medicine' => 'Cough syrup',       'customer' => 'Sakib', 'quantity' => 2,  'doctor' => 'Dr. Nadia, BMDC-30211',       'status' => 'Rejected'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'verify_prescriptions') {
        header("Location: ../controllers/pharmacistprescriptions_controllers.php");
        exit();
    }
    if ($action === 'set_limits') {
        header("Location: ../controllers/pharmacistpurchaselimit_controllers.php");
        exit();
    }
    if ($action === 'confirm_payment') {
        header("Location: ../controllers/pharmacistpayments_controllers.php");
        exit();
    }
}

$records = $_SESSION['pharmacist_rx_records'];
$pendingRx = 0;
$verifiedToday = 0;
foreach ($records as $r) {
    if (($r['status'] ?? '') === 'Pending') $pendingRx++;
    if (($r['status'] ?? '') === 'Verified') $verifiedToday++;
}

$limitsCount = isset($_SESSION['pharmacist_limits']) && is_array($_SESSION['pharmacist_limits'])
    ? count($_SESSION['pharmacist_limits'])
    : 3;

$awaitingPayments = 0;
if (isset($_SESSION['pharmacist_payments']) && is_array($_SESSION['pharmacist_payments'])) {
    foreach ($_SESSION['pharmacist_payments'] as $p) {
        if (($p['status'] ?? '') === 'Awaiting') $awaitingPayments++;
    }
} else {
    $awaitingPayments = 2;
}

$_SESSION['pharmacist_dashboard_view_data'] = [
    'pharmacist_name'  => $_SESSION['pharmacist_profile']['full_name'] ?? 'Siyam',
    'pendingRx'        => $pendingRx,
    'limitsSet'        => $limitsCount,
    'awaitingPayments' => $awaitingPayments,
    'verifiedToday'    => $verifiedToday,
    'recentRecords'    => $records,
];

header("Location: ../views/PharmacistDashboard.php");
exit();
