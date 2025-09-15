<?php
session_start();

// Include database connection
include_once('db.php');

// Function to fetch user_id based on username
function getUserId($conn, $username) {
    $sql = "SELECT user_id FROM users WHERE username = $1";
    $result = pg_query_params($conn, $sql, [$username]);
    if ($result) {
        $row = pg_fetch_assoc($result);
        return $row['user_id'];
    } else {
        return null; // Handle error case appropriately
    }
}

// Function to update user balance
function updateBalance($conn, $username, $amount, $transaction_type) {
    // Update balance based on transaction type (income or expense)
    $sql_select = "SELECT balance FROM users WHERE username = $1";
    $result_select = pg_query_params($conn, $sql_select, [$username]);
    if ($result_select) {
        $row = pg_fetch_assoc($result_select);
        $current_balance = $row['balance'];
        if ($transaction_type == 'income') {
            $new_balance = $current_balance + $amount;
        } elseif ($transaction_type == 'expense') {
            $new_balance = $current_balance - $amount;
        }
        $sql_update = "UPDATE users SET balance = $1 WHERE username = $2";
        $result_update = pg_query_params($conn, $sql_update, [$new_balance, $username]);
        if (!$result_update) {
            echo "Error updating user balance: " . pg_last_error($conn);
        }
    } else {
        echo "Error fetching user balance: " . pg_last_error($conn);
    }
}

// Initialize variables
$amount = '';
$description = '';
$category = '';
$transaction_type = '';
$amount_err = $description_err = $category_err = $transaction_type_err = '';
$savings_err = '';

// Dropdown options for description and categories (example)
$description_options = ["Shopping", "Groceries", "Salary", "Rent", "Utilities"];
$category_options = ["Food", "Transportation", "Entertainment", "Income", "Bills"];

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate amount
    if (empty(trim($_POST["amount"]))) {
        $amount_err = "Please enter the transaction amount.";
    } else {
        $amount = trim($_POST["amount"]);
    }

    // Description (not required)
    $description = isset($_POST['description']) ? $_POST['description'] : '';

    // Category (not required)
    $category = isset($_POST['category']) ? $_POST['category'] : '';

    // Validate transaction type
    if (empty(trim($_POST["transaction_type"]))) {
        $transaction_type_err = "Please select transaction type (income or expense).";
    } else {
        $transaction_type = trim($_POST["transaction_type"]);
    }

    // Fetch user_id based on username
    $username = $_SESSION['username'];
    $user_id = getUserId($conn, $username);

    // Check if user_id is retrieved successfully
    if (!$user_id) {
        echo "Error fetching user information.";
        exit();
    }

    // Check if transaction amount exceeds current balance for expense transactions
    if ($transaction_type == 'expense') {
        // Fetch current balance from the database
        $sql_balance = "SELECT balance FROM users WHERE user_id = $1";
        $result_balance = pg_query_params($conn, $sql_balance, [$user_id]);
        if ($result_balance) {
            $row_balance = pg_fetch_assoc($result_balance);
            $current_balance = $row_balance['balance'];
            if ($amount > $current_balance) {
                $savings_err = "Transaction amount cannot exceed your current balance ($" . number_format($current_balance, 2) . ").";
            }
        } else {
            echo "Error fetching user balance: " . pg_last_error($conn);
        }
    }

    // Check input errors before inserting into database
    if (empty($amount_err) && empty($transaction_type_err) && empty($savings_err)) {
        // Prepare SQL insert statement based on transaction type
        if ($transaction_type == 'income') {
            $sql = "INSERT INTO transactions (user_id, amount, description, category, transaction_type, transaction_date) 
                    VALUES ($1, $2, $3, $4, $5, NOW())";
        } elseif ($transaction_type == 'expense') {
            $sql = "INSERT INTO transactions (user_id, amount, description, category, transaction_type, transaction_date) 
                    VALUES ($1, -$2::numeric, $3, $4, $5, NOW())";
        }

        // Execute the SQL statement
        $result = pg_query_params($conn, $sql, [
            $user_id,
            $amount,
            $description,
            $category,
            $transaction_type
        ]);

        if ($result) {
            // Update user balance after successful transaction
            updateBalance($conn, $username, $amount, $transaction_type);

            // Redirect to dashboard after successful transaction
            header("location: home2.php");
            exit();
        } else {
            echo "Error inserting transaction: " . pg_last_error($conn);
        }
    }

    // Close connection
    pg_close($conn);
}

// Function to get logo letter based on username
function getLogoLetter($username) {
    return strtoupper(substr($username, 0, 1));
}

// Get username and logo letter
$username = '';
$logo_letter = '';
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $logo_letter = getLogoLetter($username);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <style>
         body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('images/home7.jpeg');
            background-size: cover;
            color: #fff;
            overflow-x: hidden;
        }

        .header, .footer {
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .header h1, .footer h1 {
            font-family: 'Brush Script MT', cursive;
            font-size: 48px;
            color: #007BFF;
        }

        .header .caption, .footer .caption {
            font-size: 24px;
            color: #ccc;
        }

        .logo {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #007BFF;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            width: 60%;
            margin: auto;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #007BFF;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .form-group.has-error .form-control {
            border-color: #ff3333;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #aaa;
        }

        .help-block {
            color: #ff3333;
            font-size: 14px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .btn-default {
            background-color: #f0f0f0;
            color: #333;
            margin-left: 10px;
        }

        .btn-default:hover {
            background-color: #e3e3e3;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
        }

        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MoneyMate</h1>
    </div>

    <div class="container">
        <h2 style="color: #007BFF";>Add Transaction</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group <?php echo (!empty($amount_err)) ? 'has-error' : ''; ?>">
                <label>Amount</label>
                <input type="text" name="amount" class="form-control" value="<?php echo $amount; ?>">
                <span class="help-block"><?php echo $amount_err; ?></span>
            </div>
            <div class="form-group">
                <label>Description</label>
                <select name="description" class="form-control">
                    <option value="">Select Description</option>
                    <?php
                    foreach ($description_options as $option) {
                        echo "<option value='$option'>$option</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="">Select Category</option>
                    <?php
                    foreach ($category_options as $option) {
                        echo "<option value='$option'>$option</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group <?php echo (!empty($transaction_type_err)) ? 'has-error' : ''; ?>">
                <label>Transaction Type</label>
                <div>
                    <label><input type="radio" name="transaction_type" value="income" <?php echo ($transaction_type == 'income') ? 'checked' : ''; ?>> Income</label>
                    <label><input type="radio" name="transaction_type" value="expense" <?php echo ($transaction_type == 'expense') ? 'checked' : ''; ?>> Expense</label>
                </div>
                <span class="help-block"><?php echo $transaction_type_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Add Transaction">
                <a href="home2.php" class="btn btn-default">Cancel</a>
            </div>
            <span class="help-block"><?php echo $savings_err; ?></span>
        </form>
        <div class="footer">
            <p>Explore more features:</p>
            <a href="user.php"> Back</a>| 
            <a href="home2.php">Home</a>
        </div>
    </div>

    
</body>
</html>