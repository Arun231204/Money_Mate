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

// Validate form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $group_id = $_POST['group_id'];

    try {
        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Fetch user_id of the member to be added
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $user_id = $user['user_id'];

            // Check if the user is already a member of the group
            $stmt = $conn->prepare("SELECT * FROM group_members WHERE user_id = :user_id AND group_id = :group_id");
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':group_id', $group_id);
            $stmt->execute();
            $existing_member = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$existing_member) {
                // Add member to the group
                $stmt = $conn->prepare("INSERT INTO group_members (user_id, group_id) VALUES (:user_id, :group_id)");
                $stmt->bindParam(':user_id', $user_id);
                $stmt->bindParam(':group_id', $group_id);
                $stmt->execute();

                // Redirect back to group_details.php
                header("Location: group_details.php?group_id=$group_id");
                exit();
            } else {
                echo "User is already a member of the group.";
            }
        } else {
            echo "User not found.";
        }

    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
?>
