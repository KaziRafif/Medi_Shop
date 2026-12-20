<?php
session_start();


if (!isset($_SESSION['expiry_view_data'])) {
    header("Location: ../controllers/adminexpiryanddamaged_controllers.php");
    exit();
}

$view_data = $_SESSION['expiry_view_data'];
$expiring  = $view_data['expiring'] ?? [];
$options   = $view_data['options'] ?? ['Napa 500mg'];
$reports   = $view_data['reports'] ?? [];

$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
$old     = $_SESSION['old_damaged_report'] ?? [];

unset(
    $_SESSION['expiry_view_data'],
    $_SESSION['errors'],
    $_SESSION['success'],
    $_SESSION['error'],
    $_SESSION['old_damaged_report']
);

$selected_medicine = $old['medicine'] ?? ($options[0] ?? 'Napa 500mg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/style.css">

    <title>Expiry and damaged</title>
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
            <h2>Expiry and damaged</h2>
        </legend>
        <p>Keep stock safe</p>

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
        
        
        <table width="100%">
            <tr>
            <td valign="top" width="50%">
                <fieldset>
                    <legend><h3>Expiring in 60 days</h3></legend>
                <table border="1" width="100%">
                    <tr>
                    <th>MEDICINE</th>
                    <th>EXPIRY</th>
                    <th>QTY</th>
                    <th>ACTION</th>
                    </tr>

                    <?php if (!empty($expiring)) { ?>
                    <?php foreach ($expiring as $med) { ?>
                        <tr align="center">
                        <td><?= htmlspecialchars((string)$med['name']); ?></td>
                        <td><?= htmlspecialchars((string)$med['expiry']); ?></td>
                        <td><?= htmlspecialchars((string)$med['qty']); ?></td>
                        <td>
                            <a href="../controllers/adminexpiryanddamaged_controllers.php?mark_damaged=<?= urlencode((string)$med['id']); ?>" onclick="return confirm('Mark as damaged?')">
                                <input type="button" value="Mark damaged">
                            </a>
                        </td>
                        </tr>
                    <?php } ?>
                    <?php } else { ?>
                        <tr align="center">
                            <td colspan="4">No expiring medicines.</td>
                        </tr>
                    <?php } ?>
                </table>
                </fieldset>
            </td>
                
                <td valign="top" width="50%">
                <fieldset>
                    <legend><h3>Report damaged stock</h3></legend>
                    <form action="../controllers/adminexpiryanddamaged_controllers.php" method="POST" novalidate>
                    <table width="100%">
                    <tr>
                    <td>
                    <label>Medicine</label><br>
                    <select name="medicine">
                    <?php foreach ($options as $opt) { ?>
                        <option value="<?= htmlspecialchars((string)$opt); ?>" <?= $selected_medicine === $opt ? 'selected' : ''; ?>>
                            <?= htmlspecialchars((string)$opt); ?>
                        </option>
                    <?php } ?>
                    </select>
                    </td>
                    <td>
                        <label>Quantity</label><br>
                        <input type="text" name="quantity" size="15" value="<?= htmlspecialchars((string)($old['quantity'] ?? '')); ?>">
                    </td>
                    </tr>
                    <tr>
                    <td colspan="2">
                        <br>
                        <label>Reason</label><br>
                        <textarea name="reason" rows="4" cols="50"><?= htmlspecialchars((string)($old['reason'] ?? '')); ?></textarea>
                    </td>
                    </tr>
                    <tr>
                    <td>
                        <br>
                        <input type="submit" value="Save report">
                    </td>
                        </tr>
                    </table>
                </form>
                </fieldset>
                </td>
            </tr>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
