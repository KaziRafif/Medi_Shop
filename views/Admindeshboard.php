<?php
session_start();


if (!isset($_SESSION['dashboard_view_data']) || !is_array($_SESSION['dashboard_view_data'])) {
    header("Location: ../controllers/admindashboard_controllers.php");
    exit();
}

$stats = $_SESSION['dashboard_view_data'];
$error = $_SESSION['error'] ?? '';


unset($_SESSION['error']);

$totalMedicines  = (int)($stats['totalMedicines'] ?? 0);
$registeredUsers = (int)($stats['registeredUsers'] ?? 0);
$totalOrders     = (int)($stats['totalOrders'] ?? 0);
$pendingOrders   = (int)($stats['pendingOrders'] ?? 0);
$pendingReviews  = (int)($stats['pendingReviews'] ?? 0);
$newFeedback     = (int)($stats['newFeedback'] ?? 0);
$expiringSoon    = (int)($stats['expiringSoon'] ?? 0);
$damagedStock    = (int)($stats['damagedStock'] ?? 0);
$recentOrders    = is_array($stats['recentOrders'] ?? null) ? $stats['recentOrders'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/style.css">
    <title>MediShop Admin Dashboard</title>
</head>
<body>

    <h1>MediShop Admin</h1>

    <div>
        <a href="../controllers/admindashboard_controllers.php">Dashboard</a>
        <a href="AdminMedicines.php">Medicines</a>
        <a href="AdminCategories.php">Categories</a>
        <a href="AdminOrders.php">Orders</a>
        <a href="AdminReview.php">Reviews</a>
        <a href="AdminCustomer.php">Customers</a>
        <a href="AdminPharmacist.php">Pharmacist</a>
        <a href="AdminExpiryanddamaged.php">Expiry & Damaged</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <?php if ($error !== '') { ?>
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>

    <fieldset>
        <legend>
            <h2>Dashboard</h2>
        </legend>
        <p>Welcome back, Administrator</p>
    </fieldset>

    <fieldset>
        <legend>
            <h3>Statistics</h3>
        </legend>
        <table border="1" width="100%">
        <tr>
        <td>
            <h2><?= $totalMedicines; ?></h2>
            <label>Total Medicines</label>
        </td>
        <td>
            <h2><?= $registeredUsers; ?></h2>
            <label>Registered Customers</label>
        </td>
        <td>
            <h2><?= $totalOrders; ?></h2>
            <label>Total Orders</label>
        </td>
        <td>
            <h2><?= $pendingOrders; ?></h2>
            <label>Pending Orders</label>
        </td>
    </tr>
    <tr>
        <td>
            <h2><?= $pendingReviews; ?></h2>
            <label>Reviews Awaiting Approval</label>
        </td>
        <td>
            <h2><?= $newFeedback; ?></h2>
            <label>New Feedback</label>
        </td>
        <td>
            <h2><?= $expiringSoon; ?></h2>
            <label>Expiring Soon</label>
        </td>
        <td>
            <h2><?= $damagedStock; ?></h2>
            <label>Damaged Stock</label>
        </td>
        </tr>
        </table>
    </fieldset>

    <fieldset>
        <legend>
            <h3>Recent Orders</h3>
        </legend>
        <table border="1" width="100%">
            <tr>
                <th>ID</th>
                <th>CUSTOMER</th>
                <th>TOTAL</th>
                <th>PAYMENT</th>
                <th>DATE</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php if (!empty($recentOrders)) { ?>
                <?php foreach ($recentOrders as $order) { ?>
                <tr align="center">
                <td><?= htmlspecialchars((string)($order['id'] ?? '')); ?></td>
                <td><?= htmlspecialchars((string)($order['customer'] ?? '')); ?></td>
                <td><?= htmlspecialchars((string)($order['total'] ?? '')); ?></td>
                <td><?= htmlspecialchars((string)($order['payment'] ?? '')); ?></td>
                <td><?= htmlspecialchars((string)($order['date'] ?? '')); ?></td>
                <td><?= htmlspecialchars((string)($order['status'] ?? '')); ?></td>
                    <td><a href="AdminOrders.php">View</a></td>
                </tr>
                <?php } ?>
            <?php } else { ?>
            <tr>
                <td colspan="7" align="center">
                    <br>No orders yet<br><br>
                </td>
            </tr>
            <?php } ?>
        </table>
    </fieldset>

    <fieldset>
        <legend><h3>Quick Actions</h3></legend>
        <form action="../controllers/admindashboard_controllers.php" method="post">
            <button type="submit" name="action" value="add_medicine">+ Add Medicine</button>
            <button type="submit" name="action" value="add_category">+ Add Category</button>
            <button type="submit" name="action" value="manage_orders">Manage Orders</button>
            <button type="submit" name="action" value="manage_pharmacists">Manage Pharmacists</button>
        </form>
    </fieldset>

    <script src="../assets/script.js"></script>
</body>
</html>
