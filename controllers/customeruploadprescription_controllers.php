<?php
session_start();
require_once __DIR__ . '/../models/prescription_model.php';

$prescriptions = getAll();

if (empty($prescriptions)) {
    save(array(
        'order_id'    => '#1042',
        'medicine'    => 'Amoxicillin 250mg',
        'doctor'      => 'Dr. Rahman',
        'doctor_reg'  => '',
        'issue_date'  => date('Y-m-d'),
        'valid_until' => '',
        'file_path'   => '',
        'note'        => '',
        'uploaded'    => '02 Nov',
        'status'      => 'Verified',
    ));
    save(array(
        'order_id'    => '#1050',
        'medicine'    => 'Amoxicillin 250mg',
        'doctor'      => 'Dr. Karim',
        'doctor_reg'  => '',
        'issue_date'  => date('Y-m-d'),
        'valid_until' => '',
        'file_path'   => '',
        'note'        => '',
        'uploaded'    => '10 Nov',
        'status'      => 'Pending',
    ));
    $prescriptions = getAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id    = trim($_POST['order_id'] ?? '');
    $medicine    = trim($_POST['medicine'] ?? '');
    $doctor_name = trim($_POST['doctor_name'] ?? '');
    $doctor_reg  = trim($_POST['doctor_reg'] ?? '');
    $issue_date  = trim($_POST['issue_date'] ?? '');
    $valid_until = trim($_POST['valid_until'] ?? '');
    $note        = trim($_POST['note'] ?? '');
    $confirm     = isset($_POST['confirm']);

    $_SESSION['old_prescription'] = array(
        'order_id'    => $order_id,
        'medicine'    => $medicine,
        'doctor_name' => $doctor_name,
        'doctor_reg'  => $doctor_reg,
        'issue_date'  => $issue_date,
        'valid_until' => $valid_until,
        'note'        => $note,
        'confirm'     => $confirm,
    );

    $errors = array();

    if ($order_id === '' || $order_id === 'Select an order') {
        $errors[] = "Please select an order.";
    }
    if ($medicine === '' || $medicine === 'Select a medicine') {
        $errors[] = "Please select a medicine.";
    }
    if ($doctor_name === '') {
        $errors[] = "Doctor's name is required.";
    }
    if ($issue_date === '') {
        $errors[] = "Issue date is required.";
    }
    if (!$confirm) {
        $errors[] = "Please confirm that this prescription is genuine.";
    }

    // Optional file upload (no error if no file is selected)
    $uploaded_file_name = '';
    if (isset($_FILES['prescription_file']) && $_FILES['prescription_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['prescription_file']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "File upload failed.";
        } else {
            $ext = strtolower(pathinfo($_FILES['prescription_file']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, array('jpg', 'jpeg', 'png', 'pdf'), true)) {
                $errors[] = "Only JPG, PNG, or PDF files are allowed.";
            } else {
                $upload_dir = __DIR__ . '/../uploads/prescriptions/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $uploaded_file_name = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['prescription_file']['name']));
                if (!move_uploaded_file($_FILES['prescription_file']['tmp_name'], $upload_dir . $uploaded_file_name)) {
                    $errors[] = "Could not save uploaded file.";
                }
            }
        }
    }

    $_SESSION['prescription_view_data'] = $prescriptions;

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../views/CustomerUploadPrescription.php");
        exit();
    }

    $saved = save(array(
        'order_id'    => $order_id,
        'medicine'    => $medicine,
        'doctor'      => $doctor_name,
        'doctor_reg'  => $doctor_reg,
        'issue_date'  => $issue_date,
        'valid_until' => $valid_until !== '' ? $valid_until : null,
        'file_path'   => $uploaded_file_name,
        'note'        => $note,
        'uploaded'    => date('d M'),
        'status'      => 'Pending',
    ));

    if (!$saved) {
        $_SESSION['error'] = "Could not save prescription to database/storage.";
        header("Location: ../views/CustomerUploadPrescription.php");
        exit();
    }

    $_SESSION['prescription_view_data'] = getAll();
    unset($_SESSION['old_prescription'], $_SESSION['errors']);
    $_SESSION['success'] = "Prescription uploaded successfully!";
    header("Location: ../views/CustomerUploadPrescription.php");
    exit();
}

$_SESSION['prescription_view_data'] = $prescriptions;

header("Location: ../views/CustomerUploadPrescription.php");
exit();
