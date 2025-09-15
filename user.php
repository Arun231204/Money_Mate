<?php
session_start();

// Database connection
$host = "localhost";
$dbname = "finance_project";
$user = "postgres";
$pass = "postgres";

// Check if user is logged in
if (isset($_SESSION['username'])) {
    try {
        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch user's details
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $_SESSION['username']);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Fetch user's transactions
        $stmt = $conn->prepare("SELECT amount, description FROM transactions WHERE user_id = :user_id ORDER BY transaction_date DESC LIMIT 5");
        $stmt->bindParam(':user_id', $user['user_id']);
        $stmt->execute();
        $recent_transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate current balance (assuming a balance of 0 before any transactions)
        $stmt = $conn->prepare("SELECT SUM(amount) AS balance FROM transactions WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user['user_id']);
        $stmt->execute();
        $balance_result = $stmt->fetch(PDO::FETCH_ASSOC);
        $current_balance = $balance_result['balance'] ?? 0.00;

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        exit();
    }
} else {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - MoneyMate</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            width: 80%;
            margin: auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #333;
            font-size: 36px;
        }

        .header .app-name {
            font-family: 'Brush Script MT', cursive;
            font-size: 48px;
            color: #007BFF;
        }

        .header .caption {
            font-size: 18px;
            color: #555;
        }

        .money-details {
            text-align: center;
            margin-bottom: 20px;
        }

        .money-details h3 {
            color: #007BFF;
            font-size: 24px;
        }

        .transactions {
            margin-top: 30px;
        }

        .transactions h2 {
            color: #333;
            font-size: 24px;
        }

        .transaction-item {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .transaction-item .amount {
            color: #dc3545;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #aaa;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* New CSS for Login/Logout link */
        .login-logout {
            position: absolute;
            top: 20px;
            right: 20px;
            text-decoration: none;
            color: #333;
            font-size: 16px;
            cursor: pointer;
        }

        .login-logout:hover {
            text-decoration: underline;
        }

        /* Loading overlay styles */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .loading-container {
            background:rgba(255, 255, 255, 0.8);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .loading-text {
            color: #007BFF;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 6px solid #ccc;
            border-top-color: #007BFF;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
    <script>
        function logout() {
            document.querySelector('.loading-overlay').style.display = 'flex';
            setTimeout(function() {
                window.location.href = 'logout.php';
            }, 1000); // Delay to show loading effect
        }
    </script>
</head>
<body style="background-image:url('images/home7.jpeg');">
    <div class="loading-overlay">
        <div class="loading-container">
            <div class="loading-text">Loading</div>
            <div class="spinner"></div>
        </div>
    </div>

    <a class="login-logout" onclick="logout()">Logout</a>

    <div class="container">
        <div class="header">
            <div class="app-name">MoneyMate</div>
            <div class="caption">Your Personal Finance Companion</div>
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
        </div>
        
        <div class="money-details">
            <h3>Your Current Balance: ₹<?php echo number_format($current_balance, 2); ?></h3>
        </div>
        
        <div class="transactions">
            <h2>Recent Transactions</h2>
            <?php foreach ($recent_transactions as $transaction): ?>
                <div class="transaction-item">
                    <div><?php echo htmlspecialchars($transaction['description']); ?></div>
                    <div class="amount"><?php echo ($transaction['amount'] >= 0 ? '+' : '-') . '₹' . number_format(abs($transaction['amount']), 2); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="footer">
            <p>Explore more features:</p>
            <a href="addtrans.php">Add New Transaction</a> | 
            <a href="groups.php">Groups</a> | 
            <a href="home2.php">Home</a> |
            <a href="pie.php">Pie chart</a>
        </div>
    </div>
</body>
</html>
