<?php
session_start();

// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "UniqueAbilities";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch form inputs safely
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    $zip = $_POST['zip'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';

    $card_number = $_POST['card_number'] ?? null;
    $expiry_date = $_POST['expiry_date'] ?? null;
    $cvv = $_POST['cvv'] ?? null;
    $upi_id = $_POST['upi_id'] ?? null;

    // Basic validation to avoid empty input insertion
    if (empty($name) || empty($email) || empty($address) || empty($city) || empty($state) || empty($zip) || empty($payment_method)) {
        //echo "<script>alert('Please fill in all required fields.');</script>";
    } else {
        // Prepare SQL statement
        $sql = "INSERT INTO billing_info (name, email, address, city, state, zip, payment_method, card_number, expiry_date, cvv, upi_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $name, $email, $address, $city, $state, $zip, $payment_method, $card_number, $expiry_date, $cvv, $upi_id);

        // Execute and check for success
        if ($stmt->execute()) {
            echo "<script>
                alert('Order Confirmation\\nThank you for your purchase, $name!\\nYour order has been placed successfully.\\nShipping Address: $address, $city, $state - $zip\\nPayment Method: $payment_method');
                window.location.href='index.php';
                </script>";
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Billing Form | UniqueAbilities Creation</title>
    <style>
        .billing-container {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .billing-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .billing-form label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        .billing-form input, .billing-form select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .billing-form button {
            width: 100%;
            background-color: #ed8613;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            border-radius: 5px;
        }
        .billing-form button:hover {
            background-color: #d47911;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav__header">
            <div class="nav__logo">
                <a href="#" class="logo">UniqueAbilities <span>Creation</span></a>
            </div>
        </div>
        <ul class="nav__links">
            <li><a href="index.php">Home</a></li>
            <li><a href="catalog.php">Shop</a></li>
            <li><a href="#categories">About us</a></li>
            <li><a href="#contact">Contact Us</a></li>
        </ul>
    </nav>

    <section class="section__container">
        <h2 class="section__header">Billing Information</h2>
        <div class="billing-container">
            <form class="billing-form" action="billingform.php" method="POST">
                <label for="name">Full Name</label>
                <input type="text" name="name" required>
                
                <label for="email">Email</label>
                <input type="email" name="email" required>
                
                <label for="address">Address</label>
                <input type="text" name="address" required>
                
                <label for="city">City</label>
                <input type="text" name="city" required>
                
                <label for="state">State</label>
                <input type="text" name="state" required>
                
                <label for="zip">Zip Code</label>
                <input type="text" name="zip" required>

                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" required onchange="showPaymentFields()">
                    <option value="" disabled selected>Select a payment method</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="upi">UPI</option>
                    <option value="cod">Cash on Delivery</option>
                </select>

                <!-- Card Details (Credit/Debit Card) -->
                <div id="card_details" class="hidden">
                    <label for="card_number">Card Number</label>
                    <input type="text" name="card_number" id="card_number" maxlength="16" placeholder="Enter card number">

                    <label for="expiry_date">Expiry Date</label>
                    <input type="month" name="expiry_date" id="expiry_date">

                    <label for="cvv">CVV</label>
                    <input type="text" name="cvv" id="cvv" maxlength="3" placeholder="Enter CVV">
                </div>

                <!-- UPI Details -->
                <div id="upi_details" class="hidden">
                    <label for="upi_id">UPI ID</label>
                    <input type="text" name="upi_id" id="upi_id" placeholder="Enter UPI ID">
                </div>

                <button type="submit">Proceed to Payment</button>
            </form>
        </div>
    </section>

    <footer>
      <div class="section__container footer__container">
        <div class="footer__col">
          <a href="#" class="logo">UniqueAbilities <span>Creation</span></a>
        </div>
        <div class="footer__col">
          <ul class="footer__links">
          <li><a href="index.php">Home</a></li>
        <li><a href="catalog.php">Shop</a></li>
        <li><a href="aboutus.php">About us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <ul class="socials">
            <li>
              <a href="#"><i class="ri-facebook-fill"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-twitter-fill"></i></a>
            </li>
            <li>
              <a href="#"><i class="ri-instagram-fill"></i></a>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer__bar" style="color: white;">
    Copyright © 2025 UniqueAbilities Creation. All rights reserved.
</div>

    </footer>

    <script>
        function showPaymentFields() {
            let paymentMethod = document.getElementById("payment_method").value;
            let cardDetails = document.getElementById("card_details");
            let upiDetails = document.getElementById("upi_details");

            // Hide all fields initially
            cardDetails.classList.add("hidden");
            upiDetails.classList.add("hidden");

            // Show relevant fields based on selection
            if (paymentMethod === "credit_card" || paymentMethod === "debit_card") {
                cardDetails.classList.remove("hidden");
            } else if (paymentMethod === "upi") {
                upiDetails.classList.remove("hidden");
            }
        }
    </script>
</body>
</html>
