<?php
session_start();

if (!isset($_SESSION['prescriptions_view_data'])) {
    header("Location: ../controllers/pharmacistprescriptions_controllers.php");
    exit();
}

$data     = $_SESSION['prescriptions_view_data'];
$pending  = $data['pending'] ?? [];
$selected = $data['selected'] ?? null;
$success  = $_SESSION['success'] ?? '';
$error    = $_SESSION['error'] ?? '';

unset($_SESSION['prescriptions_view_data'], $_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Pharmacist Panel</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist Panel</h1>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php" class="active">Prescriptions</a>
        <a href="../controllers/pharmacistpurchaselimit_controllers.php">Purchase limits</a>
        <a href="../controllers/pharmacistpayments_controllers.php">Payments</a>
        <a href="../controllers/pharmacistorders_controllers.php">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <br><br>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <fieldset>
        <legend><h2>Prescriptions</h2></legend>
        <p>Check before approving medicine orders</p>
    </fieldset>

    <br><br>

    <table border="0" width="100%" cellpadding="10" cellspacing="0">
        <tr valign="top">
            <td width="50%">
                <fieldset>
                    <legend><h3>Pending (<?= count($pending); ?>)</h3></legend>
                    <br>
                    <table border="1" width="100%" cellpadding="8" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Medicine</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pending)) { ?>
                                <?php foreach ($pending as $rx) { ?>
                                    <tr align="center">
                                        <td>#<?= htmlspecialchars((string)$rx['id']); ?></td>
                                        <td><?= htmlspecialchars((string)$rx['customer']); ?></td>
                                        <td><?= htmlspecialchars((string)$rx['medicine']); ?></td>
                                        <td>
                                            <a href="../controllers/pharmacistprescriptions_controllers.php?open=<?= urlencode((string)$rx['id']); ?>">
                                                <input type="button" value="Open">
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } else { ?>
                                <tr align="center">
                                    <td colspan="4">No pending prescriptions.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <br>
                </fieldset>
            </td>

            <td width="50%">
                <fieldset>
                    <?php if ($selected !== null) { ?>
                        <legend><h3>Order #<?= htmlspecialchars((string)$selected['id']); ?> prescription</h3></legend>
                        <br>
                        <table border="1" width="100%" height="150" cellpadding="0" cellspacing="0">
                            <tr>
                                <td align="center">Prescription image from customer</td>
                            </tr>
                        </table>

                        <br>
                        <table border="0" width="100%" cellpadding="5" cellspacing="0">
                            <tr>
                                <td><strong>Customer:</strong></td>
                                <td align="right"><?= htmlspecialchars((string)$selected['customer']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Medicine:</strong></td>
                                <td align="right"><?= htmlspecialchars((string)$selected['medicine']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Quantity:</strong></td>
                                <td align="right"><?= (int)($selected['quantity'] ?? 0); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Doctor:</strong></td>
                                <td align="right"><?= htmlspecialchars((string)($selected['doctor'] ?? 'N/A')); ?></td>
                            </tr>
                        </table>

                        <br>

                        <form action="../controllers/pharmacistprescriptions_controllers.php" method="POST" novalidate>
                            <input type="hidden" name="order_id" value="<?= htmlspecialchars((string)$selected['id']); ?>">
                            <label for="note"><strong>Note to customer:</strong></label><br>
                            <textarea id="note" name="note" rows="4" cols="40"><?= htmlspecialchars((string)($selected['note'] ?? '')); ?></textarea>
                            <br><br>
                            <input type="submit" class="good" name="approve_order" value="Approve order">
                            <input type="submit" class="danger" name="reject_prescription" value="Reject prescription">
                        </form>
                        <br>
                    <?php } else { ?>
                        <legend><h3>Prescription details</h3></legend>
                        <p>Select a pending prescription to review.</p>
                    <?php } ?>
                </fieldset>
            </td>
        </tr>
    </table>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
