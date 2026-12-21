<?php
session_start();

if (!isset($_SESSION['customer_medicines']) || !is_array($_SESSION['customer_medicines'])) {
    $_SESSION['customer_medicines'] = [
        [
            'id'           => 1,
            'name'         => 'Savlon',
            'vendor'       => 'ACI',
            'type'         => 'Liquid',
            'price'        => 85.00,
            'badge_class'  => 'ok',
            'prescription' => false,
        ],
        [
            'id'           => 2,
            'name'         => 'Vitamin C',
            'vendor'       => 'Square',
            'type'         => 'Solid',
            'price'        => 20.00,
            'badge_class'  => 'ok',
            'prescription' => false,
        ],
        [
            'id'           => 3,
            'name'         => 'Cough syrup',
            'vendor'       => 'Beximco',
            'type'         => 'Liquid',
            'price'        => 70.00,
            'badge_class'  => 'ok',
            'prescription' => false,
        ],
        [
            'id'           => 4,
            'name'         => 'Herbal syrup',
            'vendor'       => 'Square',
            'type'         => 'Liquid',
            'price'        => 55.00,
            'badge_class'  => 'ok',
            'prescription' => false,
        ],
        [
            'id'           => 5,
            'name'         => 'Amoxicillin 250mg',
            'vendor'       => 'Beximco',
            'type'         => 'Solid',
            'price'        => 2.00,
            'badge_class'  => 'pending',
            'prescription' => true,
        ],
        [
            'id'           => 6,
            'name'         => 'Napa',
            'vendor'       => 'Beximco',
            'type'         => 'Solid',
            'price'        => 5.00,
            'badge_class'  => 'ok',
            'prescription' => false,
        ],
    ];
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['medicine_id'])) {
    $med_id = (int)$_POST['medicine_id'];
    $found  = false;

    foreach ($_SESSION['customer_medicines'] as $med) {
        if ((int)$med['id'] === $med_id) {
            $found = true;

            if (isset($_SESSION['cart'][$med_id])) {
                $_SESSION['cart'][$med_id]['qty'] += 1;
            } else {
                $_SESSION['cart'][$med_id] = [
                    'id'           => (int)$med['id'],
                    'name'         => (string)$med['name'],
                    'vendor'       => (string)$med['vendor'],
                    'price'        => (float)$med['price'],
                    'qty'          => 1,
                    'prescription' => (bool)$med['prescription'],
                ];
            }

            $_SESSION['success'] = $med['name'] . " added to cart!";
            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Medicine not found.";
    }

    header("Location: ../views/CustomerBrowseMedicine.php");
    exit();
}

// Search & Filter
$search = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$vendor = isset($_GET['vendor']) ? trim((string)$_GET['vendor']) : 'All vendors';
$type   = isset($_GET['type']) ? trim((string)$_GET['type']) : 'All types';

$filtered_medicines = [];
foreach ($_SESSION['customer_medicines'] as $med) {
    $match_search = ($search === '') || (strpos(strtolower((string)$med['name']), strtolower($search)) !== false);
    $match_vendor = ($vendor === 'All vendors' || $vendor === '') || ($med['vendor'] === $vendor);
    $match_type   = ($type === 'All types' || $type === '') || ($med['type'] === $type);

    if ($match_search && $match_vendor && $match_type) {
        $filtered_medicines[] = $med;
    }
}

$_SESSION['browse_view_data'] = [
    'medicines' => $filtered_medicines,
    'search'    => $search,
    'vendor'    => $vendor,
    'type'      => $type,
];

header("Location: ../views/CustomerBrowseMedicine.php");
exit();
