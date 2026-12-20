<?php
session_start();

$stocks = [
    ['name' => 'Napa 500mg',        'category' => 'Painkiller', 'stock' => 8,  'expiry' => 'Jan 2027', 'expiring' => false, 'flag' => 'Low', 'rx' => 'No'],
    ['name' => 'Amoxicillin 500mg', 'category' => 'Antibiotic', 'stock' => 40, 'expiry' => 'Aug 2027', 'expiring' => false, 'flag' => '',    'rx' => 'Yes'],
    ['name' => 'Vitamin C',         'category' => 'Vitamin',    'stock' => 60, 'expiry' => 'Dec 2026', 'expiring' => true,  'flag' => '',    'rx' => 'No'],
];

$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $needle = strtolower($q);
    $stocks = array_values(array_filter(
        $stocks,
        fn($item) => str_contains(strtolower($item['name']), $needle) || str_contains(strtolower($item['category']), $needle)
    ));
}

$_SESSION['stock_view_data'] = $stocks;
$_SESSION['stock_search']    = $q;

header("Location: ../views/PharmacistStockCheck.php");
exit();
