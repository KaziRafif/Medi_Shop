<?php
require_once __DIR__ . '/db.php';

function login_user($email, $role) {
    global $conn;

    $email = mysqli_real_escape_string($conn, $email);
    $role  = mysqli_real_escape_string($conn, $role);

    $sql = "SELECT id, name, email, password, role FROM users WHERE email = '$email' AND role = '$role' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return null;
}

function email_exists($email) {
    global $conn;

    $email = mysqli_real_escape_string($conn, $email);

    $sql = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    return ($result && mysqli_num_rows($result) > 0);
}

function create_user($fullname, $email, $phone, $address, $password, $role) {
    global $conn;

    $fullname = mysqli_real_escape_string($conn, $fullname);
    $email    = mysqli_real_escape_string($conn, $email);
    $phone    = mysqli_real_escape_string($conn, $phone);
    $address  = mysqli_real_escape_string($conn, $address);
    $password = mysqli_real_escape_string($conn, $password);
    $role     = mysqli_real_escape_string($conn, $role);

    $sql = "INSERT INTO users (name, email, phone, address, password, role)
            VALUES ('$fullname', '$email', '$phone', '$address', '$password', '$role')";

    return mysqli_query($conn, $sql);
}
?>
