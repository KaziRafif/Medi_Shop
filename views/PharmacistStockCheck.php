<?php
session_start();

if (!isset($_SESSION['stock_view_data'])) {
    header("Location: ../controllers/pharmaciststockcheck_controllers.php");
    exit();
}

$stocks = $_SESSION['stock_view_data'];
$search = (string)($_SESSION['stock_search'] ?? '');

unset($_SESSION['stock_view_data'], $_SESSION['stock_search']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - Stock Check</title>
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
        <a href="../controllers/pharmacistorders_controllers.php">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php" class="active">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <br><br>

    <h2>Stock check</h2>
    <p>View only</p>

    <br>

    <form action="../controllers/pharmaciststockcheck_controllers.php" method="GET">
        <label for="q" class="sr-only">Search medicine</label>
        <input type="text" id="q" name="q" placeholder="Search medicine" size="40" value="<?= htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
        <?php if ($search !== '') { ?>
            <a href="../controllers/pharmaciststockcheck_controllers.php">
                <input type="button" value="Reset">
            </a>
        <?php } ?>
    </form>

    <br><br>

    <fieldset>
        <legend><h3>Stock Information</h3></legend>

        <table border="1" width="100%">
            <tr>
                <th>Medicine</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Expiry</th>
                <th>Needs prescription</th>
            </tr>
            <?php if (!empty($stocks)) { ?>
                <?php foreach ($stocks as $item) { ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$item['name']); ?></td>
                        <td><?= htmlspecialchars((string)$item['category']); ?></td>
                        <td>
                            <?= htmlspecialchars((string)$item['stock']); ?>
                            <?php if (!empty($item['flag'])) { ?>
                                <strong>[<?= htmlspecialchars((string)$item['flag']); ?>]</strong>
                            <?php } ?>
                        </td>
                        <td>
                            <?= htmlspecialchars((string)$item['expiry']); ?>
                            <?php if (!empty($item['expiring'])) { ?>
                                <strong>[Expiring]</strong>
                            <?php } ?>
                        </td>
                        <td><?= htmlspecialchars((string)$item['rx']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="5">No medicines found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
