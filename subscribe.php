<?php
// Include PHPMailer classes
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'PHPMailer-master/src/Exception.php';

// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize it
    $email = htmlspecialchars(trim($_POST['email']));

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }

    // Set up PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';          // Use Gmail SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nrpatil.2510@gmail.com';  // Your Gmail address
        $mail->Password   = 'hgvf jzgf vcnm hrjk';     // Your App Password (Replace with your actual one)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Set sender and recipient
        $mail->setFrom('nrpatil.2510@gmail.com', 'Books Heaven');
        $mail->addAddress($email);  // Send confirmation to subscriber

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to UniqueAbilities Creation!';
        $mail->Body    = "<h2>Thank you for subscribing!</h2>
                          <p>You will now receive exclusive offers, new arrivals, and discounts from Books Heaven.</p>
                          <p>Stay connected with us!</p>";

        // Send the email
        $mail->send();
        echo 'Subscription successful! Check your email.';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Invalid request method.";
}
?>
