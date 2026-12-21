<?php
session_start();

if (!isset($_SESSION['pharmacist_orders_view_data'])) {
    header("Location: ../controllers/pharmacistorders_controllers.php");
    exit();
}

$orders  = $_SESSION['pharmacist_orders_view_data'];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset($_SESSION['pharmacist_orders_view_data'], $_SESSION['success'], $_SESSION['error']);

function badgeClass(string $val): string {
    if (in_array($val, ['Verified', 'Confirmed', 'Ready', 'Handed over'], true)) return 'ok';
    if ($val === 'Rejected') return 'bad';
    return 'pending';
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - Orders</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist</h1>
    <p>Pharmacist panel</p>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php">Prescriptions</a>
        <a href="../controllers/pharmacistpurchaselimit_controllers.php">Purchase limits</a>
        <a href="../controllers/pharmacistpayments_controllers.php">Payments</a>
        <a href="../controllers/pharmacistorders_controllers.php" class="active">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <br><br>

    <h2>Orders</h2>
    <p>Ready to hand over</p>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <br>

    <fieldset>
        <legend><h3>Orders List</h3></legend>

        <table border="1" width="100%">
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Prescription</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($orders)) { ?>
                <?php foreach ($orders as $order) { ?>
                    <tr align="center">
                        <td>#<?= htmlspecialchars((string)$order['id']); ?></td>
                        <td><?= htmlspecialchars((string)$order['customer']); ?></td>
                        <td><?= htmlspecialchars((string)$order['type']); ?></td>
                        <td><span class="badge <?= badgeClass((string)$order['prescription']); ?>"><?= htmlspecialchars((string)$order['prescription']); ?></span></td>
                        <td><span class="badge <?= badgeClass((string)$order['payment']); ?>"><?= htmlspecialchars((string)$order['payment']); ?></span></td>
                        <td><span class="badge <?= badgeClass((string)$order['status']); ?>"><?= htmlspecialchars((string)$order['status']); ?></span></td>
                        <td>
                            <?php if ($order['status'] === 'Ready') { ?>
                                <a href="../controllers/pharmacistorders_controllers.php?handover=<?= urlencode((string)$order['id']); ?>" onclick="return confirm('Mark as handed over?')">
                                    <input type="button" class="good" value="Mark handed over">
                                </a>
                            <?php } else { ?>
                                <span><?= htmlspecialchars((string)$order['status']); ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="7">No orders found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <br><br>

    <fieldset>
        <legend><h3>Update Order Status</h3></legend>

        <form action="../controllers/pharmacistorders_controllers.php" method="POST" novalidate>
            <label for="order_id">Order:</label>
            <select id="order_id" name="order_id">
                <?php foreach ($orders as $order) { ?>
                    <option value="<?= htmlspecialchars((string)$order['id']); ?>">#<?= htmlspecialchars((string)$order['id']); ?></option>
                <?php } ?>
            </select>

            <label for="order_status">Status:</label>
            <select id="order_status" name="order_status">
                <option value="on_hold">On hold</option>
                <option value="ready">Ready</option>
                <option value="handed_over">Handed over</option>
            </select>

            <label for="handover_note">Handover note:</label>
            <input type="text" id="handover_note" name="handover_note" placeholder="Optional note">

            <input type="submit" class="good" name="update_order" value="Update order">
        </form>
    </fieldset>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
