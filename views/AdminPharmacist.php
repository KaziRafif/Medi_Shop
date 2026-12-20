<?php
session_start();


if (!isset($_SESSION['pharmacists_view_data'])) {
    header("Location: ../controllers/adminpharmacist_controllers.php");
    exit();
}

$pharmacists = $_SESSION['pharmacists_view_data'];
$success     = $_SESSION['success'] ?? '';
$error       = $_SESSION['error'] ?? '';

unset(
    $_SESSION['pharmacists_view_data'],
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

    <title>MediShop Admin - Pharmacists</title>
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
            <h2>Pharmacists</h2>
        </legend>
        <p>Approve and manage pharmacists</p>

        <?php if ($error !== '') { ?>
            <div style="color: red;"><?= htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if ($success !== '') { ?>
            <div style="color: green;"><?= htmlspecialchars($success); ?></div>
        <?php } ?>
        
        
        <table border="1" width="100%">
            <tr>
                <th>NAME</th>
                <th>LICENSE NO.</th>
                <th>EMAIL</th>
                <th>STATUS</th>
                <th>ACTION</th>
            </tr>
            <?php if (!empty($pharmacists)) { ?>
                <?php foreach ($pharmacists as $pharmacist) { ?>
                    <?php
                    $status = (string)($pharmacist['status'] ?? 'Pending');
                    $status_class = 'pending';
                    if ($status === 'Active') {
                        $status_class = 'ok';
                    } elseif ($status === 'Rejected' || $status === 'Suspended') {
                        $status_class = 'danger';
                    }
                    ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)$pharmacist['name']); ?></td>
                        <td><?= htmlspecialchars((string)$pharmacist['license']); ?></td>
                        <td><?= htmlspecialchars((string)$pharmacist['email']); ?></td>
                        <td><span class="status <?= htmlspecialchars($status_class); ?>"><?= htmlspecialchars($status); ?></span></td>
                        <td>
                        <?php if ($status === 'Pending') { ?>
                            <a href="../controllers/adminpharmacist_controllers.php?action=approve&id=<?= urlencode((string)$pharmacist['id']); ?>" onclick="return confirm('Approve this pharmacist?')">
                                <input type="button" class="green" value="Approve">
                            </a>
                            <a href="../controllers/adminpharmacist_controllers.php?action=reject&id=<?= urlencode((string)$pharmacist['id']); ?>" onclick="return confirm('Reject this pharmacist?')">
                                <input type="button" class="danger" value="Reject">
                            </a>
                        <?php } elseif ($status === 'Active') { ?>
                            <a href="../controllers/adminpharmacist_controllers.php?action=suspend&id=<?= urlencode((string)$pharmacist['id']); ?>" onclick="return confirm('Suspend this pharmacist?')">
                                <input type="button" class="danger" value="Suspend">
                            </a>
                        <?php } else { ?>
                            <a href="../controllers/adminpharmacist_controllers.php?action=approve&id=<?= urlencode((string)$pharmacist['id']); ?>" onclick="return confirm('Approve this pharmacist?')">
                                <input type="button" class="green" value="Approve">
                            </a>
                        <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr align="center">
                    <td colspan="5">No pharmacists found.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
