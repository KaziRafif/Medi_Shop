<?php
session_start();


if (!isset($_SESSION['categories_view_data'])) {
    header("Location: ../controllers/admincategory_controllers.php");
    exit();
}

$categories = $_SESSION['categories_view_data'];
$errors     = $_SESSION['errors'] ?? [];
$success    = $_SESSION['success'] ?? '';
$error      = $_SESSION['error'] ?? $_SESSION['cat_error'] ?? '';
$old        = !empty($_SESSION['old_category']) ? $_SESSION['old_category'] : ($_SESSION['edit_category'] ?? []);

unset(
    $_SESSION['categories_view_data'],
    $_SESSION['errors'],
    $_SESSION['success'],
    $_SESSION['error'],
    $_SESSION['cat_error'],
    $_SESSION['old_category'],
    $_SESSION['edit_category']
);

$edit_id       = (string)($old['edit_id'] ?? '');
$is_editing    = ($edit_id !== '' && ctype_digit($edit_id));
$category_name = (string)($old['category_name'] ?? '');
$selected_type = (string)($old['type'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Manage Categories</title>
</head>
<body>

    <h1>MediShop Admin</h1>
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

    <hr>

    <h2>Manage Categories</h2>
    <p>Organize medicines by category</p>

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
        <p style='color: red;'><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>

    <?php if ($success !== '') { ?>
        <p style='color: green;'><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <fieldset>
        <legend>
            <h3><?= $is_editing ? 'Edit Category' : 'Add New Category'; ?></h3>
        </legend>
        <form action="../controllers/admincategory_controllers.php" method="post" novalidate>
            <input type="hidden" name="edit_id" value="<?= htmlspecialchars($edit_id); ?>">
            <label>Category Name</label><br>
            <input type="text" name="category_name" placeholder="Painkiller" value="<?= htmlspecialchars($category_name); ?>">
            <br><br>

            <label>Type</label><br>
            <select name="type">
                <option value="" <?= $selected_type === '' ? 'selected' : ''; ?>>Select Type</option>
                <option value="Liquid" <?= $selected_type === 'Liquid' ? 'selected' : ''; ?>>Liquid</option>
                <option value="Solid" <?= $selected_type === 'Solid' ? 'selected' : ''; ?>>Solid</option>
            </select>
            <br><br>

            <button type="submit"><?= $is_editing ? 'Update category' : 'Save category'; ?></button>
            <?php if ($is_editing) { ?>
                <a href="../controllers/admincategory_controllers.php">
                    <button type="button">Cancel</button>
                </a>
            <?php } ?>
        </form>
    </fieldset>

    <fieldset>
        <legend>
            <h3>All Categories (<?= count($categories); ?> total)</h3>
        </legend>

        <table border="1">
            <tr>
                <th>Sr.</th>
                <th>CATEGORY NAME</th>
                <th>TYPE</th>
                <th>CREATED</th>
                <th>ACTIONS</th>
            </tr>
            <?php if (!empty($categories)) { ?>
            <?php foreach ($categories as $index => $cat) { ?>
                <tr>
                <td><?= $index + 1; ?></td>
                <td>
                    <b><?= htmlspecialchars((string)$cat['name']); ?></b>
                </td>
                <td><?= htmlspecialchars((string)$cat['type']); ?></td>
                <td><?= htmlspecialchars((string)$cat['created']); ?></td>
                <td>
                    <a href="../controllers/admincategory_controllers.php?edit=<?= urlencode((string)$cat['id']); ?>">
                        <button type="button">Edit</button>
                    </a>
                    <a href="../controllers/admincategory_controllers.php?delete=<?= urlencode((string)$cat['id']); ?>"
                    onclick="return confirm('Are you sure?')">
                        <button type="button" class="danger">Delete</button>
                    </a>
                </td>
            </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5">No categories found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>

    <script src="../assets/script.js"></script>
</body>
</html>
