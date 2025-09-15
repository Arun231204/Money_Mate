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

// Retrieve the current user's username from the session
$current_user = $_SESSION['username'];

// Ensure group_id is set
if (!isset($_GET['group_id'])) {
    header("Location: groups.php");
    exit();
}

$group_id = $_GET['group_id'];

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve user_id from username
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username");
    $stmt->bindParam(':username', $current_user);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_id = $user['user_id'];

    // Fetch group details
    $stmt = $conn->prepare("SELECT group_name FROM groups WHERE group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $group = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch group transactions
    $stmt = $conn->prepare("SELECT payer_id, amount FROM group_transactions WHERE group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch group members
    $stmt = $conn->prepare("SELECT u.user_id, u.username 
                            FROM users u 
                            JOIN group_members gm ON u.user_id = gm.user_id 
                            WHERE gm.group_id = :group_id");
    $stmt->bindParam(':group_id', $group_id);
    $stmt->execute();
    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialize balances and calculate totals
    $balances = array();
    $total_amount_spent = 0;
    
    // Initialize balances for all members
    foreach ($members as $member) {
        $balances[$member['user_id']] = 0;
    }
    
    // Adjust balances based on transactions
    foreach ($transactions as $transaction) {
        $payer_id = $transaction['payer_id'];
        $amount = floatval($transaction['amount']);
        $total_amount_spent += $amount;
    
        // Add the amount to the payer's balance (since they paid for others)
        if (isset($balances[$payer_id])) {
            $balances[$payer_id] += $amount;
        }
    }
    
    // Calculate equal share per member
    $num_members = count($members);
    $equal_share = $total_amount_spent / $num_members;
    
    // Calculate each member's final settlement (how much they owe or are owed)
    $settlements = array();
    foreach ($balances as $user_id => $balance) {
        $settlements[$user_id] = $balance - $equal_share; // Subtract equal share from balance
    }
    
    // Separate members into debtors and creditors
    $debtors = array();
    $creditors = array();
    foreach ($settlements as $user_id => $settlement) {
        if ($settlement < 0) { // Debtors (they owe money)
            $debtors[$user_id] = -$settlement; // Make the debt positive
        } elseif ($settlement > 0) { // Creditors (they are owed money)
            $creditors[$user_id] = $settlement;
        }
    }
    
    // Match debtors to creditors to settle amounts
    $settlement_details = array();
    foreach ($debtors as $debtor_id => $debt_amount) {
        foreach ($creditors as $creditor_id => $credit_amount) {
            if ($debt_amount <= 0) break;
    
            // Calculate the amount to settle between a debtor and creditor
            $amount_to_settle = min($debt_amount, $credit_amount);
            $settlement_details[] = array(
                'debtor_id' => $debtor_id,
                'creditor_id' => $creditor_id,
                'amount' => $amount_to_settle
            );
    
            // Adjust the remaining amounts for both debtor and creditor
            $debt_amount -= $amount_to_settle;
            $creditors[$creditor_id] -= $amount_to_settle;
    
            // If the creditor's balance is settled, stop matching with this creditor
            if ($creditors[$creditor_id] <= 0) {
                unset($creditors[$creditor_id]);
            }
        }
    }
    
   

   

    // Get the first letter of the current user's username
    $first_letter = strtoupper(substr($current_user, 0, 1));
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
    <title>Settlements - MoneyMate</title>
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
            position: relative;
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

        main {
            width: 80%;
            margin: 20px auto;
        }

        .settlement {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }

        button {
            background: #28a745;
            border: none;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #218838;
        }

        footer {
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
            right: 80px; /* Adjusted to prevent overlap */
            text-decoration: none;
            color: #333;
            font-size: 16px;
            cursor: pointer;
        }

        .login-logout:hover {
            text-decoration: underline;
        }

        .user-initial {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background-color: #007BFF;
            color: white;
            font-size: 24px;
            font-weight: bold;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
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
    <div class="user-initial"><?php echo $first_letter; ?></div>

    <div class="container">
        <div class="header">
            <div class="app-name">MoneyMate</div>
            <div class="caption">Your Personal Finance Companion</div>
            <h1>Settlement Details for <?php echo htmlspecialchars($group['group_name']); ?></h1>
        </div>
        
        <main>
            <?php foreach ($settlement_details as $detail): ?>
                <?php
                $debtor_username = '';
                $creditor_username = '';
                foreach ($members as $member) {
                    if ($member['user_id'] == $detail['debtor_id']) {
                        $debtor_username = $member['username'];
                    }
                    if ($member['user_id'] == $detail['creditor_id']) {
                        $creditor_username = $member['username'];
                    }
                }
                ?>
                <div class="settlement">
                    <?php echo htmlspecialchars($debtor_username); ?> should pay <?php echo htmlspecialchars($creditor_username); ?> ₹<?php echo number_format($detail['amount'], 2); ?>
                    <?php if ( $debtor_username == $current_user): ?>
                        <form action="settle_up.php" method="POST">
                            <input type="hidden" name="amount" value="<?php echo htmlspecialchars($detail['amount']); ?>">
                            <input type="hidden" name="group_id" value="<?php echo htmlspecialchars($group_id); ?>">
                            <button type="submit">Settle Up</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </main>
        <div style="text-align: center";>
            <p>Go to Groups</p>
            <a href="groups.php" style="color: #007BFF";>Groups</a>
        </div> 
        
    </div>
</body>
</html>