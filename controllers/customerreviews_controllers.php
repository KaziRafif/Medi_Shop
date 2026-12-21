<?php
session_start();

if (!isset($_SESSION['reviews']) || !is_array($_SESSION['reviews'])) {
    $_SESSION['reviews'] = [
        [
            'medicine' => 'Napa',
            'rating'   => 5,
            'comment'  => 'Works quickly and reliably.',
            'date'     => '02 Nov',
        ],
    ];
}

if (!isset($_SESSION['feedbacks']) || !is_array($_SESSION['feedbacks'])) {
    $_SESSION['feedbacks'] = [
        [
            'subject' => 'Delivery speed',
            'message' => 'Express delivery arrived on time.',
            'date'    => '02 Nov',
        ],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = trim($_POST['form_type'] ?? '');

    if ($form_type === 'review') {
        $medicine = trim($_POST['medicine'] ?? '');
        $rating   = (int)($_POST['rating'] ?? 0);
        $comment  = trim($_POST['comment'] ?? '');

        $_SESSION['old_review'] = [
            'medicine' => $medicine,
            'rating'   => $rating,
            'comment'  => $comment,
        ];

        $errors = [];
        if ($medicine === '' || $medicine === 'Select a medicine') {
            $errors[] = "Please select a medicine.";
        }
        if ($rating < 1 || $rating > 5) {
            $errors[] = "Please select a rating between 1 and 5.";
        }

        if (!empty($errors)) {
            $_SESSION['review_errors'] = $errors;
            header("Location: ../views/CustomerReviewsansdFieldset.php");
            exit();
        }

        $_SESSION['reviews'][] = [
            'medicine' => $medicine,
            'rating'   => $rating,
            'comment'  => $comment,
            'date'     => date('d M'),
        ];

        unset($_SESSION['old_review'], $_SESSION['review_errors']);
        $_SESSION['success'] = "Review submitted successfully!";
        header("Location: ../views/CustomerReviewsansdFieldset.php");
        exit();
    }

    if ($form_type === 'feedback') {
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $_SESSION['old_feedback'] = [
            'subject' => $subject,
            'message' => $message,
        ];

        $errors = [];
        if ($message === '') {
            $errors[] = "Feedback message is required.";
        }

        if (!empty($errors)) {
            $_SESSION['feedback_errors'] = $errors;
            header("Location: ../views/CustomerReviewsansdFieldset.php");
            exit();
        }

        $_SESSION['feedbacks'][] = [
            'subject' => $subject !== '' ? $subject : 'General',
            'message' => $message,
            'date'    => date('d M'),
        ];

        unset($_SESSION['old_feedback'], $_SESSION['feedback_errors']);
        $_SESSION['success'] = "Feedback sent successfully!";
        header("Location: ../views/CustomerReviewsansdFieldset.php");
        exit();
    }
}

$_SESSION['reviews_view_data'] = [
    'reviews'   => $_SESSION['reviews'],
    'feedbacks' => $_SESSION['feedbacks'],
];

header("Location: ../views/CustomerReviewsansdFieldset.php");
exit();
