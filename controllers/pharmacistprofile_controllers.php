<?php
session_start();

if (!isset($_SESSION['pharmacist_profile']) || !is_array($_SESSION['pharmacist_profile'])) {
    $_SESSION['pharmacist_profile'] = [
        'full_name'      => 'Siyam',
        'email'          => $_SESSION['email'] ?? 'siyam@medishop.local',
        'phone'          => '01700000000',
        'address'        => 'Dhaka',
        'license_number' => 'PH-1029',
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $license   = trim($_POST['license_number'] ?? '');

    $errors = [];
    if ($full_name === '') $errors[] = "Full name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email address is required.";
    if ($phone === '') $errors[] = "Phone number is required.";
    if ($address === '') $errors[] = "Address is required.";
    if ($license === '') $errors[] = "License number is required.";

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_profile'] = [
            'full_name'      => $full_name,
            'email'          => $email,
            'phone'          => $phone,
            'address'        => $address,
            'license_number' => $license,
        ];
        $_SESSION['profile_view_data'] = $_SESSION['pharmacist_profile'];
        header("Location: ../views/PharmacistMyprofile.php");
        exit();
    }

    $_SESSION['pharmacist_profile'] = [
        'full_name'      => $full_name,
        'email'          => $email,
        'phone'          => $phone,
        'address'        => $address,
        'license_number' => $license,
    ];
    unset($_SESSION['old_profile'], $_SESSION['errors']);
    $_SESSION['success'] = "Profile updated successfully.";
    $_SESSION['profile_view_data'] = $_SESSION['pharmacist_profile'];
    header("Location: ../views/PharmacistMyprofile.php");
    exit();
}

$_SESSION['profile_view_data'] = $_SESSION['pharmacist_profile'];
header("Location: ../views/PharmacistMyprofile.php");
exit();
