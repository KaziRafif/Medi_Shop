<?php
session_start();

if (!isset($_SESSION['pharmacists']) || !is_array($_SESSION['pharmacists'])) {
    $_SESSION['pharmacists'] = [
        [
            'id'      => 1,
            'name'    => 'Dr. Rafi',
            'license' => '58964',
            'email'   => 'rafi@gmail.com',
            'status'  => 'Pending',
        ],
        [
            'id'      => 2,
            'name'    => 'sifa',
            'license' => '55888',
            'email'   => 'sifa@gmail.com',
            'status'  => 'Active',
        ],
    ];
}


if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $action = trim($_GET['action']);
    $id     = (int)$_GET['id'];
    $found  = false;

    foreach ($_SESSION['pharmacists'] as $i => $pharmacist) {
        if ((int)$pharmacist['id'] === $id) {
            $found = true;

            if ($action === 'approve') {
                $_SESSION['pharmacists'][$i]['status'] = 'Active';
                $_SESSION['success'] = "Pharmacist approved successfully.";
            } elseif ($action === 'reject') {
                $_SESSION['pharmacists'][$i]['status'] = 'Rejected';
                $_SESSION['success'] = "Pharmacist rejected.";
            } elseif ($action === 'suspend') {
                $_SESSION['pharmacists'][$i]['status'] = 'Suspended';
                $_SESSION['success'] = "Pharmacist suspended.";
            } else {
                $_SESSION['error'] = "Invalid action.";
            }

            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Pharmacist not found.";
    }

    header("Location: ../views/AdminPharmacist.php");
    exit();
}

$_SESSION['pharmacists_view_data'] = $_SESSION['pharmacists'];

header("Location: ../views/AdminPharmacist.php");
exit();
