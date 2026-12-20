<?php
session_start();
require_once __DIR__ . '/../models/user_model.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role     = isset($_POST['reg']) ? trim($_POST['reg']) : '';
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address  = isset($_POST['address']) ? trim($_POST['address']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirm  = isset($_POST['confirm']) ? trim($_POST['confirm']) : '';

    $errors = array();

    if ($fullname == "") {
        $errors['fullname'] = "Error: Full name is required!";
    }

    if ($email == "") {
        $errors['email'] = "Error: Email is required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Error: Invalid email format!";
    } else if (email_exists($email)) {
        $errors['email'] = "Error: This email is already registered!";
    }

    if ($phone == "") {
        $errors['phone'] = "Error: Phone number is required!";
    } else if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors['phone'] = "Error: Invalid phone number!";
    }

    if ($address == "") {
        $errors['address'] = "Error: Address is required!";
    }

    if ($password == "") {
        $errors['password'] = "Error: Password is required!";
    } else if (strlen($password) < 8) {
        $errors['password'] = "Error: Password must be at least 8 characters long!";
    }

    if ($password != "" && $password != $confirm) {
        $errors['confirm'] = "Error: Passwords do not match!";
    }

    if (count($errors) > 0) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = array(
            'reg'      => $role,
            'fullname' => $fullname,
            'email'    => $email,
            'phone'    => $phone,
            'address'  => $address
        );
        header("Location: ../views/AdminCreateAccount.php");
        exit();
    }

    if (!create_user($fullname, $email, $phone, $address, $password, $role)) {
        $_SESSION['errors'] = array('general' => "Error: Could not create account in database!");
        $_SESSION['old'] = array(
            'reg'      => $role,
            'fullname' => $fullname,
            'email'    => $email,
            'phone'    => $phone,
            'address'  => $address
        );
        header("Location: ../views/AdminCreateAccount.php");
        exit();
    }

    unset($_SESSION['old']);
    $_SESSION['success'] = "Account created successfully for " . $fullname . " (" . $role . ")!";
    header("Location: ../views/AdminCreateAccount.php");
    exit();
}

header("Location: ../views/AdminCreateAccount.php");
exit();
?>
