<?php
session_start();

if (!isset($_SESSION['reviews_view_data'])) {
    $_SESSION['reviews_view_data'] = [
        'reviews'   => $_SESSION['reviews'] ?? [],
        'feedbacks' => $_SESSION['feedbacks'] ?? [],
    ];
}

$view_data = $_SESSION['reviews_view_data'];
$reviews   = $view_data['reviews'] ?? [];
$feedbacks = $view_data['feedbacks'] ?? [];

$review_errors   = $_SESSION['review_errors'] ?? [];
$feedback_errors = $_SESSION['feedback_errors'] ?? [];
$success         = $_SESSION['success'] ?? '';
$old_review      = $_SESSION['old_review'] ?? [];
$old_feedback    = $_SESSION['old_feedback'] ?? [];

unset(
    $_SESSION['reviews_view_data'],
    $_SESSION['review_errors'],
    $_SESSION['feedback_errors'],
    $_SESSION['success'],
    $_SESSION['old_review'],
    $_SESSION['old_feedback']
);

$sel_med     = (string)($old_review['medicine'] ?? '');
$sel_rating  = (int)($old_review['rating'] ?? 5);
$sel_comment = (string)($old_review['comment'] ?? '');

$fb_subject  = (string)($old_feedback['subject'] ?? '');
$fb_message  = (string)($old_feedback['message'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Reviews and Feedback</title>
    <link rel="stylesheet" href="../assets/style(sifa).css">
</head>
<body>

    <h1>MediShop</h1>

    <div>
        <a href="CustomerBrowseMedicine.php" class="active">Browse medicines</a>
        <a href="CustomerCheckout.php">Checkout</a>
        <a href="CustomerMyOrder.php">My orders</a>
        <a href="CustomerUploadPrescription.php" class="active">Upload prescription</a>
        <a href="CustomerReviewsansdFieldset.php">Reviews and feedback</a>
        <a href="CustomerRateourStore.php">Rate our store</a>
        <a href="Customerpanel.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <h2>Reviews and feedback</h2>
    <p>Rate a medicine or tell us anything else</p>

    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <table width="100%">
        <tr>
            <td width="50%" valign="top">
                <fieldset>
                    <legend><h3>Write a review</h3></legend>

                    <?php if (!empty($review_errors)) { ?>
                        <ul style="color: red;">
                            <?php foreach ($review_errors as $err) { ?>
                                <li><?= htmlspecialchars($err); ?></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>

                    <form action="../controllers/customerreviews_controllers.php" method="POST" novalidate>
                        <input type="hidden" name="form_type" value="review">

                        <label>Medicine </label><br>
                        <select name="medicine" style="width: 100%;">
                            <option value="">Select a medicine</option>
                            <option value="Herbal syrup" <?= $sel_med === 'Herbal syrup' ? 'selected' : ''; ?>>Herbal syrup</option>
                            <option value="Napa" <?= $sel_med === 'Napa' ? 'selected' : ''; ?>>Napa</option>
                            <option value="Amoxicillin" <?= $sel_med === 'Amoxicillin' ? 'selected' : ''; ?>>Amoxicillin</option>
                        </select>
                        <br><br>

                        <label>Your rating</label><br>
                        <select name="rating" style="width: 100%;">
                            <option value="5" <?= $sel_rating === 5 ? 'selected' : ''; ?>>5 - * * * * *</option>
                            <option value="4" <?= $sel_rating === 4 ? 'selected' : ''; ?>>4 - * * * *</option>
                            <option value="3" <?= $sel_rating === 3 ? 'selected' : ''; ?>>3 - * * *</option>
                            <option value="2" <?= $sel_rating === 2 ? 'selected' : ''; ?>>2 - * *</option>
                            <option value="1" <?= $sel_rating === 1 ? 'selected' : ''; ?>>1 - *</option>
                        </select>
                        <br><br>

                        <label>Comment (optional)</label><br>
                        <textarea name="comment" rows="4" style="width: 100%;"><?= htmlspecialchars($sel_comment); ?></textarea>
                        <br><br>

                        <input type="submit" value="Submit review">
                    </form>
                </fieldset>
            </td>

            <td width="50%" valign="top">
                <fieldset>
                    <legend><h3>Send feedback</h3></legend>

                    <?php if (!empty($feedback_errors)) { ?>
                        <ul style="color: red;">
                            <?php foreach ($feedback_errors as $err) { ?>
                                <li><?= htmlspecialchars($err); ?></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>

                    <form action="../controllers/customerreviews_controllers.php" method="POST" novalidate>
                        <input type="hidden" name="form_type" value="feedback">

                        <label>Subject (optional)</label><br>
                        <input type="text" name="subject" value="<?= htmlspecialchars($fb_subject); ?>" style="width: 100%;">
                        <br><br>

                        <label>Message</label><br>
                        <textarea name="message" rows="4" style="width: 100%;"><?= htmlspecialchars($fb_message); ?></textarea>
                        <br><br>

                        <input type="submit" value="Send feedback">
                    </form>
                </fieldset>
            </td>
        </tr>
    </table>

    <br>

    <fieldset>
        <legend><h3>Submitted reviews</h3></legend>
        <table border="1" width="100%" cellspacing="0">
            <tr>
                <th>Medicine</th><th>Rating</th><th>Comment</th><th>Date</th>
            </tr>
            <?php if (!empty($reviews)) { ?>
                <?php foreach ($reviews as $rev) { ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$rev['medicine']); ?></td>
                        <td><?= (int)$rev['rating']; ?> / 5</td>
                        <td><?= htmlspecialchars((string)$rev['comment']); ?></td>
                        <td><?= htmlspecialchars((string)$rev['date']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="4" align="center">No reviews yet.</td></tr>
            <?php } ?>
        </table>
    </fieldset>

    <br>

    <fieldset>
        <legend><h3>Submitted feedback</h3></legend>
        <table border="1" width="100%" cellspacing="0">
            <tr>
                <th>Subject</th><th>Message</th><th>Date</th>
            </tr>
            <?php if (!empty($feedbacks)) { ?>
                <?php foreach ($feedbacks as $fb) { ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$fb['subject']); ?></td>
                        <td><?= htmlspecialchars((string)$fb['message']); ?></td>
                        <td><?= htmlspecialchars((string)$fb['date']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="3" align="center">No feedback yet.</td></tr>
            <?php } ?>
        </table>
    </fieldset>

    <script src="../assets/script.js"></script>
</body>
</html>
