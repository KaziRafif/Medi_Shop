<?php
session_start();

$error = "";
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/style.css">
    <title>Login</title>
</head>
<body class="account">

    <h1>MediShop Login</h1>
    <p>Sign in as Admin, Pharmacist or Customer</p>

    <?php
    if ($error != "") {
        echo "<p style='color: red;'><b>" . htmlspecialchars($error) . "</b></p>";
    }
    ?>

    <form action="../controllers/login_controllers.php" method="post">
        <fieldset>
            <legend>
                <h3>Login Details</h3>
            </legend>
            <br>

            <label for="log">I am logging in as</label>
            <br>
            <select name="log" id="log">
                <option value="Admin">Admin</option>
                <option value="Pharmacist">Pharmacist</option>
                <option value="Customer">Customer</option>
            </select>
            <br>
            <br>

            <label for="email">Email Address</label>
            <br>
            <input type="text" name="email" id="email" placeholder="kazirafi@gmail.com">
            <br>
            <br>

            <label for="password">Password</label>
            <br>
            <input type="password" name="password" id="password" placeholder="password">
            <br>
            <br>

            <input type="submit" value="Login">
            <br>
            <br>

            <span>Don't have an account?</span>
            <a href="AdminCreateAccount.php">Create account</a>
            <br>
        </fieldset>
    </form>
    <script src="../assets/script.js"></script>
</body>
</html>
