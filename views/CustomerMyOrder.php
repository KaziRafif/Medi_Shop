<?php
session_start();

if (!isset($_SESSION['my_orders_view_data'])) {
    header("Location: ../controllers/customermyorder_controllers.php");
    exit();
}

$orders  = $_SESSION['my_orders_view_data'];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset(
    $_SESSION['my_orders_view_data'],
    $_SESSION['success'],
    $_SESSION['error']
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - My Orders</title>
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

    <h2>My orders</h2>
    <p>Track all your purchase history</p>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>

    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <fieldset>
        <table border="1" width="100%" cellspacing="0">
            <tr>
                <th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Prescription</th><th>Payment</th><th>Status</th>
            </tr>
            <?php if (!empty($orders)) { ?>
                <?php foreach ($orders as $order) { ?>
                <?php
                $payment_badge = ($order['payment'] === 'Confirmed') ? 'ok' : 'pending';
                $status_badge  = ($order['status'] === 'Delivered') ? 'ok' : 'pending';
                ?>
                <tr align="center">
                    <td><?= htmlspecialchars($order['id']); ?></td>
                    <td><?= htmlspecialchars($order['date']); ?></td>
                    <td><?= (int)$order['items_count']; ?></td>
                    <td>$<?= htmlspecialchars((string)$order['total']); ?></td>
                    <td><?= htmlspecialchars($order['prescription']); ?></td>
                    <td><span class="badge <?= $payment_badge; ?>"><?= htmlspecialchars($order['payment']); ?></span></td>
                    <td><span class="badge <?= $status_badge; ?>"><?= htmlspecialchars($order['status']); ?></span></td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" align="center">No orders yet.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <fieldset>
        <legend><h3>Empty state (new customer)</h3></legend>
        <p align="center">No orders yet. Start shopping to see your orders here.</p>
        <p align="center">
            <a href="CustomerBrowseMedicine.php">
                <input type="button" value="Browse medicines">
            </a>
        </p>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
