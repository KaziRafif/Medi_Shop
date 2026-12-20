<?php
session_start();


$errors  = $_SESSION['errors'] ?? [];
$old     = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../assets/style.css">

    
    <title>Create Account</title>
</head>
<body class="account">

    <h1>Create Account</h1>
    <p>Sign up as a Admin, Pharmacist, Customer</p>

    <?php if ($success !== ''): ?>
        <p style="color:green;"><?= htmlspecialchars($success); ?></p>
    <?php endif; ?>
    
    
        <form action="../controllers/register_controllers.php" method="post">
        <fieldset>
            <legend>
                <h3>Registration Details</h3>
            </legend>
            <br>
            
            <label for="reg">I am registering as</label>
            <br>
            <select name="reg" id="reg">
                <option value="Admin" <?= ($old['reg'] ?? '') === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                <option value="Pharmacist" <?= ($old['reg'] ?? '') === 'Pharmacist' ? 'selected' : ''; ?>>Pharmacist</option>
                <option value="Customer" <?= ($old['reg'] ?? '') === 'Customer' ? 'selected' : ''; ?>>Customer</option>
            </select>
            <br>
            <br>

            <label for="fullname">Full Name</label>
            <br>
            <input type="text" name="fullname" id="fullname" placeholder="kazirafi"
                   value="<?= htmlspecialchars($old['fullname'] ?? ''); ?>">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['fullname'] ?? ''); ?></span>
            <br>

            <label for="email">Email Address</label>
            <br>
            <input type="text" name="email" id="email" placeholder="kazirafi@gmail.com"
                   value="<?= htmlspecialchars($old['email'] ?? ''); ?>">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['email'] ?? ''); ?></span>
            <br>

            <label for="phone">Phone Number</label>
            <br>
            <input type="text" name="phone" id="phone" placeholder="01XXXXXXXXX"
                   value="<?= htmlspecialchars($old['phone'] ?? ''); ?>">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['phone'] ?? ''); ?></span>
            <br>

            <label for="address">Address</label>
            <br>
            <input type="text" name="address" id="address" placeholder="Your city / area"
                   value="<?= htmlspecialchars($old['address'] ?? ''); ?>">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['address'] ?? ''); ?></span>
            <br>

            <label for="password">Password</label>
            <br>
            <input type="password" name="password" id="password" placeholder="password">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['password'] ?? ''); ?></span>
            <br>

            <label for="confirm">Confirm</label>
            <br>
            <input type="password" name="confirm" id="confirm" placeholder="confirm password">
            <br>
            <span style="color:red;"><?= htmlspecialchars($errors['confirm'] ?? ''); ?></span>
            <br>

            <input type="submit" value="Create Account">
            <br>
            <br>
            
            <span>Already have an account?</span>
             <a href="Login.php">Sign in</a>
            <br>

        </fieldset>
    </form>
    <script src="../assets/script.js"></script>
</body>
</html>
