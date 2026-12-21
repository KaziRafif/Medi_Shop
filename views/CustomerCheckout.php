<?php
session_start();


if (!isset($_SESSION['checkout_view_data'])) {
    header("Location: ../controllers/customercheckout_controllers.php");
    exit();
}

$view_data = $_SESSION['checkout_view_data'];
$items     = $view_data['items'] ?? [];
$subtotal  = (float)($view_data['subtotal'] ?? 0.0);
$delivery  = (float)($view_data['delivery_fee'] ?? 0.0);
$total     = (float)($view_data['total'] ?? 0.0);
$rx_needed = !empty($view_data['requires_prescription']);

$errors  = $_SESSION['errors'] ?? [];
$error   = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
$old     = $_SESSION['old_checkout'] ?? [];

unset(
    $_SESSION['checkout_view_data'],
    $_SESSION['errors'],
    $_SESSION['error'],
    $_SESSION['success'],
    $_SESSION['old_checkout']
);

$full_name     = (string)($old['full_name'] ?? '');
$phone         = (string)($old['phone'] ?? '');
$address       = (string)($old['address'] ?? '');
$city          = (string)($old['city'] ?? '');
$postal_code   = (string)($old['postal_code'] ?? '');
$delivery_time = (string)($old['delivery_time'] ?? 'standard');
$note          = (string)($old['note'] ?? '');
$payment       = (string)($old['payment'] ?? 'cod');
$trx_id        = (string)($old['trx_id'] ?? '');
$card_number   = (string)($old['card_number'] ?? '');
$terms_checked = !empty($old['terms']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MediShop - Checkout</title>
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

    <h2>Checkout</h2>
    <p>Confirm your delivery and payment details</p>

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

    <form action="../controllers/customercheckout_controllers.php" method="POST" novalidate>
    <table width="100%">
        <tr>
        <td width="60%" valign="top">
        <fieldset>
            <legend><h3>Delivery information</h3></legend>
            <table width="100%">
            <tr>
            <td>
                <label>Full name </label><br>
                <input type="text" name="full_name" value="<?= htmlspecialchars($full_name); ?>" style="width: 100%;">
            </td>
            <td>
                <label>Phone number </label><br>
                <input type="text" name="phone" value="<?= htmlspecialchars($phone); ?>" style="width: 100%;">
            </td>
            </tr>
            <tr>
            <td colspan="2">
                <label>Delivery address </label><br>
                <textarea name="address" rows="3" style="width: 100%;"><?= htmlspecialchars($address); ?></textarea>
            </td>
            </tr>
            <tr>
            <td>
            <label>City </label><br>
            <select name="city" style="width: 100%;">
                <option value="" <?= $city === '' ? 'selected' : ''; ?>>Select city</option>
                <option value="Dhaka" <?= $city === 'Dhaka' ? 'selected' : ''; ?>>Dhaka</option>
                <option value="Chattogram" <?= $city === 'Chattogram' ? 'selected' : ''; ?>>Chattogram</option>
                <option value="Sylhet" <?= $city === 'Sylhet' ? 'selected' : ''; ?>>Sylhet</option>
            </select>
            </td>
                <td>
                    <label>Postal code</label><br>
                    <input type="text" name="postal_code" value="<?= htmlspecialchars($postal_code); ?>" style="width: 100%;">
                </td>
            </tr>
            <tr>
            <td colspan="2">
                <label>Delivery time</label><br>
                <input type="radio" name="delivery_time" id="d1" value="standard" <?= $delivery_time === 'standard' ? 'checked' : ''; ?>>
                <label for="d1">Standard (within 2 days)</label><br>
                <input type="radio" name="delivery_time" id="d2" value="express" <?= $delivery_time === 'express' ? 'checked' : ''; ?>>
                <label for="d2">Express (within 3 hours, +$5)</label>
            </td>
            </tr>
            <tr>
                <td colspan="2">
                    <label>Order note (optional)</label><br>
                    <textarea name="note" rows="3" style="width: 100%;"><?= htmlspecialchars($note); ?></textarea>
                </td>
            </tr>
            </table>
        </fieldset>

                <fieldset>
                    <legend><h3>Payment method</h3></legend>
                    <input type="radio" name="payment" id="p1" value="cod" <?= $payment === 'cod' ? 'checked' : ''; ?>>
                    <label for="p1">Cash on delivery</label><br>
                    <input type="radio" name="payment" id="p2" value="bkash" <?= $payment === 'bkash' ? 'checked' : ''; ?>>
                    <label for="p2">bKash</label><br>
                    <input type="radio" name="payment" id="p3" value="card" <?= $payment === 'card' ? 'checked' : ''; ?>>
                    <label for="p3">Card</label>
                    <br><br>
                    <label>Transaction ID (for bKash)</label><br>
                    <input type="text" name="trx_id" value="<?= htmlspecialchars($trx_id); ?>" style="width: 100%;">
                    <br><br>
                    <label>Card number (for card)</label><br>
                    <input type="text" name="card_number" value="<?= htmlspecialchars($card_number); ?>" maxlength="19" placeholder="XXXX XXXX XXXX XXXX" style="width: 100%;">
                </fieldset>
            </td>

            <td width="40%" valign="top">
                <fieldset>
                <legend><h3>Order summary</h3></legend>
                <table border="1" width="100%" cellspacing="0">
                <tr>
                    <th>Item</th><th>Qty</th><th>Price</th>
                </tr>
                <?php if (!empty($items)) { ?>
                    <?php foreach ($items as $item) { ?>
                        <tr align="center">
                            <td><?= htmlspecialchars((string)$item['name']); ?></td>
                            <td><?= (int)$item['qty']; ?></td>
                            <td>$<?= number_format((float)$item['line_total'], 2); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="3" align="center">Your cart is empty.</td>
                    </tr>
                <?php } ?>
                <tr>
                    <td colspan="2" align="right">Subtotal</td>
                    <td align="center">$<?= number_format($subtotal, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2" align="right">Delivery</td>
                    <td align="center">$<?= number_format($delivery, 2); ?></td>
                </tr>
                <tr>
                    <td colspan="2" align="right"><strong>Total</strong></td>
                    <td align="center"><strong>$<?= number_format($total, 2); ?></strong></td>
                </tr>
                </table>

                <?php if ($rx_needed) { ?>
                    <p><strong class="bad">[Prescription required for Amoxicillin 250mg]</strong><br>
                    <a href="CustomerUploadPrescription.php">Upload prescription</a></p>
                <?php } ?>

                <input type="checkbox" name="terms" id="terms" value="1" <?= $terms_checked ? 'checked' : ''; ?>>
                <label for="terms">I agree to the terms and conditions.</label>
                <br><br>
                <a href="../controllers/customercheckout_controllers.php?cancel=1">
                    <input type="button" value="Cancel" class="danger">
                </a>
                <input type="submit" value="Place order">
                </fieldset>
            </td>
        </tr>
    </table>
    </form>
    <script src="../assets/script.js"></script>
</body>
</html>
