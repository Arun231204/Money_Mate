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

    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $group_id = $_POST['group_id'];
        $from_user_id = $_POST['from_user_id'];
        $to_user_id = $_POST['to_user_id'];
        $amount = $_POST['amount'];
        $settled_at = $_POST['settled_at'];

        // Insert the settlement into the database
        $stmt = $conn->prepare("INSERT INTO settlements (group_id, from_user_id, to_user_id, amount, settled_at) VALUES (:group_id, :from_user_id, :to_user_id, :amount, :settled_at)");
        $stmt->bindParam(':group_id', $group_id);
        $stmt->bindParam(':from_user_id', $from_user_id);
        $stmt->bindParam(':to_user_id', $to_user_id);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':settled_at', $settled_at);
        $stmt->execute();

        // Redirect back to the settlements page
        header("Location: settlements.php?group_id=" . $group_id);
        exit();
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
