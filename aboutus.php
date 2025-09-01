<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | UniqueAbilities Creation</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }
        .about__container {
            width: 80%;
            margin: auto;
            padding: 50px 20px;
            background-color: #fff;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
        }
        .about__container h2 {
            font-size: 2rem;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .about__grid {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }
        .about__card {
            flex: 1;
            min-width: 350px; /* Increased from 300px */
            background-color: #ecf0f1;
            padding: 50px; /* Increased padding */
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .about__card h3 {
            margin-top: 10px;
            color: #2c3e50;
        }
        /* Centering the Image Slider */
        .slider__wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin: 20px 0;
        }
        .swiper {
            width: 75%;
            height: 700px;
        }
        .swiper-slide {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ddd;
        }
        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 10px;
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

    <!-- Centered Image Slider -->
    <div class="slider__wrapper">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="https://www.artindiafoundation.org/images/deepostav-2022/2.webp" alt="Handmade Art"></div>
                <div class="swiper-slide"><img src="https://newzhook.com/wp-content/uploads/2019/12/psnf1.jpg" alt="Crafts Showcase"></div>
                <div class="swiper-slide"><img src="https://www.asiancollegeofteachers.com/admin_act/blog_images/Special_Education_Teachers.jpg" alt="Creative Artwork"></div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <section class="about__container">
        <h2>About UniqueAbilities Creation</h2>
        <p>At UniqueAbilities Creation, we are committed to empowering artisans with unique skills and talents, giving them a platform to showcase and sell their handmade, artistic creations. Our initiative supports independent creators and brings their exceptional craftsmanship to buyers who appreciate authenticity, originality, and the beauty of handmade products.</p>
        <br>
        <p>We believe that every piece of art tells a story, and by purchasing from us, you become part of that journey. Our collection features an array of meticulously crafted items that reflect passion, culture, and creativity.</p>
        <br>
        <div class="about__grid">
            <div class="about__card">
                <i class="ri-lightbulb-line about__icon"></i>
                <h3>Our Mission</h3>
                <p>Our mission is to create a thriving marketplace where artisans, especially those with unique abilities, can share their creativity with the world. We aim to promote economic independence for crafters while offering buyers one-of-a-kind, high-quality handmade products.</p>
            </div>
            <div class="about__card">
                <i class="ri-eye-line about__icon"></i>
                <h3>Our Vision</h3>
                <p>We envision a world where handcrafted artistry is celebrated and accessible. Our goal is to establish UniqueAbilities Creation as the leading online marketplace for handmade goods, fostering a global community that values and supports independent artisans.</p>
            </div>
            <div class="about__card">
                <i class="ri-heart-2-line about__icon"></i>
                <h3>Our Values</h3>
                <p>At the heart of our platform are our core values:</p>
                <ul>
                  <li><strong>Authenticity:</strong> Every product is original and made with passion.</li>
                  <li><strong>Creativity:</strong> We celebrate innovation and artistic expression.</li>
                  <li><strong>Sustainability:</strong> We encourage eco-friendly and sustainable crafting practices.</li>
                  <li><strong>Customer Satisfaction:</strong> Our customers and artisans are our priority.</li>
                </ul>
            </div>
        </div>
    </section>>
    <br><br>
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
        var swiper = new Swiper(".mySwiper", {
            loop: true,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });
    </script>

</body>
</html>
