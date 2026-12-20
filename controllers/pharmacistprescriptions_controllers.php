<?php
session_start();

if (!isset($_SESSION['pharmacist_prescriptions']) || !is_array($_SESSION['pharmacist_prescriptions'])) {
    $_SESSION['pharmacist_prescriptions'] = [
        ['id' => '1042', 'customer' => 'Siyam', 'medicine' => 'Amoxicillin 500mg', 'quantity' => 10, 'doctor' => 'Dr. Arif Mahmud, BMDC-22814', 'status' => 'Pending', 'note' => ''],
        ['id' => '1045', 'customer' => 'Rafi',  'medicine' => 'Azithromycin',      'quantity' => 6,  'doctor' => 'Dr. Karim, BMDC-19421',       'status' => 'Pending', 'note' => ''],
        ['id' => '1047', 'customer' => 'Sifa',  'medicine' => 'Ciprofloxacin',     'quantity' => 10, 'doctor' => 'Dr. Nadia, BMDC-30211',       'status' => 'Pending', 'note' => ''],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = trim($_POST['order_id'] ?? '');
    $note     = trim($_POST['note'] ?? '');
    $action   = '';

    if (isset($_POST['approve_order'])) {
        $action = 'Verified';
    } elseif (isset($_POST['reject_prescription'])) {
        $action = 'Rejected';
    }

    if ($order_id === '' || $action === '') {
        $_SESSION['error'] = "Invalid prescription action.";
        header("Location: ../controllers/pharmacistprescriptions_controllers.php");
        exit();
    }

    if ($action === 'Rejected' && $note === '') {
        $_SESSION['error'] = "Please write a note to customer when rejecting a prescription.";
        $_SESSION['selected_rx_id'] = $order_id;
        header("Location: ../controllers/pharmacistprescriptions_controllers.php?open=" . urlencode($order_id));
        exit();
    }

    $found = false;
    foreach ($_SESSION['pharmacist_prescriptions'] as &$rx) {
        if ((string)$rx['id'] === $order_id) {
            $rx['status'] = $action;
            $rx['note']   = $note;
            $found = true;
            break;
        }
    }
    unset($rx);

    // Sync with dashboard records if present
    if (isset($_SESSION['pharmacist_rx_records']) && is_array($_SESSION['pharmacist_rx_records'])) {
        foreach ($_SESSION['pharmacist_rx_records'] as &$rec) {
            if ((string)$rec['id'] === $order_id) {
                $rec['status'] = $action;
                break;
            }
        }
        unset($rec);
    }

    if ($found) {
        $_SESSION['success'] = "Order #$order_id prescription marked as $action.";
    } else {
        $_SESSION['error'] = "Order #$order_id not found.";
    }

    header("Location: ../controllers/pharmacistprescriptions_controllers.php");
    exit();
}

$pending = array_values(array_filter(
    $_SESSION['pharmacist_prescriptions'],
    fn($item) => ($item['status'] ?? '') === 'Pending'
));

$open_id = trim($_GET['open'] ?? ($_SESSION['selected_rx_id'] ?? ''));
unset($_SESSION['selected_rx_id']);

$selected = null;
if ($open_id !== '') {
    foreach ($_SESSION['pharmacist_prescriptions'] as $item) {
        if ((string)$item['id'] === $open_id) {
            $selected = $item;
            break;
        }
    }
}
if ($selected === null && !empty($pending)) {
    $selected = $pending[0];
}

$_SESSION['prescriptions_view_data'] = [
    'pending'  => $pending,
    'selected' => $selected,
];

header("Location: ../views/PharmacistPrescriptions.php");
exit();
