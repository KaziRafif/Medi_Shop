<?php
session_start();

if (!isset($_SESSION['profile_view_data'])) {
    header("Location: ../controllers/pharmacistprofile_controllers.php");
    exit();
}

$profile = !empty($_SESSION['old_profile']) ? $_SESSION['old_profile'] : $_SESSION['profile_view_data'];
$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? '';

unset($_SESSION['profile_view_data'], $_SESSION['old_profile'], $_SESSION['errors'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop Pharmacist - My Profile</title>
    <link rel="stylesheet" type="text/css" href="../assets/style(saiful).css">
</head>
<body>

    <h1>MediShop Pharmacist</h1>
    <p>Pharmacist panel</p>

    <div class="nav">
        <a href="../controllers/pharmacistdashboard_controllers.php">Dashboard</a>
        <a href="../controllers/pharmacistprescriptions_controllers.php">Prescriptions</a>
        <a href="../controllers/pharmacistpurchaselimit_controllers.php">Purchase limits</a>
        <a href="../controllers/pharmacistpayments_controllers.php">Payments</a>
        <a href="../controllers/pharmacistorders_controllers.php">Orders</a>
        <a href="../controllers/pharmaciststockcheck_controllers.php">Stock check</a>
        <a href="../controllers/pharmacistprofile_controllers.php" class="active">My profile</a>
        <a href="../controllers/logout_controllers.php" class="logout">Logout</a>
    </div>

    <br><br>

    <h2>My profile</h2>
    <p>Update your information</p>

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
        <legend><h3>Personal information</h3></legend>

        <form action="../controllers/pharmacistprofile_controllers.php" method="POST" novalidate>
            <table width="100%" cellpadding="5">
                <tr>
                    <td>
                        <label for="full_name">Full name</label><br>
                        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars((string)($profile['full_name'] ?? '')); ?>">
                    </td>
                    <td>
                        <label for="email">Email address</label><br>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars((string)($profile['email'] ?? '')); ?>">
                    </td>
                    <td>
                        <label for="phone">Phone number</label><br>
                        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars((string)($profile['phone'] ?? '')); ?>">
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="address">Address</label><br>
                        <input type="text" id="address" name="address" value="<?= htmlspecialchars((string)($profile['address'] ?? '')); ?>">
                    </td>
                    <td>
                        <label for="license_number">License number</label><br>
                        <input type="text" id="license_number" name="license_number" value="<?= htmlspecialchars((string)($profile['license_number'] ?? '')); ?>">
                    </td>
                </tr>
            </table>

            <br>

            <a href="../controllers/pharmacistprofile_controllers.php">
                <input type="button" value="Cancel">
            </a>
            <input type="submit" name="save_profile" value="Save changes">
        </form>
    </fieldset>

    <br><br>
     <script src="../assets/script.js"></script>
</body>
</html>
