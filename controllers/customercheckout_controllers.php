<?php
session_start();
require_once __DIR__ . '/../models/checkout_model.php';


if (isset($_SESSION['cart']) && is_array($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $cart_items = array();
    foreach ($_SESSION['cart'] as $item) {
        $qty   = isset($item['qty']) ? max(1, (int)$item['qty']) : 1;
        $price = isset($item['price']) ? (float)$item['price'] : 0.0;
        $cart_items[] = array(
            'id'           => (int)($item['id'] ?? 0),
            'name'         => (string)($item['name'] ?? 'Item'),
            'qty'          => $qty,
            'price'        => $price,
            'line_total'   => $qty * $price,
            'prescription' => !empty($item['prescription']),
        );
    }
} else {
    $cart_items = array(
        array(
            'id'           => 1,
            'name'         => 'Savlon',
            'qty'          => 1,
            'price'        => 85.00,
            'line_total'   => 85.00,
            'prescription' => false,
        ),
        array(
            'id'           => 5,
            'name'         => 'Amoxicillin 250mg',
            'qty'          => 10,
            'price'        => 2.00,
            'line_total'   => 20.00,
            'prescription' => true,
        ),
        array(
            'id'           => 6,
            'name'         => 'Napa',
            'qty'          => 8,
            'price'        => 5.00,
            'line_total'   => 40.00,
            'prescription' => false,
        ),
    );
}

if (!isset($_SESSION['orders']) || !is_array($_SESSION['orders'])) {
    $_SESSION['orders'] = array();
}

// Cancel order checkout (GET)
if (isset($_GET['cancel']) && $_GET['cancel'] === '1') {
    unset($_SESSION['old_checkout'], $_SESSION['errors'], $_SESSION['error']);
    $_SESSION['success'] = "Checkout cancelled.";
    header("Location: ../views/CustomerBrowseMedicine.php");
    exit();
}

// Place order (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name     = isset($_POST['full_name']) ? trim((string)$_POST['full_name']) : '';
    $phone         = isset($_POST['phone']) ? trim((string)$_POST['phone']) : '';
    $address       = isset($_POST['address']) ? trim((string)$_POST['address']) : '';
    $city          = isset($_POST['city']) ? trim((string)$_POST['city']) : '';
    $postal_code   = isset($_POST['postal_code']) ? trim((string)$_POST['postal_code']) : '';
    $delivery_time = isset($_POST['delivery_time']) ? trim((string)$_POST['delivery_time']) : 'standard';
    $note          = isset($_POST['note']) ? trim((string)$_POST['note']) : '';
    $payment       = isset($_POST['payment']) ? trim((string)$_POST['payment']) : 'cod';
    $trx_id        = isset($_POST['trx_id']) ? trim((string)$_POST['trx_id']) : '';
    $card_number   = isset($_POST['card_number']) ? trim((string)$_POST['card_number']) : '';
    $terms         = isset($_POST['terms']);

    $errors = array();

    if ($full_name === '') {
        $errors[] = "Full name is required.";
    }
    if ($phone === '') {
        $errors[] = "Phone number is required.";
    }
    if ($address === '') {
        $errors[] = "Delivery address is required.";
    }
    if ($city === '' || $city === 'Select city') {
        $errors[] = "Please select a city.";
    }
    if ($postal_code === '') {
        $errors[] = "Postal code is required.";
    }
    if (!in_array($delivery_time, array('standard', 'express'), true)) {
        $delivery_time = 'standard';
    }
    if (!in_array($payment, array('cod', 'bkash', 'card'), true)) {
        $payment = 'cod';
    }
    if ($payment === 'bkash' && $trx_id === '') {
        $errors[] = "Transaction ID is required for bKash payment.";
    }
    if ($payment === 'card' && $card_number === '') {
        $errors[] = "Card number is required for card payment.";
    }
    if (!$terms) {
        $errors[] = "You must agree to the terms and conditions.";
    }

    $_SESSION['old_checkout'] = array(
        'full_name'     => $full_name,
        'phone'         => $phone,
        'address'       => $address,
        'city'          => $city,
        'postal_code'   => $postal_code,
        'delivery_time' => $delivery_time,
        'note'          => $note,
        'payment'       => $payment,
        'trx_id'        => $trx_id,
        'card_number'   => $card_number,
        'terms'         => $terms,
    );

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../views/CustomerCheckout.php");
        exit();
    }

    $subtotal = 0.0;
    $items_count = 0;
    $requires_prescription = false;
    foreach ($cart_items as $item) {
        $subtotal += (float)$item['line_total'];
        $items_count += (int)$item['qty'];
        if (!empty($item['prescription'])) {
            $requires_prescription = true;
        }
    }

    $delivery_fee = ($delivery_time === 'express') ? 5.00 : 0.00;
    $total        = $subtotal + $delivery_fee;

    $payment_label = 'Cash on delivery';
    if ($payment === 'bkash') {
        $payment_label = 'bKash';
    } elseif ($payment === 'card') {
        $payment_label = 'Card';
    }

    $order_type = 'Home delivery';
    $rider_name = 'Raju';
    $order_date = date('Y-m-d');

    $saved = save(array(
        'customer'   => $full_name,
        'phone'      => $phone,
        'address'    => $address,
        'city'       => $city,
        'total'      => number_format($total, 2) . ' tk',
        'payment'    => $payment_label,
        'order_date' => $order_date,
        'status'     => 'Pending',
        'type'       => $order_type,
        'rider'      => $rider_name,
        'items_count'=> $items_count,
    ));

    if (!$saved) {
        $_SESSION['error'] = "Could not save order to database/storage.";
        header("Location: ../views/CustomerCheckout.php");
        exit();
    }

    $all_orders = getAll();
    $latest_id  = !empty($all_orders) ? (int)($all_orders[0]['id'] ?? 0) : 0;
    $order_label = $latest_id > 0 ? ('#' . $latest_id) : ('ORD-' . strtoupper(substr(uniqid(), -6)));

    $_SESSION['orders'][] = array(
        'id'                    => $order_label,
        'customer'              => $full_name,
        'phone'                 => $phone,
        'address'               => $address,
        'city'                  => $city,
        'postal_code'           => $postal_code,
        'delivery_time'         => $delivery_time,
        'note'                  => $note,
        'payment'               => $payment_label,
        'trx_id'                => $trx_id,
        'items'                 => $cart_items,
        'subtotal'              => $subtotal,
        'delivery_fee'          => $delivery_fee,
        'total'                 => $total,
        'requires_prescription' => $requires_prescription,
        'date'                  => date('d M Y'),
        'status'                => 'Pending',
    );

    unset($_SESSION['cart'], $_SESSION['old_checkout'], $_SESSION['errors'], $_SESSION['error']);
    $_SESSION['success'] = "Order " . $order_label . " placed successfully!";

    header("Location: ../views/CustomerMyOrder.php");
    exit();
}

// Prepare view data (GET)
$subtotal = 0.0;
$requires_prescription = false;
foreach ($cart_items as $item) {
    $subtotal += (float)$item['line_total'];
    if (!empty($item['prescription'])) {
        $requires_prescription = true;
    }
}

$old_delivery  = $_SESSION['old_checkout']['delivery_time'] ?? 'standard';
$delivery_fee  = ($old_delivery === 'express') ? 5.00 : 0.00;
$total         = $subtotal + $delivery_fee;

$_SESSION['checkout_view_data'] = array(
    'items'                 => $cart_items,
    'subtotal'              => $subtotal,
    'delivery_fee'          => $delivery_fee,
    'total'                 => $total,
    'requires_prescription' => $requires_prescription,
);

header("Location: ../views/CustomerCheckout.php");
exit();
