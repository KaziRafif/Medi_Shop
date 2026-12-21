<?php
session_start();

if (!isset($_SESSION['rate_store_view_data'])) {
    $ratings       = $_SESSION['store_ratings'] ?? [];
    $total_ratings = count($ratings);
    $sum_ratings   = 0;
    foreach ($ratings as $item) {
        $sum_ratings += (int)($item['rating'] ?? 0);
    }
    $avg_rating = $total_ratings > 0 ? round($sum_ratings / $total_ratings, 1) : 4.6;

    $_SESSION['rate_store_view_data'] = [
        'avg_rating'    => $avg_rating,
        'total_ratings' => $total_ratings,
        'ratings'       => $ratings,
    ];
}

$view_data     = $_SESSION['rate_store_view_data'];
$avg_rating    = (float)($view_data['avg_rating'] ?? 4.6);
$total_ratings = (int)($view_data['total_ratings'] ?? 0);
$ratings       = $view_data['ratings'] ?? [];

$errors  = $_SESSION['rating_errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$old     = $_SESSION['old_store_rating'] ?? [];

unset(
    $_SESSION['rate_store_view_data'],
    $_SESSION['rating_errors'],
    $_SESSION['success'],
    $_SESSION['old_store_rating']
);

$sel_rating  = (int)($old['rating'] ?? 5);
$sel_comment = (string)($old['comment'] ?? '');
$star_count  = max(1, min(5, (int)round($avg_rating)));
$stars_text  = str_repeat('*', $star_count);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Rate Our Store</title>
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

    <h2>Rate our store</h2>
    <p>How was your overall experience?</p>

    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <table width="100%">
        <tr>
        <td width="50%" valign="top">
            <fieldset align="center" style="text-align: center;">
                <h1 style="font-size: 36px;"><?= number_format($avg_rating, 1); ?> / 5</h1>
                <p style="font-size: 24px;"><?= htmlspecialchars($stars_text); ?></p>
                <p>(<?= $total_ratings; ?> ratings)</p>
            </fieldset>
        </td>
        <td width="50%" valign="top">
            <fieldset>
                <legend><h3>Leave a rating</h3></legend>

                <?php if (!empty($errors)) { ?>
                    <ul style="color: red;">
                        <?php foreach ($errors as $err) { ?>
                            <li><?= htmlspecialchars($err); ?></li>
                        <?php } ?>
                    </ul>
                <?php } ?>

                <form action="../controllers/customerrateourstore_controllers.php" method="POST" novalidate>
                    <label>Your rating</label><br>
                    <select name="rating" style="width: 100%;">
                        <option value="5" <?= $sel_rating === 5 ? 'selected' : ''; ?>>5 - *****</option>
                        <option value="4" <?= $sel_rating === 4 ? 'selected' : ''; ?>>4 - ****</option>
                        <option value="3" <?= $sel_rating === 3 ? 'selected' : ''; ?>>3 - ***</option>
                        <option value="2" <?= $sel_rating === 2 ? 'selected' : ''; ?>>2 - **</option>
                        <option value="1" <?= $sel_rating === 1 ? 'selected' : ''; ?>>1 - *</option>
                    </select>
                    <br><br>
                    <label>Comment (optional)</label><br>
                    <textarea name="comment" rows="4" style="width: 100%;"><?= htmlspecialchars($sel_comment); ?></textarea>
                    <br><br>
                    <input type="submit" value="Submit rating">
                </form>
            </fieldset>
        </td>
        </tr>
    </table>

    <br>

    <fieldset>
    <legend><h3>Recent ratings</h3></legend>
    <table border="1" width="100%" cellspacing="0">
        <tr>
            <th>Rating</th><th>Comment</th><th>Date</th>
        </tr>
        <?php if (!empty($ratings)) { ?>
            <?php foreach ($ratings as $item) { ?>
                <tr align="center">
                    <td><?= (int)($item['rating'] ?? 0); ?> / 5</td>
                    <td><?= htmlspecialchars((string)($item['comment'] ?? '')); ?></td>
                    <td><?= htmlspecialchars((string)($item['date'] ?? '')); ?></td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr><td colspan="3" align="center">No ratings yet.</td></tr>
        <?php } ?>
    </table>
    </fieldset>

    <script src="../assets/script.js"></script>
</body>
</html>
