<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['profile']) || !is_array($_SESSION['profile'])) {
    $_SESSION['profile'] = [
        'full_name' => '',
        'email'     => $_SESSION['email'] ?? 'sifa@example.com',
        'phone'     => '',
        'address'   => 'Dhaka, Bangladesh',
        'picture'   => '',
    ];
}

$profile = $_SESSION['profile'];
$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';
$old     = $_SESSION['old_profile'] ?? null;

unset($_SESSION['errors'], $_SESSION['success'], $_SESSION['old_profile']);

$full_name = is_array($old) ? (string)($old['full_name'] ?? '') : (string)($profile['full_name'] ?? '');
$email     = is_array($old) ? (string)($old['email'] ?? '')     : (string)($profile['email'] ?? '');
$phone     = is_array($old) ? (string)($old['phone'] ?? '')     : (string)($profile['phone'] ?? '');
$address   = is_array($old) ? (string)($old['address'] ?? '')   : (string)($profile['address'] ?? '');
$picture   = (string)($profile['picture'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - My Profile</title>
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

    <h2>My profile</h2>
    <p>Update your personal information</p>

    <?php if (!empty($errors)) { ?>
        <div style="color: red; border: 1px solid red; padding: 8px; margin-bottom: 10px;">
            <ul style="margin: 0;">
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php if ($success !== '') { ?>
        <p style="color: green;"><b><?= htmlspecialchars($success); ?></b></p>
    <?php } ?>

    <fieldset>
        <legend><h3>Personal information</h3></legend>
        <form action="../controllers/customerpanel_controllers.php" method="POST" enctype="multipart/form-data" novalidate>
        <table width="100%">
        <tr>
        <td>
            <label>Full name</label><br>
            <input type="text" name="full_name" value="<?= htmlspecialchars($full_name); ?>" style="width: 100%;">
        </td>
        <td>
            <label>Email address</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($email); ?>" style="width: 100%;">
        </td>
        </tr>
        <tr>
        <td>
            <label>Phone number</label><br>
            <input type="text" name="phone" value="<?= htmlspecialchars($phone); ?>" style="width: 100%;">
        </td>
        <td>
            <label>Address</label><br>
            <input type="text" name="address" value="<?= htmlspecialchars($address); ?>" style="width: 100%;">
        </td>
        </tr>
        <tr>
            <td colspan="2">
                <label>Profile picture (optional, JPG/PNG)</label><br>
                <input type="file" name="profile_picture" accept=".jpg,.jpeg,.png">
                <?php if ($picture !== '') { ?>
                    <br><br>
                    <img src="../uploads/profiles/<?= htmlspecialchars($picture); ?>" alt="Profile Picture" width="100">
                <?php } ?>
            </td>
        </tr>
        </table>
            <br>
            <a href="../controllers/customerpanel_controllers.php?cancel=1">
                <input type="button" value="Cancel" class="danger">
            </a>
            <input type="submit" value="Save changes">
        </form>
    </fieldset>
    <script src="../assets/script.js"></script>
</body>
</html>
