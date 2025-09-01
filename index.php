<?php
// Start session (if needed)
session_start();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="styles.css" />
    <title>UniqueAbilities Creation | Art & Craft Store</title>
    <style>
      .shop__container {
    text-align: center;
    padding: 40px 20px;
}

.shop__grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 items in a row */
    gap: 20px;
    justify-content: center;
    align-items: start;
    padding: 20px;
}

.shop__card {
    background: white;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    text-align: center;
    padding: 15px;
    transition: transform 0.3s ease-in-out;
    max-width: 100%;
    height: 460px; /* Fixed height for all cards */
}

.shop__card:hover {
    transform: translateY(-5px);
}

.shop__card img {
    width: 100%;
    height: 300px; /* Fixed height for images */
    object-fit: cover; /* Ensures proper aspect ratio */
    border-radius: 10px;
}

.shop__card__content {
    margin-top: 10px;
}

.shop__card h4 {
    font-size: 1.2em;
    color: #333;
    margin-bottom: 5px;
}

.shop__card h3 {
    font-size: 1.1em;
    color: #ed8613;
}

.shop__card .btn {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background: #ed8613;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background 0.3s;
}

.shop__card .btn:hover {
    background: #ed8613;
}

/* Responsive Design */
@media (max-width: 992px) {
    .shop__grid {
        grid-template-columns: repeat(2, 1fr); /* 2 items per row on tablets */
    }
}

@media (max-width: 600px) {
    .shop__grid {
        grid-template-columns: repeat(1, 1fr); /* 1 item per row on mobile */
    }
}

    </style>
  </head>
  <body>
    <nav>
      <div class="nav__header">
        <div class="nav__logo">
          <a href="#" class="logo">UniqueAbilities <span>Creation</span></a>
        </div>
        <div class="nav__menu__btn" id="menu-btn">
          <i class="ri-menu-3-line"></i>
        </div>
      </div>
      <ul class="nav__links" id="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="catalog.php">Shop</a></li>
        <li><a href="aboutus.php">About us</a></li>
        <li><a href="contactus.php">Contact Us</a></li>
      </ul>
      <div class="nav__btns">
      <button class="btn">
        <a href="cart.php">
          <i class="ri-shopping-cart-line"></i>
        </a>
      </button>
      <button class="btn">
        <a href="login.php">
          <i class="ri-user-fill">Login</i>
        </a>
      </button>
      </div>
    </nav>

    <header id="home">
      <div class="header__image">
        <img src="assets/header1.png" alt="header" />
      </div>
      <div class="header__content">
        <h1>WELCOME TO <span>UNIQUEABILITIES</span> CREATION</h1>
        <p class="section__description">
          Explore a world of handcrafted wonders! Discover unique art and craft pieces, made with passion and creativity.
        </p>
        <div class="header__btn">
          <a href="catalog.php" class="btn">Shop Now</a>
        </div>
      </div>
    </header>

    <section class="section__container shop__container" id="shop">
      <h2 class="section__header">Featured Art & Craft</h2>
      <div class="shop__grid">
        <?php
        // Sample products array
        $products = [
          ["img" => "assets/handmadevase.jpg", "name" => "Handmade Vase", "price" => "15.99"],
          ["img" => "assets/Wooden_Sculpture.png", "name" => "Wooden Sculpture", "price" => "25.49"],
          ["img" => "assets/canvas.jpg", "name" => "Canvas Painting", "price" => "30.00"]
        ];
        foreach ($products as $product) {
          echo "<div class='shop__card'>";
          echo "<img src='" . $product['img'] . "' alt='art' />";
          echo "<div class='shop__card__content'>";
          echo "<h4>" . $product['name'] . "</h4>";
          echo "<h3>$" . $product['price'] . "</h3>";
          echo "<button class='btn'>Add to Cart</button>";
          echo "</div></div>";
        }
        ?>
      </div>
    </section>

    <section class="section__container categories__container" id="categories">
      <h2 class="section__header">Popular Categories</h2>
      <div class="categories__grid">
        <div class="category__card">
          <img src="assets/painting.jpg" alt="category" />
          <h4>Paintings</h4>
        </div>
        <div class="category__card">
          <img src="assets/sclupters.jpg" alt="category" />
          <h4>Sculptures</h4>
        </div>
        <div class="category__card">
          <img src="assets/handmadecraft.jpg" alt="category" />
          <h4>Handmade Crafts</h4>
        </div>
        <div class="category__card">
          <img src="assets/woodenart.jpg" alt="category" />
          <h4>Wooden Art</h4>
        </div>
      </div>
    </section>

    <section class="section__container subscribe__container" id="contact">
      <div class="subscribe__content">
        <h2 class="section__header">Subscribe for Special Offers</h2>
        <p class="section__description">
          Get the latest updates on new arrivals and exclusive discounts.
        </p>
        <form action="subscribe.php" method="POST">
          <input type="email" name="email" placeholder="Enter your email" required />
          <button class="btn" type="submit">Subscribe</button>
        </form>
      </div>
    </section>

    <p>
      <div class="section__container footer__container">
        <div class="footer__col">
          <a href="#" class="logo">UniqueAbilities <span>Creation</span></a>
        </div>
        <div class="footer__col">
          <ul class="footer__links">
            <li><a href="#home">Home</a></li>
            <li><a href="#shop">Shop</a></li>
            <li><a href="#categories">Categories</a></li>
            <li><a href="#contact">Contact Us</a></li>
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

    <script src="main.js"></script>
  </body>
</html>
