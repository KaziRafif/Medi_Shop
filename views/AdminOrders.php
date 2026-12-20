<?php
session_start();


if (!isset($_SESSION['orders_view_data']) || !is_array($_SESSION['orders_view_data'])) {
    header("Location: ../controllers/order_controllers.php");
    exit();
}

$orders  = $_SESSION['orders_view_data'];
$search  = (string)($_SESSION['order_search'] ?? '');
$errors  = is_array($_SESSION['errors'] ?? null) ? $_SESSION['errors'] : [];
$success = (string)($_SESSION['success'] ?? '');
$error   = (string)($_SESSION['error'] ?? '');


unset(
    $_SESSION['errors'],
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

    <title>Orders</title>
</head>
<body>

    <h1>MediShop Admin</h1>

    <div>
        <a href="../controllers/admindashboard_controllers.php">Dashboard</a>
        <a href="AdminMedicines.php">Medicines</a>
        <a href="AdminCategories.php">Categories</a>
        <a href="../controllers/order_controllers.php">Orders</a>
        <a href="AdminReview.php">Reviews</a>
        <a href="AdminCustomer.php">Customers</a>
        <a href="AdminPharmacist.php">Pharmacist</a>
        <a href="AdminExpiryanddamaged.php">Expiry & Damaged</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <fieldset>
        <legend>
            <h2>Orders</h2>
        </legend>
        <p>Track delivery and pickup</p>

        <?php if (!empty($errors)) { ?>
            <div style="color: red;">
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars((string)$err); ?></li>
                <?php } ?>
            </ul>
            </div>
        <?php } ?>

        <?php if ($error !== '') { ?>
            <div style="color: red;"><b><?= htmlspecialchars($error); ?></b></div>
        <?php } ?>

        <?php if ($success !== '') { ?>
            <div style="color: green;"><b><?= htmlspecialchars($success); ?></b></div>
        <?php } ?>

        <form id="..." method="post" action="../controllers/order_controllers.php">

            <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Search order or customer" size="30">
            <input type="submit" value="Search">
            <?php if ($search !== '') { ?>
                <a href="../controllers/order_controllers.php">
                    <input type="button" value="Reset">
                </a>
            <?php } ?>
        </form>
        <br>

        <table border="1" width="100%">
            <tr>
                <th>ID</th>
                <th>CUSTOMER</th>
                <th>TYPE</th>
                <th>TOTAL</th>
                <th>RIDER</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php if (!empty($orders)) { ?>
                <?php foreach ($orders as $order) { ?>
                    <?php
                    $oid      = (string)($order['id'] ?? '');
                    $customer = (string)($order['customer'] ?? '');
                    $type     = (string)($order['type'] ?? 'Home delivery');
                    $total    = (string)($order['total'] ?? '');
                    $riderVal = (string)($order['rider'] ?? '');
                    $statusVal= (string)($order['status'] ?? 'Pending');

                    $form_id  = 'order_form_' . preg_replace('/[^A-Za-z0-9_-]/', '', $oid);
                    $riders   = is_array($order['riders'] ?? null) ? $order['riders'] : ['Raju', 'Ratul', 'Rahul'];
                    $statuses = is_array($order['statuses'] ?? null) ? $order['statuses'] : ['Pending', 'Ready', 'On the Way', 'Delivered'];
                    ?>
                    <tr align="center">
                    <td><?= htmlspecialchars($oid); ?></td>
                    <td><?= htmlspecialchars($customer); ?></td>
                    <td><?= htmlspecialchars($type); ?></td>
                    <td><?= htmlspecialchars($total); ?></td>
                    <td>
                        <?php if ($type === 'Pickup') { ?>
                            Not needed
                        <?php } else { ?>
                        <select name="rider" form="<?= htmlspecialchars($form_id); ?>">
                        <?php foreach ($riders as $r) { ?>
                            <option value="<?= htmlspecialchars((string)$r); ?>" <?= $riderVal === (string)$r ? 'selected' : ''; ?>>
                                <?= htmlspecialchars((string)$r); ?>
                            </option>
                        <?php } ?>
                        </select>
                        <?php } ?>
                    </td>
                    <td>
                    <select name="status" form="<?= htmlspecialchars($form_id); ?>">
                        <?php foreach ($statuses as $st) { ?>
                            <option value="<?= htmlspecialchars((string)$st); ?>" <?= $statusVal === (string)$st ? 'selected' : ''; ?>>
                                <?= htmlspecialchars((string)$st); ?>
                            </option>
                        <?php } ?>
                    </select>
                    </td>
                    <td>
                    <form id="<?= htmlspecialchars($form_id); ?>" method="post" action="../controllers/order_controllers.php">
                        <input type="hidden" name="order_id" value="<?= htmlspecialchars($oid); ?>">
                        <?php if ($type === 'Pickup') { ?>
                            <input type="hidden" name="rider" value="Not needed">
                        <?php } ?>
                        <input type="submit" value="Update">
                    </form>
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
    <script src="../assets/script.js"></script>
</body>
</html>
