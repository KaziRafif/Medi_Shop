<?php
session_start();
require_once __DIR__ . '/../models/medicine_model.php';

$medicines = getAll();

$edit_data = [];
if (isset($_SESSION['edit_medicine']) && is_array($_SESSION['edit_medicine'])) {
    $edit_data = $_SESSION['edit_medicine'];
} elseif (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {
    $item = getById((int)$_GET['edit']);
    if ($item !== null) {
        $price_num  = preg_replace('/[^0-9.]/', '', (string)($item['price'] ?? ''));
        $expiry_val = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($item['expiry'] ?? '')) ? (string)$item['expiry'] : '';

        $edit_data = [
            'edit_id'             => (string)$item['id'],
            'medicine_name'       => (string)($item['name'] ?? ''),
            'category'            => (string)($item['category'] ?? 'Antiseptic'),
            'vendor_name'         => (string)($item['vendor'] ?? ''),
            'price'               => $price_num,
            'stock_quantity'      => (string)($item['stock'] ?? 0),
            'expiry_date'         => $expiry_val,
            'low_stock_threshold' => (string)($item['low_stock'] ?? 10),
            'description'         => (string)($item['description'] ?? ''),
        ];
    }
}

$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';
$old     = !empty($_SESSION['old_medicine']) ? $_SESSION['old_medicine'] : $edit_data;

unset($_SESSION['errors'], $_SESSION['success'], $_SESSION['error'], $_SESSION['old_medicine'], $_SESSION['edit_medicine']);

$selected_cat = $old['category'] ?? 'Antiseptic';
$form_edit_id = $old['edit_id'] ?? '';
$is_editing   = ($form_edit_id !== '' && ctype_digit((string)$form_edit_id));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Admin-Medicines</title>
    <style>
        .id { margin: 0; }
    </style>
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
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <fieldset>
        <legend><h2>Medicines</h2></legend>
        <p class="id">Add, edit, search</p>
    </fieldset>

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

    <fieldset>
        <legend><h3><?= $is_editing ? 'Edit medicine' : 'Add new medicine'; ?></h3></legend>
        <form action="../controllers/adminmedicines_controllers.php" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="edit_id" value="<?= htmlspecialchars((string)$form_edit_id); ?>">
            <table width="100%">
            <tr>
                <td>
                    <label>Medicine name *</label><br>
                    <input type="text" name="medicine_name" size="20" value="<?= htmlspecialchars($old['medicine_name'] ?? ''); ?>">
                </td>
                <td>
                    <label>Category *</label><br>
                    <select name="category">
                        <option value="Antiseptic" <?= $selected_cat === 'Antiseptic' ? 'selected' : ''; ?>>Antiseptic</option>
                        <option value="Painkiller" <?= $selected_cat === 'Painkiller' ? 'selected' : ''; ?>>Painkiller</option>
                        <option value="Vitamin" <?= $selected_cat === 'Vitamin' ? 'selected' : ''; ?>>Vitamin</option>
                    </select>
                </td>
                <td>
                    <label>Vendor name *</label><br>
                    <input type="text" name="vendor_name" size="20" value="<?= htmlspecialchars($old['vendor_name'] ?? ''); ?>">
                </td>
                <td>
                    <label>Price *</label><br>
                    <input type="text" name="price" size="10" value="<?= htmlspecialchars($old['price'] ?? ''); ?>">
                </td>
                <td>
                    <label>Stock quantity *</label><br>
                    <input type="text" name="stock_quantity" size="10" value="<?= htmlspecialchars($old['stock_quantity'] ?? ''); ?>">
                </td>
                <td>
                    <label>Medicine image</label><br>
                    <input type="file" name="medicine_image" accept=".jpg,.jpeg,.png,.webp">
                </td>
            </tr>
            <tr>
                <td>
                    <br><label>Expiry date *</label><br>
                    <input type="date" name="expiry_date" value="<?= htmlspecialchars($old['expiry_date'] ?? ''); ?>">
                </td>
                <td colspan="5">
                    <br><label>Low stock alert threshold *</label><br>
                    <input type="text" name="low_stock_threshold" size="10" value="<?= htmlspecialchars($old['low_stock_threshold'] ?? ''); ?>">
                </td>
            </tr>
            <tr>
                <td colspan="6">
                    <br><label>Description *</label><br>
                    <textarea name="description" rows="4" cols="100" style="width: 100%"><?= htmlspecialchars($old['description'] ?? ''); ?></textarea>
                </td>
            </tr>
            </table>
            <br>
            <input type="submit" value="<?= $is_editing ? 'Update medicine' : 'Save medicine'; ?>">
            <a href="AdminMedicines.php"><input type="button" value="Cancel"></a>
        </form>
    </fieldset>

    <fieldset>
        <legend><h3>All medicines</h3></legend>
        <form>
            <input type="text" placeholder="Search medicine" size="40">
        </form>
        <br>
        <table border="1" width="100%">
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Vendor</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Expiry</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($medicines)) { ?>
                <?php foreach ($medicines as $med) { ?>
                    <?php $id = (int)($med['id'] ?? 0); ?>
                <tr align="center">
                    <td><?= htmlspecialchars((string)($med['name'] ?? '')); ?></td>
                    <td><?= htmlspecialchars((string)($med['category'] ?? '')); ?></td>
                    <td><?= htmlspecialchars((string)($med['vendor'] ?? '')); ?></td>
                    <td><?= htmlspecialchars((string)($med['price'] ?? '')); ?></td>
                    <td>
                        <?= htmlspecialchars((string)($med['stock'] ?? 0)); ?>
                        <?php if ((int)($med['stock'] ?? 0) <= (int)($med['low_stock'] ?? 10)) { ?>
                            <span style="color:red; font-size:12px;">Low</span>
                        <?php } ?>
                    </td>
                    <td><?= htmlspecialchars((string)($med['expiry'] ?? '')); ?></td>
                    <td>
                        <a href="../controllers/adminmedicines_controllers.php?edit=<?= urlencode((string)$id); ?>"><input type="button" value="Edit"></a>
                        <a href="../controllers/adminmedicines_controllers.php?delete=<?= urlencode((string)$id); ?>" onclick="return confirm('Are you sure?')"><input type="button" value="Delete"></a>
                    </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="7" align="center">No medicines found.</td></tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
