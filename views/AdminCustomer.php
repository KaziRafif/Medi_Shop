<?php
session_start();

// Faculty style: view e data ashe controller theke
if (!isset($_SESSION['customers_view_data'])) {
    header("Location: ../controllers/admincustomer_controllers.php");
    exit();
}

$customers         = $_SESSION['customers_view_data'];
$search            = $_SESSION['customer_search'] ?? '';
$selected_customer = $_SESSION['selected_customer'] ?? null;
$errors            = $_SESSION['errors'] ?? [];
$success           = $_SESSION['success'] ?? '';
$error             = $_SESSION['error'] ?? '';

unset(
    $_SESSION['customers_view_data'],
    $_SESSION['customer_search'],
    $_SESSION['selected_customer'],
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

    <title>MediShop Admin - Customers</title>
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
            <h2>Customers</h2>
        </legend>
        <p>All registered customers</p>

        <?php if (!empty($errors)) { ?>
            <div style="color: red;">
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php } ?>
            </ul>
            </div>
        <?php } ?>

        <?php if ($error !== '') { ?>
            <div style="color: red;"><?= htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if ($success !== '') { ?>
            <div style="color: green;"><?= htmlspecialchars($success); ?></div>
        <?php } ?>

        <?php if ($selected_customer !== null) { ?>
            <fieldset>
            <legend><h3>Customer details</h3></legend>
            <p>
                <strong>Name:</strong> <?= htmlspecialchars((string)$selected_customer['name']); ?><br>
                <strong>Email:</strong> <?= htmlspecialchars((string)$selected_customer['email']); ?><br>
                <strong>Phone:</strong> <?= htmlspecialchars((string)$selected_customer['phone']); ?><br>
                <strong>Orders:</strong> <?= htmlspecialchars((string)$selected_customer['orders']); ?><br>
                <strong>Status:</strong> <?= !empty($selected_customer['blocked']) ? 'Blocked' : 'Active'; ?>
            </p>
            <a href="../controllers/admincustomer_controllers.php">
                <input type="button" value="Close">
            </a>
        </fieldset>
            <br>
        <?php } ?>
        
        <form action="../controllers/admincustomer_controllers.php" method="GET" novalidate>
            <input type="text" name="search" placeholder="Search customer" size="20" value="<?= htmlspecialchars((string)$search); ?>">
            <input type="submit" value="search">
            <?php if ($search !== '') { ?>
                <a href="../controllers/admincustomer_controllers.php">
                    <input type="button" value="Reset">
                </a>
            <?php } ?>
        </form>
        <br>
        
        <table border="1" width="100%">
            <tr>
                <th>NAME</th>
                <th>EMAIL</th>
                <th>PHONE</th>
                <th>ORDERS</th>
                <th>ACTION</th>
            </tr>
            <?php if (!empty($customers)) { ?>
                <?php foreach ($customers as $customer) { ?>
                <tr align="center">
                <td>
                    <?= htmlspecialchars((string)$customer['name']); ?>
                    <?php if (!empty($customer['blocked'])) { ?>
                        <span style="color:red; font-size:12px;">(Blocked)</span>
                    <?php } ?>
                </td>
                <td><?= htmlspecialchars((string)$customer['email']); ?></td>
                <td><?= htmlspecialchars((string)$customer['phone']); ?></td>
                <td><?= htmlspecialchars((string)$customer['orders']); ?></td>
                <td>
                <a href="../controllers/admincustomer_controllers.php?view=<?= urlencode((string)$customer['id']); ?>">
                    <input type="button" value="View">
                </a>
                <a href="../controllers/admincustomer_controllers.php?block=<?= urlencode((string)$customer['id']); ?>"
                    onclick="return confirm('Are you sure?')">
                    <input type="button" class="danger" value="<?= !empty($customer['blocked']) ? 'Unblock' : 'Block'; ?>">
                </a>
                </td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="5">No customers found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
