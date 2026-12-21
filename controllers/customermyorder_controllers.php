<?php
session_start();

if (!isset($_SESSION['orders']) || !is_array($_SESSION['orders'])) {
    $_SESSION['orders'] = [
        [
            'id'           => '#1042',
            'date'         => '02 Nov',
            'items_count'  => 2,
            'total'        => 145,
            'prescription' => 'Verified',
            'payment'      => 'Confirmed',
            'status'       => 'On the way',
        ],
        [
            'id'           => '#1038',
            'date'         => '28 Oct',
            'items_count'  => 1,
            'total'        => 85,
            'prescription' => 'Not needed',
            'payment'      => 'Confirmed',
            'status'       => 'Delivered',
        ],
    ];
}

$orders = [];
foreach ($_SESSION['orders'] as $order) {
    $items_count = isset($order['items_count'])
        ? (int)$order['items_count']
        : (isset($order['items']) && is_array($order['items']) ? count($order['items']) : 1);

    $rx = $order['prescription'] ?? (!empty($order['requires_prescription']) ? 'Pending' : 'Not needed');

    $orders[] = [
        'id'           => (string)($order['id'] ?? '#1000'),
        'date'         => (string)($order['date'] ?? date('d M')),
        'items_count'  => $items_count,
        'total'        => (float)($order['total'] ?? 0),
        'prescription' => (string)$rx,
        'payment'      => (string)($order['payment'] ?? 'Confirmed'),
        'status'       => (string)($order['status'] ?? 'Pending'),
    ];
}

$_SESSION['my_orders_view_data'] = $orders;

header("Location: ../views/CustomerMyOrder.php");
exit();
