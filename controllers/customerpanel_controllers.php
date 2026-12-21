<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['profile']) || !is_array($_SESSION['profile'])) {
    $_SESSION['profile'] = [
        'full_name' => 'Saima akther sifa',
        'email'     => $_SESSION['email'] ?? 'sifa@example.com',
        'phone'     => '0192122234',
        'address'   => 'Dhaka, Bangladesh',
        'picture'   => '',
    ];
}

if (isset($_GET['cancel']) && $_GET['cancel'] === '1') {
    unset($_SESSION['old_profile'], $_SESSION['errors'], $_SESSION['success']);
    header("Location: ../views/CustomerBrowseMedicine.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');

    $errors = [];

    if ($full_name === '') {
        $errors[] = "Full name is required.";
    }
    if ($email === '') {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($phone === '') {
        $errors[] = "Phone number is required.";
    }
    if ($address === '') {
        $errors[] = "Address is required.";
    }

    $picture_name = $_SESSION['profile']['picture'] ?? '';
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Profile picture upload failed.";
        } else {
            $ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                $errors[] = "Only JPG or PNG images are allowed.";
            } else {
                $upload_dir = __DIR__ . '/../uploads/profiles/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $safe_name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['profile_picture']['name']));
                $new_picture = time() . '_' . $safe_name;

                if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_dir . $new_picture)) {
                    if ($picture_name !== '' && file_exists($upload_dir . $picture_name)) {
                        @unlink($upload_dir . $picture_name);
                    }
                    $picture_name = $new_picture;
                } else {
                    $errors[] = "Could not save profile picture.";
                }
            }
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_profile'] = [
            'full_name' => $full_name,
            'email'     => $email,
            'phone'     => $phone,
            'address'   => $address,
        ];
        header("Location: ../views/Customerpanel.php");
        exit();
    }

    $_SESSION['profile'] = [
        'full_name' => $full_name,
        'email'     => $email,
        'phone'     => $phone,
        'address'   => $address,
        'picture'   => $picture_name,
    ];
    $_SESSION['email'] = $email;

    unset($_SESSION['old_profile'], $_SESSION['errors']);
    $_SESSION['success'] = "Profile updated successfully!";
    header("Location: ../views/Customerpanel.php");
    exit();
}
