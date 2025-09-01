<?php
session_start();

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle quantity changes
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $nameToUpdate = $_POST['update'];
        $action = $_POST['action']; // 'increase' or 'decrease'

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['name'] == $nameToUpdate) {
                if (!isset($item['quantity'])) {
                    $item['quantity'] = 1; // Default quantity
                }

                if ($action == 'increase') {
                    $item['quantity'] += 1;
                } elseif ($action == 'decrease' && $item['quantity'] > 1) {
                    $item['quantity'] -= 1;
                }
                break;
            }
        }
        unset($item); // Break reference
    }

    // Handle remove item
    if (isset($_POST['remove'])) {
        $nameToRemove = $_POST['remove'];
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['name'] == $nameToRemove) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
                break;
            }
        }
    }

    // Redirect to avoid form resubmission
    header("Location: cart.php");
    exit;
}

// Calculate total price
$totalPrice = 0;
foreach ($_SESSION['cart'] as &$item) {
    if (!isset($item['quantity'])) {
        $item['quantity'] = 1; // Default quantity if not set
    }
    $totalPrice += $item['price'] * $item['quantity'];
}
unset($item); // Break reference
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Cart | UniqueAbilities Creation</title>
    <style>
        .cart-container {
            width: 80%;
            margin: auto;
            text-align: center;
        }
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            width: 80px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .cart-total {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
        .btn-remove {
            background-color: red;
            color: white;
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn-remove:hover {
            background-color: darkred;
        }
        .btn-quantity {
            background-color: #ed8613;
            color: white;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
            border-radius: 5px;
        }
        .btn-quantity:hover {
            background-color: #d47911;
        }
        .checkout-btn {
            background-color: green;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 18px;
            margin-top: 20px;
            border-radius: 5px;
        }
        .checkout-btn:hover {
            background-color: darkgreen;
        }
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .cart-container {
            flex: 1; /* Takes up available space, pushing the footer down */
            width: 80%;
            margin: auto;
            text-align: center;
        }

        .footer__bar {
            
            color: white;
            text-align: center;
            padding: 10px 0;
            width: 100%;
            margin-top: auto; /* Pushes footer to the bottom */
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
    
    <section class="cart-container">
    <h2>Your Shopping Cart</h2>
    
    <?php if (!empty($_SESSION['cart'])): ?>
        <?php foreach ($_SESSION['cart'] as $item): ?>
            <div class="cart-item">
                <img src="<?= $item['img'] ?>" alt="Product Image">
                <p><?= $item['name'] ?></p>
                <p>₹<?= $item['price'] ?></p>
                <div>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="update" value="<?= $item['name'] ?>">
                        <input type="hidden" name="action" value="decrease">
                        <button type="submit" class="btn-quantity">-</button>
                    </form>
                    <span><?= $item['quantity'] ?></span>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="update" value="<?= $item['name'] ?>">
                        <input type="hidden" name="action" value="increase">
                        <button type="submit" class="btn-quantity">+</button>
                    </form>
                </div>
                <form method="POST">
                    <input type="hidden" name="remove" value="<?= $item['name'] ?>">
                    <button type="submit" class="btn-remove">Remove</button>
                </form>
            </div>
        <?php endforeach; ?>

        <p class="cart-total">Total: ₹<?= $totalPrice ?></p>
        <form action="billingform.php" method="POST">
            <button type="submit" class="checkout-btn">Proceed to Checkout</button>
        </form>

    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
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
            <li><a href="#categories">Categories</a></li>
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
      <div class="footer__bar">
        Copyright © 2025 UniqueAbilities Creation. All rights reserved.
      </div>
    </footer>

</body>
</html>
