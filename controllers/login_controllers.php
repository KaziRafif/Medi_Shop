<?php
session_start();
require_once __DIR__ . '/../models/user_model.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../views/Login.php");
    exit();
}

$role     = trim((string)($_POST['log'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($email === '' || $password === '' || $role === '') {
    $_SESSION['login_error'] = "Please select a role and enter email and password.";
    header("Location: ../views/Login.php");
    exit();
}

if (strlen($password) < 8) {
    $_SESSION['login_error'] = "Password must be at least 8 characters.";
    header("Location: ../views/Login.php");
    exit();
}

$user = login_user($email, $role);

if (!$user) {
    $_SESSION['login_error'] = "Invalid email, password, or role.";
    header("Location: ../views/Login.php");
    exit();
}

$passwordOk = password_verify($password, $user['password']) || ($password === $user['password']);

if (!$passwordOk) {
    $_SESSION['login_error'] = "Invalid email, password, or role.";
    header("Location: ../views/Login.php");
    exit();
}

$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_role']  = $user['role'];

if ($role === 'Admin') {
    header("Location: ../views/Admindeshboard.php");
    exit();
} elseif ($role === 'Pharmacist') {
    header("Location: ../controllers/pharmacistorders_controllers.php");
    exit();
} else {
    header("Location: ../views/CustomerBrowseMedicine.php"); 
    exit();
}


?>
