<?php
session_start();

// Check if billing details exist
if (!isset($_SESSION['billing'])) {
    header("Location: cart.php");
    exit;
}

// Retrieve billing details from session
$billingDetails = $_SESSION['billing'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Order Confirmation</h2>
<p>Thank you for your purchase, <strong><?= htmlspecialchars($billingDetails['fullname']) ?></strong>!</p>
<p>Your order has been placed successfully.</p>
<p><strong>Shipping Address:</strong> <?= htmlspecialchars($billingDetails['address']) ?></p>
<p><strong>Payment Method:</strong> <?= htmlspecialchars($billingDetails['payment']) ?></p>

</body>
</html>
