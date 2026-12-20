<?php
session_start();

// Faculty style: view e data ashe controller theke
if (!isset($_SESSION['reviews_view_data'])) {
    header("Location: ../controllers/review_controllers.php");
    exit();
}

$reviews = $_SESSION['reviews_view_data'];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset(
    $_SESSION['reviews_view_data'],
    $_SESSION['success'],
    $_SESSION['error']
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
       <link rel="stylesheet" href="../assets/style.css">

    <title>MediShop Admin - Reviews</title>
</head>
<body>
    
    <h1>MediShop Admin</h1>
    <p>Admin panel</p>
    
    <div>
        <a href="Admindeshboard.php">Dashboard</a>
        <a href="AdminMedicines.php">Medicines</a>
        <a href="AdminCategories.php">Categories</a>
        <a href="AdminOrders.php">Orders</a>
        <a href="AdminReview.php">Reviews</a>
        <a href="AdminCustomer.php">Customers</a>
        <a href="AdminPharmacist.php">Pharmacist</a>
        <a href="AdminExpiryanddamaged.php">Expiry & Damaged</a>
        <a href="../controllers/logout_controllers.php" class="logout" >Logout</a>
    </div>
    
    
    <fieldset>
        <legend>
            <h2>Reviews</h2>
        </legend>
        <p>Approve or reject customer reviews</p>

        <?php if ($error !== '') { ?>
            <div style="color: red;"><?= htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if ($success !== '') { ?>
            <div style="color: green;"><?= htmlspecialchars($success); ?></div>
        <?php } ?>
        
        
        <table border="1" width="100%">
            <tr>
                <th>MEDICINE</th>
                <th>CUSTOMER</th>
                <th>RATING</th>
                <th>COMMENT</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php if (!empty($reviews)) { ?>
                <?php foreach ($reviews as $review) { ?>
                    <?php
                    $status = (string)($review['status'] ?? 'Pending');
                    $status_class = 'pending';
                    if ($status === 'Approved') {
                        $status_class = 'ok';
                    } elseif ($status === 'Rejected') {
                        $status_class = 'bad';
                    }
                    ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$review['medicine']); ?></td>
                        <td><?= htmlspecialchars((string)$review['customer']); ?></td>
                        <td><?= htmlspecialchars((string)$review['rating']); ?></td>
                        <td><?= htmlspecialchars((string)$review['comment']); ?></td>
                        <td><span class="status <?= htmlspecialchars($status_class); ?>"><?= htmlspecialchars($status); ?></span></td>
                        <td>
                        <?php if ($status === 'Pending') { ?>
                            <a href="../controllers/review_controllers.php?action=approve&id=<?= urlencode((string)$review['id']); ?>" onclick="return confirm('Approve this review?')">
                                <input type="button" class="green" value="Approve">
                            </a>
                            <a href="../controllers/review_controllers.php?action=reject&id=<?= urlencode((string)$review['id']); ?>" onclick="return confirm('Reject this review?')">
                                <input type="button" class="danger" value="Reject">
                            </a>
                        <?php } elseif ($status === 'Approved') { ?>
                            <a href="../controllers/review_controllers.php?action=reject&id=<?= urlencode((string)$review['id']); ?>" onclick="return confirm('Reject this review?')">
                                <input type="button" class="danger" value="Reject">
                            </a>
                        <?php } else { ?>
                            <a href="../controllers/review_controllers.php?action=approve&id=<?= urlencode((string)$review['id']); ?>" onclick="return confirm('Approve this review?')">
                                <input type="button" class="green" value="Approve">
                            </a>
                        <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="6">No reviews found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
