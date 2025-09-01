<?php
session_start();

// Database Connection
$host = "localhost";
$user = "root";  // Change if needed
$pass = "";      // Add password if required
$dbname = "UniqueAbilities"; // Replace with actual DB name

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart functionality
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $img = $_POST['img'];

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] == $name) {
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = ["name" => $name, "price" => $price, "img" => $img];
    }
    header("Location: catalog.php?added=true");
    exit();
}

// Fetch categories for filter
$categoryQuery = "SELECT DISTINCT category FROM catalog";
$categoryResult = $conn->query($categoryQuery);

// Handle search and category filtering
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "SELECT * FROM catalog WHERE 1";

if (!empty($search)) {
    $sql .= " AND name LIKE '%$search%'";
}

if (!empty($category)) {
    $sql .= " AND category = '$category'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Catalog | UniqueAbilities Creation</title>
    <style>
        .shop__card img {
            width: 250px;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }
        .shop__grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* Ensures four items per row */
    gap: 20px;
    justify-content: center;
    align-items: center;
}

.shop__card {
    text-align: center;
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

        .filters {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
        }

        .filters select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
        }

        .search-bar {
            display: flex;
            align-items: center;
        }

        .search-bar input {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            width: 250px;
        }

        .search-bar button {
            background-color: #ed8613;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-left: 10px;
            border-radius: 5px;
        }

        .search-bar button:hover {
            background-color: #d47911;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px;
            border-radius: 5px;
            display: none;
            font-size: 16px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <?php if (isset($_GET['added'])): ?>
        <div class="toast" id="toast">Item added to cart!</div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let toast = document.getElementById("toast");
                toast.style.display = "block";
                setTimeout(() => { toast.style.display = "none"; }, 3000);
            });
        </script>
    <?php endif; ?>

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
        <div class="nav__btns">
            <button class="btn"><a href="cart.php"><i class="ri-shopping-cart-line"></i></a></button>
            <button class="btn"><a href="login.php"><i class="ri-user-fill">Login</i></a></button>
        </div>
    </nav>
    
    <section class="section__container shop__container">
        <h2 class="section__header">Explore Our Collection</h2>
        <br>

        <div class="filters">
            <!-- Category Filter -->
            <form action="catalog.php" method="GET">
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php while ($row = $categoryResult->fetch_assoc()): ?>
                        <option value="<?= $row['category'] ?>" <?= ($category == $row['category']) ? 'selected' : '' ?>>
                            <?= $row['category'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>

            <!-- Search Bar -->
            <form action="catalog.php" method="GET" class="search-bar">
                <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit"><i class="ri-search-line"></i></button>
            </form>
        </div>

        <div class="shop__grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class='shop__card'>
                        <img src='<?= $row['img'] ?>' alt='art' />
                        <div class='shop__card__content'>
                            <h4><?= $row['name'] ?></h4>
                            <h3>₹<?= $row['price'] ?></h3>
                            <form action='catalog.php' method='POST'>
                                <input type='hidden' name='name' value='<?= $row['name'] ?>'>
                                <input type='hidden' name='price' value='<?= $row['price'] ?>'>
                                <input type='hidden' name='img' value='<?= $row['img'] ?>'>
                                <button type='submit' class='btn'>Add to Cart</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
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

</body>
</html>