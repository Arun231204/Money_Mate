<?php
session_start();

// Database connection setup
$host = "localhost";
$dbname = "finance_project";
$user = "postgres";
$pass = "postgres";

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if form data is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $amount = $_POST['amount'];
        $description = $_POST['description'];
        $transaction_date = $_POST['transaction_date'];
        $group_id = $_POST['group_id'];
        $payer_id = $_POST['payer_id'];

        // Insert transaction into database
        $stmt = $conn->prepare("INSERT INTO group_transactions (group_id, payer_id, amount, description, transaction_date) VALUES (:group_id, :payer_id, :amount, :description, :transaction_date)");
        $stmt->bindParam(':group_id', $group_id, PDO::PARAM_INT);
        $stmt->bindParam(':payer_id', $payer_id, PDO::PARAM_INT);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':transaction_date', $transaction_date);
        $stmt->execute();

        // Redirect back to group_details.php or wherever appropriate after adding transaction
        header("Location: group_details.php?group_id=$group_id");
        exit();
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
