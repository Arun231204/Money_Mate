<?php
session_start();

// Database connection setup
$host = "localhost";
$dbname = "finance_project";
$user = "postgres";
$pass = "postgres";

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Ensure group_id is set
if (!isset($_GET['group_id'])) {
    header("Location: groups.php");
    exit();
}

$group_id = $_GET['group_id'];

try {
    // Establish database connection
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve user_id from username (assuming it's already in session)
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username");
    $stmt->bindParam(':username', $_SESSION['username']);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_id = $user['user_id'];

    // Fetch group details
    $stmt = $conn->prepare("SELECT group_name FROM groups WHERE group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch group members
    $stmt = $conn->prepare("SELECT u.username FROM users u JOIN group_members gm ON u.user_id = gm.user_id WHERE gm.group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch group transactions
    $stmt = $conn->prepare("SELECT * FROM group_transactions WHERE group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Function to format balance
    function format_balance($balance) {
        return ($balance >= 0 ? '+' : '-') . '$' . number_format(abs($balance), 2);
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Details - MoneyMate</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('images/home7.jpeg');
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

        .group-details {
            margin-top: 30px;
        }

        .group-details h3 {
            color: #333;
            font-size: 20px;
        }

        .member-item, .transaction-item {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            }, 1000);
        }

        function showLoading() {
            document.querySelector('.loading-overlay').style.display = 'flex';
        }
    </script>
</head>
<body>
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
            <h1>Group Details: <?php echo htmlspecialchars($group['group_name']); ?></h1>
        </div>
        
        <div class="group-details">
            <div class="members">
                <h3>Members</h3>
                <?php foreach ($members as $member): ?>
                    <div class="member-item"><?php echo htmlspecialchars($member['username']); ?></div>
                <?php endforeach; ?>
            </div>
            
            <div class="transactions">
                <h3>Group Transactions</h3>
                <?php foreach ($transactions as $transaction): ?>
                    <div class="transaction-item">
                        <div><?php echo htmlspecialchars($transaction['description']); ?></div>
                        <div><?php echo ($transaction['amount'] >= 0 ? '+' : '-') . '$' . number_format(abs($transaction['amount']), 2); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Add Member Form -->
            <form action="add_member.php" method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
                <button type="submit">Add Member</button>
            </form>

            <!-- Add Transaction Form -->
            <form action="add_transaction.php" method="post">
                <input type="text" name="amount" placeholder="Amount" required>
                <input type="text" name="description" placeholder="Description">
                <input type="date" name="transaction_date" required>
                <select name="payer_id" required>
                    <?php foreach ($members as $member): ?>
                        <?php
                        // Fetch user_id based on username
                        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username");
                        $stmt->bindParam(':username', $member['username']);
                        $stmt->execute();
                        $user = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($user) {
                            echo "<option value=\"" . htmlspecialchars($user['user_id']) . "\">" . htmlspecialchars($member['username']) . "</option>";
                        }
                        ?>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="group_id" value="<?php echo htmlspecialchars($group_id); ?>">
                <button type="submit">Add Transaction</button>
            </form>
        </div>
        
        <div class="footer">
            <p><a href="groups.php">Back to Groups</a></p>
            <p><a href="settlements.php?group_id=<?php echo $group_id; ?>">Go to Settlements</a></p>
        </div>
    </div>
</body>
</html>
