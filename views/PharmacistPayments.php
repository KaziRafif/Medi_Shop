<?php
session_start();

if (!isset($_SESSION['payments_view_data'])) {
    header("Location: ../controllers/pharmacistpayments_controllers.php");
    exit();
}

$payments = $_SESSION['payments_view_data'];
$filter   = (string)($_SESSION['payment_filter'] ?? 'all');
$success  = $_SESSION['success'] ?? '';
$error    = $_SESSION['error'] ?? '';

unset($_SESSION['payments_view_data'], $_SESSION['payment_filter'], $_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - Payments</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist</h1>
    <p>Pharmacist panel</p>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php">Prescriptions</a>
        <a href="../controllers/pharmacistpurchaselimit_controllers.php">Purchase limits</a>
        <a href="../controllers/pharmacistpayments_controllers.php" class="active">Payments</a>
        <a href="../controllers/pharmacistorders_controllers.php">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>
    <br><br>

    <h2>Payments</h2>
    <p>Confirm customer payments</p>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <br>

    <form action="../controllers/pharmacistpayments_controllers.php" method="GET">
        <label for="status">Payment status</label>
        <select id="status" name="status">
            <option value="all" <?= $filter === 'all' ? 'selected' : ''; ?>>All</option>
            <option value="pending" <?= $filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="confirmed" <?= $filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
        </select>
        <input type="submit" value="Filter">
    </form>
    <br><br>

    <fieldset>
        <legend><h3>Payment Records</h3></legend>

        <table border="1" width="100%">
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Transaction ID</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($payments)) { ?>
                <?php foreach ($payments as $pay) { ?>
                    <?php
                    $st = (string)$pay['status'];
                    $badgeClass = 'pending';
                    if ($st === 'Confirmed') $badgeClass = 'ok';
                    elseif ($st === 'Rejected') $badgeClass = 'bad';
                    ?>
                    <tr align="center">
                        <td>#<?= htmlspecialchars((string)$pay['id']); ?></td>
                        <td><?= htmlspecialchars((string)$pay['customer']); ?></td>
                        <td><?= htmlspecialchars((string)$pay['amount']); ?></td>
                        <td><?= htmlspecialchars((string)$pay['method']); ?></td>
                        <td><?= htmlspecialchars((string)$pay['trx_id']); ?></td>
                        <td><span class="badge <?= htmlspecialchars($badgeClass); ?>"><?= htmlspecialchars($st); ?></span></td>
                        <td>
                            <?php if ($st === 'Awaiting') { ?>
                                <a href="../controllers/pharmacistpayments_controllers.php?action=confirm&id=<?= urlencode((string)$pay['id']); ?>" onclick="return confirm('Confirm payment?')">
                                    <input type="button" class="good" value="Confirm">
                                </a>
                                <a href="../controllers/pharmacistpayments_controllers.php?action=reject&id=<?= urlencode((string)$pay['id']); ?>" onclick="return confirm('Reject payment?')">
                                    <input type="button" class="danger" value="Reject">
                                </a>
                            <?php } else { ?>
                                <span><?= htmlspecialchars($st); ?></span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="7">No payment records found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <br><br>

    <fieldset>
        <legend><h3>Verify Payment Status</h3></legend>

        <form action="../controllers/pharmacistpayments_controllers.php" method="POST" novalidate>
            <label for="trx_id">Transaction ID:</label>
            <input type="text" id="trx_id" name="trx_id" placeholder="e.g. 8F2K91LQ">

            <label for="payment_action">Action:</label>
            <select id="payment_action" name="payment_action">
                <option value="confirm">Confirm</option>
                <option value="reject">Reject</option>
            </select>

            <label for="payment_remark">Remark:</label>
            <input type="text" id="payment_remark" name="payment_remark" placeholder="Optional remark">

            <input type="submit" class="good" name="save_payment" value="Save payment status">
        </form>
    </fieldset>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
