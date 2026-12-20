<?php
session_start();

if (!isset($_SESSION['expiring_medicines']) || !is_array($_SESSION['expiring_medicines'])) {
    $_SESSION['expiring_medicines'] = [
        [
            'id'     => 1,
            'name'   => 'Vitamin C',
            'expiry' => 'Dec 2026',
            'qty'    => 60,
        ],
        [
            'id'     => 2,
            'name'   => 'Cough syrup',
            'expiry' => 'Jan 2027',
            'qty'    => 14,
        ],
    ];
}

if (!isset($_SESSION['damaged_options']) || !is_array($_SESSION['damaged_options'])) {
    $_SESSION['damaged_options'] = [
        'Napa 500mg',
        'Vitamin C',
        'Cough syrup',
    ];
}

if (!isset($_SESSION['damaged_reports']) || !is_array($_SESSION['damaged_reports'])) {
    $_SESSION['damaged_reports'] = [];
}

$errors = [];


if (isset($_GET['mark_damaged']) && is_numeric($_GET['mark_damaged'])) {
    $target_id = (int)$_GET['mark_damaged'];
    $found     = false;

    foreach ($_SESSION['expiring_medicines'] as $i => $med) {
        if ((int)$med['id'] === $target_id) {
            $found = true;
            $_SESSION['damaged_reports'][] = [
                'medicine' => (string)$med['name'],
                'quantity' => (int)$med['qty'],
                'reason'   => 'Marked damaged from expiring list',
            ];
            array_splice($_SESSION['expiring_medicines'], $i, 1);
            $_SESSION['success'] = "Medicine marked as damaged.";
            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Medicine not found.";
    }

    header("Location: ../views/AdminExpiryanddamaged.php");
    exit();
}

// Save report action (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicine = isset($_POST['medicine']) ? trim($_POST['medicine']) : '';
    $quantity = isset($_POST['quantity']) ? trim($_POST['quantity']) : '';
    $reason   = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    if ($medicine === '' || !in_array($medicine, $_SESSION['damaged_options'])) {
        $errors[] = "Please select a valid medicine.";
    }

    if ($quantity === '') {
        $errors[] = "Quantity is required.";
    } elseif (!is_numeric($quantity) || (int)$quantity <= 0) {
        $errors[] = "Quantity must be a positive number.";
    }

    if ($reason === '') {
        $errors[] = "Reason is required.";
    }

    $_SESSION['old_damaged_report'] = [
        'medicine' => $medicine,
        'quantity' => $quantity,
        'reason'   => $reason,
    ];

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../views/AdminExpiryanddamaged.php");
        exit();
    }

    $_SESSION['damaged_reports'][] = [
        'medicine' => $medicine,
        'quantity' => (int)$quantity,
        'reason'   => $reason,
    ];

    unset($_SESSION['old_damaged_report']);
    $_SESSION['success'] = "Damaged stock report saved.";
    header("Location: ../views/AdminExpiryanddamaged.php");
    exit();
}

// Load view data for GET
$_SESSION['expiry_view_data'] = [
    'expiring' => $_SESSION['expiring_medicines'],
    'options'  => $_SESSION['damaged_options'],
    'reports'  => $_SESSION['damaged_reports'],
];

header("Location: ../views/AdminExpiryanddamaged.php");
exit();
