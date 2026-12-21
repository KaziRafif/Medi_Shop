<?php
session_start();

if (!isset($_SESSION['reviews']) || !is_array($_SESSION['reviews'])) {
    $_SESSION['reviews'] = [
        [
            'id'       => 1,
            'medicine' => 'Napa 500mg',
            'customer' => 'Rafi',
            'rating'   => '4 / 5',
            'comment'  => 'Works well',
            'status'   => 'Pending',
        ],
        [
            'id'       => 2,
            'medicine' => 'Savlon',
            'customer' => 'Sifa',
            'rating'   => '5 / 5',
            'comment'  => 'Quality',
            'status'   => 'Approved',
        ],
        [
            'id'       => 3,
            'medicine' => 'Syrup',
            'customer' => 'Siyam',
            'rating'   => '1 / 5',
            'comment'  => 'Spam text here',
            'status'   => 'Rejected',
        ],
    ];
}

// Approve / Reject action (GET)
if (isset($_GET['action'], $_GET['id']) && is_numeric($_GET['id'])) {
    $action = trim($_GET['action']);
    $id     = (int)$_GET['id'];
    $found  = false;

    foreach ($_SESSION['reviews'] as $i => $review) {
        if ((int)$review['id'] === $id) {
            $found = true;

            if ($action === 'approve') {
                $_SESSION['reviews'][$i]['status'] = 'Approved';
                $_SESSION['success'] = "Review approved successfully.";
            } elseif ($action === 'reject') {
                $_SESSION['reviews'][$i]['status'] = 'Rejected';
                $_SESSION['success'] = "Review rejected.";
            } else {
                $_SESSION['error'] = "Invalid action.";
            }

            break;
        }
    }

    if (!$found) {
        $_SESSION['error'] = "Review not found.";
    }

    header("Location: ../views/AdminReview.php");
    exit();
}

$_SESSION['reviews_view_data'] = $_SESSION['reviews'];

header("Location: ../views/AdminReview.php");
exit();
