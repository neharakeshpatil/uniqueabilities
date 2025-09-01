<?php
// Database connection
$host = "localhost";
$dbname = "uniqueabilities";
$db_user = "root";  // Change to your database username
$db_pass = "";  // Change to your database password

$conn = new mysqli($host, $db_user, $db_pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        // Verify the hashed password
        if (password_verify($password, $hashed_password)) {
            session_start();
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: index.php"); // Redirect to homepage
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>Login | UniqueAbilities Creation</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }

        .login__container {
            background-color: #fff;
            padding: 30px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            width: 350px;
            text-align: center;
            position: relative;
        }

        .back-arrow {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 24px;
            color: #ed8613;
            text-decoration: none;
        }

        .login__container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .login__form {
            display: flex;
            flex-direction: column;
        }

        .login__form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .password__container {
            position: relative;
        }

        .password__container input {
            padding-right: 40px;
        }

        .password__container i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .login__form button {
            background-color: #ed8613;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }

        .login__form button:hover {
            background-color: #d47911;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        .extra-links {
            margin-top: 15px;
        }

        .extra-links a {
            display: block;
            text-decoration: none;
            color: #ed8613;
            font-size: 14px;
            margin-top: 5px;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login__container">
        <a href="index.php" class="back-arrow"><i class="ri-arrow-left-line"></i></a><br>
        <h2>Login to Your Account</h2>
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="" method="POST" class="login__form">
            <input type="text" name="username" placeholder="Username" required>
            <div class="password__container">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i class="ri-eye-off-line" id="togglePassword"></i>
            </div>
            <button type="submit">Login</button>
        </form>
        <div class="extra-links">
            <a href="signup.php">Sign Up</a>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>

    <script>
        // Password visibility toggle
        const togglePassword = document.querySelector("#togglePassword");
        const passwordField = document.querySelector("#password");

        togglePassword.addEventListener("click", function () {
            const type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;
            this.classList.toggle("ri-eye-line");
            this.classList.toggle("ri-eye-off-line");
        });
    </script>
</body>
</html>
