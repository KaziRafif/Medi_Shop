<?php
session_start();

if (!isset($_SESSION['limits_view_data'])) {
    header("Location: ../controllers/pharmacistpurchaselimit_controllers.php");
    exit();
}

$limits  = $_SESSION['limits_view_data'];
$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$old     = !empty($_SESSION['old_limit']) ? $_SESSION['old_limit'] : ($_SESSION['edit_limit'] ?? []);

unset($_SESSION['limits_view_data'], $_SESSION['errors'], $_SESSION['success'], $_SESSION['old_limit'], $_SESSION['edit_limit']);

$edit_id    = (string)($old['edit_id'] ?? '');
$is_editing = ($edit_id !== '' && ctype_digit($edit_id));
$sel_med    = (string)($old['medicine'] ?? 'Napa 500mg');
$sel_cust   = (string)($old['customer'] ?? 'All customers');
$sel_period = (string)($old['period'] ?? 'Per order');
$max_qty    = (string)($old['max_qty'] ?? '');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - Purchase Limits</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist</h1>
    <p>Pharmacist panel</p>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php">Prescriptions</a>
        <a href="../controllers/pharmacistpurchaselimit_controllers.php" class="active">Purchase limits</a>
        <a href="../controllers/pharmacistpayments_controllers.php">Payments</a>
        <a href="../controllers/pharmacistorders_controllers.php">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>
    <br><br>

    <h2>Purchase limits</h2>
    <p>Limit per medicine and customer</p>

    <?php if (!empty($errors)) { ?>
        <div style="color: red;">
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>
    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <br>

    <fieldset>
        <legend><h3><?= $is_editing ? 'Edit limit' : 'Set a limit'; ?></h3></legend>

        <form action="../controllers/pharmacistpurchaselimit_controllers.php" method="POST" novalidate>
            <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_id); ?>">
            <table width="100%">
                <tr>
                    <td>
                        <label for="medicine">Medicine</label><br>
                        <select id="medicine" name="medicine">
                            <option value="Napa 500mg" <?= $sel_med === 'Napa 500mg' ? 'selected' : ''; ?>>Napa 500mg</option>
                            <option value="Amoxicillin 500mg" <?= $sel_med === 'Amoxicillin 500mg' ? 'selected' : ''; ?>>Amoxicillin 500mg</option>
                            <option value="Cough syrup" <?= $sel_med === 'Cough syrup' ? 'selected' : ''; ?>>Cough syrup</option>
                        </select>
                    </td>
                    <td>
                        <label for="customer">Customer</label><br>
                        <select id="customer" name="customer">
                            <option value="All customers" <?= $sel_cust === 'All customers' ? 'selected' : ''; ?>>All customers</option>
                            <option value="Siyam" <?= $sel_cust === 'Siyam' ? 'selected' : ''; ?>>Siyam</option>
                            <option value="Sakib" <?= $sel_cust === 'Sakib' ? 'selected' : ''; ?>>Sakib</option>
                        </select>
                    </td>
                    <td>
                        <label for="max_qty">Maximum quantity</label><br>
                        <input type="number" id="max_qty" name="max_qty" min="1" value="<?= htmlspecialchars($max_qty); ?>">
                    </td>
                    <td>
                        <label for="period">Period</label><br>
                        <select id="period" name="period">
                            <option value="Per order" <?= $sel_period === 'Per order' ? 'selected' : ''; ?>>Per order</option>
                            <option value="Per day" <?= $sel_period === 'Per day' ? 'selected' : ''; ?>>Per day</option>
                            <option value="Per month" <?= $sel_period === 'Per month' ? 'selected' : ''; ?>>Per month</option>
                        </select>
                    </td>
                </tr>
            </table>
            <br>
            <input type="submit" name="save_limit" value="<?= $is_editing ? 'Update limit' : 'Save limit'; ?>">
            <?php if ($is_editing) { ?>
                <a href="../controllers/pharmacistpurchaselimit_controllers.php">
                    <input type="button" value="Cancel">
                </a>
            <?php } ?>
        </form>
    </fieldset>

    <br><br>

    <fieldset>
        <legend><h3>Active limits (<?= count($limits); ?>)</h3></legend>

        <table border="1" width="100%">
            <tr>
                <th>Medicine</th>
                <th>Customer</th>
                <th>Max qty</th>
                <th>Period</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($limits)) { ?>
                <?php foreach ($limits as $item) { ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$item['medicine']); ?></td>
                        <td><?= htmlspecialchars((string)$item['customer']); ?></td>
                        <td><?= htmlspecialchars((string)$item['max_qty']); ?></td>
                        <td><?= htmlspecialchars((string)$item['period']); ?></td>
                        <td>
                            <a href="../controllers/pharmacistpurchaselimit_controllers.php?edit=<?= urlencode((string)$item['id']); ?>">
                                <input type="button" value="Edit">
                            </a>
                            <a href="../controllers/pharmacistpurchaselimit_controllers.php?delete=<?= urlencode((string)$item['id']); ?>"
                               onclick="return confirm('Are you sure?')">
                                <input type="button" class="danger" value="Remove">
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="5">No limits found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <br><br>
    <script src="../assets/script.js"></script>
</body>
</html>
