<?php

include("db.php");

if(isset($_POST['submit']))
{
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(empty($first_name))
    {
        die("First name is required");
    }

    if(empty($email))
    {
        die("Email is required");
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        die("Invalid Email");
    }

    $stmt = $conn->prepare(
    "INSERT INTO users(first_name,last_name,email,password)
    VALUES (?,?,?,?)"
    );

    if(!$stmt)
    {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
    "ssss",
    $first_name,
    $last_name,
    $email,
    $password
    );

    if($stmt->execute())
    {
        echo "<script>alert('Registration Successful');</script>";
    }
    else
    {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Account</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="register-card">

            <div class="form-content">

                <h2 class="title">Register a new account</h2>

                <form method="POST">
                    <div style="text-align:center; margin-top:10px;"><a href="users.php">View all users</a></div>

                    <!-- First Name -->
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>

                        <input type="text"
                            id="firstName"
                            name="first_name"
                            placeholder="First Name"
                            required>
                    </div>

                    <!-- Last Name -->
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>

                        <input type="text"
                            id="lastName"
                            name="last_name"
                            placeholder="Last Name"
                            required>
                    </div>

                    <!-- Email -->
                    <div class="input-box">
                        <i class="fa-solid fa-envelope"></i>

                        <input type="email"
                            id="email"
                            name="email"
                            placeholder="Email Address"
                            required>
                    </div>

                    <!-- Password -->
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>

                        <input type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>

                        <input type="password"
                            id="confirmPassword"
                            placeholder="Confirm Password"
                            required>
                    </div>

                    <!-- Error Message -->
                    <p class="error-text" id="errorText">
                        Password length must have 6 characters.
                    </p>

                    <!-- Fake Captcha -->
                    <div class="captcha">

                        <div class="captcha-left">

                            <input type="checkbox" id="robotCheck">

                            <label for="robotCheck">
                                I'm not a robot
                            </label>

                        </div>

                        <div class="captcha-right">

                            <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png"
                                alt="captcha">

                            <p>reCAPTCHA</p>

                        </div>

                    </div>

                    <!-- Register Button -->
                    <button type="submit" name="submit" class="register-btn">
                        SIGNUP NOW
                    </button>

                    <!-- Login Link -->
                    <div class="login-link">
                        <a href="login.html">Login Now</a>
                    </div>

                    <!-- Social Icons -->
                    <div class="socials">

                        <a href="#">
                            <i class="fab fa-youtube"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#">
                            <i class="fab fa-twitter"></i>
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- JavaScript -->
    <script src="script.js"></script>

</body>

</html>