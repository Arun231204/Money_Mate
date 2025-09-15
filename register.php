<?php
// register.php

session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db.php'; // Include database connection

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password for security
    $email = $_POST['email'];

    // Check if username already exists
    $check_query = pg_query_params($conn, "SELECT * FROM users WHERE username = $1", array($username));
    if (pg_num_rows($check_query) > 0) {
        $error = 'Username already exists';
    } else {
        // Insert new user into database
        $result = pg_query_params($conn, "INSERT INTO users (username, password, email) VALUES ($1, $2, $3)", array($username, $password, $email));
        if ($result) {
            $_SESSION['username'] = $username;
            header('Location: login.php');
            exit();
        } else {
            $error = 'Registration failed';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MoneyMate</title>
    <style>
        /* Internal CSS here (same as in login.php) */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f3f4f6;
        }

        .header, .footer {
            width: 100%;
            padding: 20px;
            text-align: center;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .footer {
            top: auto;
            bottom: 0;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
            margin-top: 100px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
        }

        .login-form h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }

        .input-group {
            position: relative;
            margin-bottom: 30px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-bottom: 2px solid #aaa;
            background: transparent;
            outline: none;
            transition: 0.3s;
        }

        .input-group label {
            position: absolute;
            top: 0;
            left: 0;
            padding: 10px 0;
            pointer-events: none;
            transition: 0.3s;
            color: #aaa;
        }

        .input-group input:focus + label,
        .input-group input:valid + label {
            top: -20px;
            left: 0;
            color: #007BFF;
            font-size: 12px;
        }

        .login-button {
            padding: 10px;
            border: none;
            background: #007BFF;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .login-button:hover {
            background: #0056b3;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link span {
            color: #333;
        }

        .register-link .register-button {
            background: transparent;
            color: #007BFF;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            padding: 0;
        }

        .register-link .register-button:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            margin-bottom: 20px;
            text-align: center;
        }

        .loading-spinner {
            display: none;
            border: 8px solid #f3f3f3;
            border-top: 8px solid #007BFF;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body style="background-image:url('images/home7.jpeg');">
    <header class="header">
        <div class="header-content">
            <h1>MoneyMate</h1>
        </div>
    </header>

    <div class="login-container">
        <form class="login-form" method="POST">
            <h2>Register</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <div class="input-group">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>
            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <div class="input-group">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <button type="submit" class="login-button">Register</button>
        </form>
        <div class="register-link">
            <span>Already have an account?</span>
            <a href="login.php" class="register-button">Login</a>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2024 MoneyMate. All rights reserved.</p>
        </div>
    </footer>

    <div class="loading-spinner" id="loadingSpinner"></div>
    <script>
        const form = document.querySelector('.login-form');
        form.addEventListener('submit', () => {
            document.getElementById('loadingSpinner').style.display = 'block';
        });
    </script>
</body>
</html>
