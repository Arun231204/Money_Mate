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

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Validate the POST data
    if (!isset($_POST['amount']) || !isset($_POST['group_id'])) {
        throw new Exception("Invalid form submission.");
    }

    
    $amount = floatval($_POST['amount']);
    $group_id = intval($_POST['group_id']);
    
    // Retrieve the current user's username from the session
    $debtor_username = $_SESSION['username'];

    // Get debtor's user_id and current balance
    $stmt = $conn->prepare("SELECT user_id, balance FROM users WHERE username = :username");
    $stmt->bindParam(':username', $debtor_username);
    $stmt->execute();
    $debtor = $stmt->fetch(PDO::FETCH_ASSOC);
    $debtor_id = $debtor['user_id'];
    $current_balance = $debtor['balance'];

    // Check if the amount exceeds the current balance
    if ($amount > $current_balance) {
        $_SESSION['error_message'] = "Transaction amount cannot exceed your current balance ($" . number_format($current_balance, 2) . ").";
        header("Location: settlements.php?group_id=" . $group_id);
        exit();
    }

    // Begin transaction
    $conn->beginTransaction();

    // 1. Insert the transaction into the Transactions table as an expense with explicit type casting
    $stmt = $conn->prepare("
        INSERT INTO transactions (user_id, amount, description, transaction_type, transaction_date) 
        VALUES (:debtor_id, -:amount::numeric, :description, 'expense', CURRENT_DATE)");
    $description = "Group expense";
    $stmt->bindParam(':debtor_id', $debtor_id);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // 2. Deduct the amount from the debtor's balance
    $new_balance = $current_balance - $amount;
    $stmt = $conn->prepare("UPDATE users SET balance = :new_balance WHERE user_id = :debtor_id");
    $stmt->bindParam(':new_balance', $new_balance);
    $stmt->bindParam(':debtor_id', $debtor_id);
    $stmt->execute();

    // Commit transaction
    $conn->commit();

    // Set a success message
    $_SESSION['success_message'] = "Settlement successfully completed!";

    // Redirect back to the settlements page
    header("Location: user.php?group_id=" . $group_id);
    exit();

} catch (PDOException $e) {
    // Rollback in case of error
    $conn->rollBack();
    echo "Connection failed: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}