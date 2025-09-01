<?php
session_start();

// Include PHPMailer classes
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['msg'] = "Invalid email format";
        $_SESSION['msg_type'] = "error";
        header("Location: contactus.php");
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nrpatil.2510@gmail.com';  
        $mail->Password   = 'hgvf jzgf vcnm hrjk';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email details
        $mail->setFrom('nrpatil.2510@gmail.com', 'UniqueAbilities Creation');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'New Contact Form Submission';
        $mail->Body    = "<h3>New Message from UniqueAbilities Contact Form</h3>
                          <p><strong>Name:</strong> $name</p>
                          <p><strong>Email:</strong> $email</p>
                          <p><strong>Message:</strong></p>
                          <p>$message</p>";

        if ($mail->send()) {
            $_SESSION['msg'] = "Message sent successfully!";
            $_SESSION['msg_type'] = "success";
        } else {
            $_SESSION['msg'] = "Message could not be sent. Please try again.";
            $_SESSION['msg_type'] = "error";
        }
    } catch (Exception $e) {
        $_SESSION['msg'] = "Mailer Error: {$mail->ErrorInfo}";
        $_SESSION['msg_type'] = "error";
    }

    header("Location: contactus.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | UniqueAbilities Creation</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .contact__container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background-color: #ed8613;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1.1em;
        }
        button:hover {
            background-color: #ed8613;
        }
        .msg {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #28a745; /* Green for success */
            color: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            display: none;
        }
        .error {
            background-color: #dc3545 !important; /* Red for error */
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav__header">
            <div class="nav__logo">
                <a href="index.php" class="logo">UniqueAbilities <span>Creation</span></a>
            </div>
            <ul class="nav__links">
                <li><a href="index.php">Home</a></li>
                <li><a href="catalog.php">Shop</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Notification Message -->
    <div id="notification" class="notification"></div>

    <section class="contact__container">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you! Fill out the form below and we’ll get back to you as soon as possible.</p>

        <form action="contactus.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="4" required></textarea>
            
            <button type="submit">Send Message</button>
        </form>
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
        document.addEventListener("DOMContentLoaded", function() {
            <?php if (isset($_SESSION['msg'])): ?>
                let notification = document.getElementById("notification");
                notification.innerText = "<?= $_SESSION['msg']; ?>";
                notification.classList.add("show");
                <?php if ($_SESSION['msg_type'] == "error") { ?>
                    notification.classList.add("error");
                <?php } ?>
                notification.style.display = "block";

                // Hide notification after 5 seconds
                setTimeout(() => {
                    notification.style.display = "none";
                }, 5000);

                <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
            <?php endif; ?>
        });
    </script>

</body>
</html>
