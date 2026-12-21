<?php
session_start();

if (!isset($_SESSION['prescription_view_data'])) {
    header("Location: ../controllers/customeruploadprescription_controllers.php");
    exit();
}

$prescriptions = $_SESSION['prescription_view_data'];
$errors        = $_SESSION['errors'] ?? [];
$success       = $_SESSION['success'] ?? '';
$error         = $_SESSION['error'] ?? '';
$old           = $_SESSION['old_prescription'] ?? [];

unset(
    $_SESSION['prescription_view_data'],
    $_SESSION['errors'],
    $_SESSION['success'],
    $_SESSION['error'],
    $_SESSION['old_prescription']
);

$order_id    = (string)($old['order_id'] ?? '');
$medicine    = (string)($old['medicine'] ?? '');
$doctor_name = (string)($old['doctor_name'] ?? '');
$doctor_reg  = (string)($old['doctor_reg'] ?? '');
$issue_date  = (string)($old['issue_date'] ?? '');
$valid_until = (string)($old['valid_until'] ?? '');
$note        = (string)($old['note'] ?? '');
$confirm     = !empty($old['confirm']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Upload Prescription</title>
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

    <h2>Upload prescription</h2>
    <p>Some medicines need a valid prescription. Upload it here and we will verify it.</p>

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
        <p style="color: red;"><b><?= htmlspecialchars($error); ?></b></p>
    <?php } ?>

    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <fieldset>
        <legend><h3>Prescription details</h3></legend>
        <form action="../controllers/customeruploadprescription_controllers.php" method="POST" enctype="multipart/form-data" novalidate>
            <table width="100%">
                <tr>
                    <td width="50%">
                        <label>Order</label><br>
                        <select name="order_id" style="width: 100%;">
                            <option value="">Select an order</option>
                            <option value="#1042" <?= $order_id === '#1042' ? 'selected' : ''; ?>>#1042</option>
                            <option value="#1038" <?= $order_id === '#1038' ? 'selected' : ''; ?>>#1038</option>
                            <option value="#1050" <?= $order_id === '#1050' ? 'selected' : ''; ?>>#1050</option>
                        </select>
                    </td>
                    <td width="50%">
                        <label>Medicine </label><br>
                        <select name="medicine" style="width: 100%;">
                            <option value="">Select a medicine</option>
                            <option value="Amoxicillin 250mg" <?= $medicine === 'Amoxicillin 250mg' ? 'selected' : ''; ?>>Amoxicillin 250mg</option>
                            <option value="Napa" <?= $medicine === 'Napa' ? 'selected' : ''; ?>>Napa</option>
                            <option value="Herbal syrup" <?= $medicine === 'Herbal syrup' ? 'selected' : ''; ?>>Herbal syrup</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Doctor's name </label><br>
                        <input type="text" name="doctor_name" value="<?= htmlspecialchars($doctor_name); ?>" style="width: 100%;">
                    </td>
                    <td>
                        <label>Doctor's registration no. (optional)</label><br>
                        <input type="text" name="doctor_reg" value="<?= htmlspecialchars($doctor_reg); ?>" style="width: 100%;">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Issue date </label><br>
                        <input type="date" name="issue_date" value="<?= htmlspecialchars($issue_date); ?>" style="width: 100%;">
                    </td>
                    <td>
                        <label>Valid until (optional)</label><br>
                        <input type="date" name="valid_until" value="<?= htmlspecialchars($valid_until); ?>" style="width: 100%;">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <label>Prescription file (JPG, PNG or PDF)</label><br>
                        <input type="file" name="prescription_file" accept=".jpg,.jpeg,.png,.pdf">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <label>Note for pharmacist (optional)</label><br>
                        <textarea name="note" rows="4" style="width: 100%;"><?= htmlspecialchars($note); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="confirm" id="confirm" value="1" <?= $confirm ? 'checked' : ''; ?>>
                        <label for="confirm">I confirm this prescription is genuine and belongs to me.</label>
                    </td>
                </tr>
            </table>
            <br>
            <input type="reset" value="Clear" class="danger">
            <input type="submit" value="Upload prescription">
        </form>
    </fieldset>

    <fieldset>
        <legend><h3>My uploaded prescriptions</h3></legend>
        <table border="1" width="100%" cellspacing="0">
            <tr>
                <th>Order</th><th>Medicine</th><th>Doctor</th><th>Uploaded</th><th>Status</th>
            </tr>
            <?php if (!empty($prescriptions)) { ?>
                <?php foreach ($prescriptions as $rx) { ?>
                    <?php $badge = (($rx['status'] ?? '') === 'Verified') ? 'ok' : 'pending'; ?>
                    <tr align="center">
                        <td><?= htmlspecialchars((string)($rx['order_id'] ?? '')); ?></td>
                        <td><?= htmlspecialchars((string)($rx['medicine'] ?? '')); ?></td>
                        <td><?= htmlspecialchars((string)($rx['doctor'] ?? '')); ?></td>
                        <td><?= htmlspecialchars((string)($rx['uploaded'] ?? '')); ?></td>
                        <td><span class="badge <?= $badge; ?>"><?= htmlspecialchars((string)($rx['status'] ?? 'Pending')); ?></span></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="5" align="center">No prescriptions uploaded yet.</td>
                </tr>
            <?php } ?>
        </table>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
