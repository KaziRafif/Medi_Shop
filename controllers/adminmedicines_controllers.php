<?php
session_start();
require_once __DIR__ . '/../models/medicine_model.php';


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete']) && ctype_digit((string)$_GET['delete'])) {
    global $conn;
    $id = (int)$_GET['delete'];

    if (med_delete($id)) {
        $_SESSION['success'] = "Medicine deleted successfully!";
    } else {
        $dbErr = $conn ? mysqli_error($conn) : 'No DB connection';
        $_SESSION['error'] = "Delete failed (ID: {$id}). " . ($dbErr !== '' ? $dbErr : 'Record not found.');
    }

    $_SESSION['medicines_view_data'] = getAll();
    header("Location: ../views/AdminMedicines.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit']) && ctype_digit((string)$_GET['edit'])) {
    $id  = (int)$_GET['edit'];
    $med = getById($id);

    if ($med !== null) {
        $price_num  = preg_replace('/[^0-9.]/', '', (string)($med['price'] ?? ''));
        $expiry_val = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($med['expiry'] ?? '')) ? (string)$med['expiry'] : '';

        $_SESSION['edit_medicine'] = [
            'edit_id'             => (string)$med['id'],
            'medicine_name'       => (string)($med['name'] ?? ''),
            'category'            => (string)($med['category'] ?? 'Antiseptic'),
            'vendor_name'         => (string)($med['vendor'] ?? ''),
            'price'               => $price_num,
            'stock_quantity'      => (string)($med['stock'] ?? 0),
            'expiry_date'         => $expiry_val,
            'low_stock_threshold' => (string)($med['low_stock'] ?? 10),
            'description'         => (string)($med['description'] ?? ''),
        ];
    } else {
        $_SESSION['error'] = "Medicine not found!";
    }

    $_SESSION['medicines_view_data'] = getAll();
    header("Location: ../views/AdminMedicines.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['medicines_view_data'] = getAll();
    header("Location: ../views/AdminMedicines.php");
    exit();
}

$errors = [];

$edit_id    = isset($_POST['edit_id']) ? trim((string)$_POST['edit_id']) : '';
$name_raw   = isset($_POST['medicine_name']) ? trim((string)$_POST['medicine_name']) : '';
$category   = isset($_POST['category']) ? trim((string)$_POST['category']) : '';
$vendor_raw = isset($_POST['vendor_name']) ? trim((string)$_POST['vendor_name']) : '';
$price_raw  = isset($_POST['price']) ? trim((string)$_POST['price']) : '';
$stock_raw  = isset($_POST['stock_quantity']) ? trim((string)$_POST['stock_quantity']) : '';
$expiry_raw = isset($_POST['expiry_date']) ? trim((string)$_POST['expiry_date']) : '';
$low_raw    = isset($_POST['low_stock_threshold']) ? trim((string)$_POST['low_stock_threshold']) : '';
$desc_raw   = isset($_POST['description']) ? trim((string)$_POST['description']) : '';

if ($name_raw === '') {
    $errors[] = "Medicine name is required.";
}

$allowed_categories = ['Antiseptic', 'Painkiller', 'Vitamin'];
if ($category === '' || !in_array($category, $allowed_categories, true)) {
    $errors[] = "Please select a valid category.";
}

if ($vendor_raw === '') {
    $errors[] = "Vendor name is required.";
}

if ($price_raw === '') {
    $errors[] = "Price is required.";
} elseif (!is_numeric($price_raw) || (float)$price_raw <= 0) {
    $errors[] = "Price must be a valid positive number.";
}

if ($stock_raw === '') {
    $errors[] = "Stock quantity is required.";
} elseif (filter_var($stock_raw, FILTER_VALIDATE_INT) === false || (int)$stock_raw < 0) {
    $errors[] = "Stock quantity must be 0 or a whole number.";
}

if ($expiry_raw === '') {
    $errors[] = "Expiry date is required.";
}

if ($low_raw === '') {
    $errors[] = "Low stock threshold is required.";
} elseif (filter_var($low_raw, FILTER_VALIDATE_INT) === false || (int)$low_raw < 0) {
    $errors[] = "Low stock threshold must be 0 or a whole number.";
}

$_SESSION['old_medicine'] = [
    'edit_id'             => $edit_id,
    'medicine_name'       => $name_raw,
    'category'            => $category,
    'vendor_name'         => $vendor_raw,
    'price'               => $price_raw,
    'stock_quantity'      => $stock_raw,
    'expiry_date'         => $expiry_raw,
    'low_stock_threshold' => $low_raw,
    'description'         => $desc_raw,
];

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['medicines_view_data'] = getAll();
    header("Location: ../views/AdminMedicines.php");
    exit();
}

$row = [
    'name'        => $name_raw,
    'category'    => $category,
    'vendor'      => $vendor_raw,
    'price'       => $price_raw . ' tk',
    'stock'       => (int)$stock_raw,
    'expiry'      => $expiry_raw,
    'low_stock'   => (int)$low_raw,
    'description' => $desc_raw,
    'image'       => '',
];

global $conn;
$is_edit = ($edit_id !== '' && ctype_digit($edit_id) && getById((int)$edit_id) !== null);

if ($is_edit) {
    if (update((int)$edit_id, $row)) {
        $_SESSION['success'] = "Medicine updated successfully!";
        unset($_SESSION['old_medicine'], $_SESSION['edit_medicine']);
    } else {
        $dbErr = $conn ? mysqli_error($conn) : 'No DB connection';
        $_SESSION['error'] = "Update failed. " . $dbErr;
    }
} else {
    if (save($row)) {
        $_SESSION['success'] = "Medicine added successfully!";
        unset($_SESSION['old_medicine'], $_SESSION['edit_medicine']);
    } else {
        $dbErr = $conn ? mysqli_error($conn) : 'No DB connection';
        $_SESSION['error'] = "Save failed. " . $dbErr;
    }
}

$_SESSION['medicines_view_data'] = getAll();
header("Location: ../views/AdminMedicines.php");
exit();
