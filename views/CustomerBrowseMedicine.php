<?php
session_start();

// Faculty style: view e data ashe controller theke
if (!isset($_SESSION['browse_view_data'])) {
    header("Location: ../controllers/customerbrowsemedicine_controllers.php");
    exit();
}

$view_data = $_SESSION['browse_view_data'];
$medicines = $view_data['medicines'] ?? [];
$search    = (string)($view_data['search'] ?? '');
$vendor    = (string)($view_data['vendor'] ?? 'All vendors');
$type      = (string)($view_data['type'] ?? 'All types');

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset(
    $_SESSION['browse_view_data'],
    $_SESSION['success'],
    $_SESSION['error']
);

$rows = array_chunk($medicines, 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Browse Medicines</title>
    <link rel="stylesheet" href="../assets/style(sifa).css">
</head>
<body>

    <h1>MediShop</h1>

    <div>
        <a href="CustomerBrowseMedicine.php" class="active">Browse medicines</a>
        <a href="CustomerCheckout.php">Checkout</a>
        <a href="CustomerMyOrder.php">My orders</a>
        <a href="CustomerUploadPrescription.php" class="active">Upload prescription</a>
        <a href="CustomerReviewsansdFieldset.php">Reviews and feedback</a>
        <a href="CustomerRateourStore.php">Rate our store</a>
        <a href="Customerpanel.php">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <fieldset>
        <legend><h2>Browse medicines</h2></legend>
        <p>Find the medicine you need</p>

        <?php if ($error !== '') { ?>
            <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
        <?php } ?>

        <?php if ($success !== '') { ?>
            <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
        <?php } ?>

        <form method="get" action="../controllers/customerbrowsemedicine_controllers.php">
        <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="Search medicine" size="30">
        <select name="vendor">
            <option value="All vendors" <?= $vendor === 'All vendors' ? 'selected' : ''; ?>>All vendors</option>
            <option value="ACI" <?= $vendor === 'ACI' ? 'selected' : ''; ?>>ACI</option>
            <option value="Square" <?= $vendor === 'Square' ? 'selected' : ''; ?>>Square</option>
            <option value="Beximco" <?= $vendor === 'Beximco' ? 'selected' : ''; ?>>Beximco</option>
        </select>
        <select name="type">
            <option value="All types" <?= $type === 'All types' ? 'selected' : ''; ?>>All types</option>
            <option value="Liquid" <?= $type === 'Liquid' ? 'selected' : ''; ?>>Liquid</option>
            <option value="Solid" <?= $type === 'Solid' ? 'selected' : ''; ?>>Solid</option>
        </select>
        <input type="submit" value="Filter">
        <strong>&nbsp; <?= count($medicines); ?> medicines found</strong>
        </form>
    </fieldset>

    <fieldset>
        <legend><h3>Available Medicines</h3></legend>
        <table width="100%">
        <?php if (!empty($rows)) { ?>
            <?php foreach ($rows as $row) { ?>
                <tr>
                <?php foreach ($row as $med) { ?>
                <td valign="top" width="25%">
                <fieldset>
                    <p align="right"><span class="badge <?= htmlspecialchars((string)$med['badge_class']); ?>"><?= htmlspecialchars((string)$med['type']); ?></span></p>
                    <h3><?= htmlspecialchars((string)$med['name']); ?></h3>
                    <p><?= htmlspecialchars((string)$med['vendor']); ?><br>$ <?= number_format((float)$med['price'], 2); ?></p>
                    <?php if (!empty($med['prescription'])) { ?>
                        <p><strong class="bad">[Prescription Required]</strong></p>
                    <?php } ?>
                    <form method="post" action="../controllers/customerbrowsemedicine_controllers.php">
                        <input type="hidden" name="medicine_id" value="<?= (int)$med['id']; ?>">
                        <input type="submit" value="Add to cart">
                    </form>
                </fieldset>
                </td>
                <?php } ?>
                    <?php for ($i = count($row); $i < 4; $i++) { ?>
                        <td width="25%"></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        <?php } else { ?>
                <tr>
                    <td colspan="4" align="center">No medicines found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
