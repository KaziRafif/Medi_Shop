<?php
session_start();

if (!isset($_SESSION['customers']) || !is_array($_SESSION['customers'])) {
    $_SESSION['customers'] = [
        [
            'id'      => 1,
            'name'    => 'Rafi',
            'email'   => 'rafi@mail.com',
            'phone'   => '01924761358',
            'orders'  => 3,
            'blocked' => false,
        ],
        [
            'id'      => 2,
            'name'    => 'Sifa',
            'email'   => 'sifa@mail.com',
            'phone'   => '01621019860',
            'orders'  => 1,
            'blocked' => false,
        ],
    ];
}

$errors = [];
$search = '';

// Search validation 
if (array_key_exists('search', $_GET)) {
    $search = trim($_GET['search']);

    if ($search === '') {
        $errors[] = "Please enter a customer name, email, or phone to search.";
    } elseif (strlen($search) < 2) {
        $errors[] = "Search keyword must be at least 2 characters.";
    }
}


if (isset($_GET['block']) && is_numeric($_GET['block'])) {
    $block_id = (int)$_GET['block'];
    $found    = false;

    foreach ($_SESSION['customers'] as $i => $customer) {
        if ((int)$customer['id'] === $block_id) {
            $found = true;
            $is_blocked = !empty($customer['blocked']);
            $_SESSION['customers'][$i]['blocked'] = !$is_blocked;
            $_SESSION['success'] = !$is_blocked
                ? "Customer blocked successfully."
                : "Customer unblocked successfully.";
            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Customer not found.";
    }

    header("Location: ../views/AdminCustomer.php");
    exit();
}


$filtered_customers = $_SESSION['customers'];
if ($search !== '' && empty($errors)) {
    $keyword = strtolower($search);
    $filtered_customers = [];

    foreach ($_SESSION['customers'] as $customer) {
        $name_match  = strpos(strtolower($customer['name']), $keyword) !== false;
        $email_match = strpos(strtolower($customer['email']), $keyword) !== false;
        $phone_match = strpos(strtolower($customer['phone']), $keyword) !== false;

        if ($name_match || $email_match || $phone_match) {
            $filtered_customers[] = $customer;
        }
    }
}


$selected_customer = null;
if (isset($_GET['view']) && is_numeric($_GET['view'])) {
    $view_id = (int)$_GET['view'];

    foreach ($_SESSION['customers'] as $customer) {
        if ((int)$customer['id'] === $view_id) {
            $selected_customer = $customer;
            break;
        }
    }

    if ($selected_customer === null) {
        $_SESSION['error'] = "Customer not found.";
    }
}

$_SESSION['customers_view_data'] = $filtered_customers;
$_SESSION['customer_search']     = $search;
$_SESSION['selected_customer']   = $selected_customer;

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
}

header("Location: ../views/AdminCustomer.php");
exit();
