<?php
session_start();

if (!isset($_SESSION['pharmacist_dashboard_view_data'])) {
    header("Location: ../controllers/pharmacistdashboard_controllers.php");
    exit();
}

$data    = $_SESSION['pharmacist_dashboard_view_data'];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset($_SESSION['pharmacist_dashboard_view_data'], $_SESSION['success'], $_SESSION['error']);

$name             = (string)($data['pharmacist_name'] ?? 'Siyam');
$pendingRx        = (int)($data['pendingRx'] ?? 0);
$limitsSet        = (int)($data['limitsSet'] ?? 0);
$awaitingPayments = (int)($data['awaitingPayments'] ?? 0);
$verifiedToday    = (int)($data['verifiedToday'] ?? 0);
$recentRecords    = $data['recentRecords'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - Dashboard</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist</h1>
    <p>Pharmacist panel</p>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php" class="active">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php">Prescriptions</a>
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

    <h2>Dashboard</h2>
    <p>Welcome back, <?= htmlspecialchars($name); ?></p>

    <br>

    <table border="1" width="100%">
        <tr align="center">
            <td>
                <h2><?= $pendingRx; ?></h2>
                <p>Pending prescriptions</p>
            </td>
            <td>
                <h2><?= $limitsSet; ?></h2>
                <p>Purchase limits set</p>
            </td>
            <td>
                <h2><?= $awaitingPayments; ?></h2>
                <p>Payments awaiting confirmation</p>
            </td>
            <td>
                <h2><?= $verifiedToday; ?></h2>
                <p>Verified today</p>
            </td>
        </tr>
    </table>

    <br><br>

    <fieldset>
        <legend><h3>Recent prescription records</h3></legend>

        <table border="1" width="100%">
            <tr>
                <th>Order</th>
                <th>Medicine</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($recentRecords)) { ?>
                <?php foreach ($recentRecords as $rec) { ?>
                    <?php
                    $st = (string)$rec['status'];
                    $badgeClass = 'pending';
                    if ($st === 'Verified') $badgeClass = 'ok';
                    elseif ($st === 'Rejected') $badgeClass = 'bad';
                    ?>
                    <tr align="center">
                        <td>#<?= htmlspecialchars((string)$rec['id']); ?></td>
                        <td><?= htmlspecialchars((string)$rec['medicine']); ?></td>
                        <td><?= htmlspecialchars((string)$rec['customer']); ?></td>
                        <td><span class="badge <?= htmlspecialchars($badgeClass); ?>"><?= htmlspecialchars($st); ?></span></td>
                        <td>
                            <a href="../controllers/pharmacistprescriptions_controllers.php?open=<?= urlencode((string)$rec['id']); ?>">
                                <input type="button" class="<?= $st === 'Pending' ? 'good' : ''; ?>" value="<?= $st === 'Pending' ? 'Verify' : 'View'; ?>">
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="5">No prescription records found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <br>

    <form action="../controllers/pharmacistdashboard_controllers.php" method="POST">
        <button type="submit" name="action" value="verify_prescriptions">Verify prescriptions</button>
        <button type="submit" name="action" value="set_limits">Set purchase limits</button>
        <button type="submit" name="action" value="confirm_payment">Confirm payment</button>
    </form>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
