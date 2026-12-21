<?php
session_start();

if (!isset($_SESSION['store_ratings']) || !is_array($_SESSION['store_ratings'])) {
    $_SESSION['store_ratings'] = [
        ['rating' => 5, 'comment' => 'Great medicine availability.', 'date' => '28 Oct'],
        ['rating' => 4, 'comment' => 'Good delivery experience.', 'date' => '02 Nov'],
        ['rating' => 5, 'comment' => 'Very helpful service.', 'date' => '10 Nov'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating  = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    $_SESSION['old_store_rating'] = [
        'rating'  => $rating,
        'comment' => $comment,
    ];

    $errors = [];
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a rating between 1 and 5.";
    }

    if (!empty($errors)) {
        $_SESSION['rating_errors'] = $errors;
        header("Location: ../views/CustomerRateourStore.php");
        exit();
    }

    $_SESSION['store_ratings'][] = [
        'rating'  => $rating,
        'comment' => $comment,
        'date'    => date('d M'),
    ];

    unset($_SESSION['old_store_rating'], $_SESSION['rating_errors']);
    $_SESSION['success'] = "Thank you! Your store rating has been submitted.";
    header("Location: ../views/CustomerRateourStore.php");
    exit();
}

$total_ratings = count($_SESSION['store_ratings']);
$sum_ratings   = 0;
foreach ($_SESSION['store_ratings'] as $item) {
    $sum_ratings += (int)($item['rating'] ?? 0);
}

$avg_rating = $total_ratings > 0 ? round($sum_ratings / $total_ratings, 1) : 0.0;

$_SESSION['rate_store_view_data'] = [
    'avg_rating'    => $avg_rating,
    'total_ratings' => $total_ratings,
    'ratings'       => $_SESSION['store_ratings'],
];

header("Location: ../views/CustomerRateourStore.php");
exit();
