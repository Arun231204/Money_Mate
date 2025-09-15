<?php
session_start();

// Database connection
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

    // Retrieve user_id from username
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = :username");
    $stmt->bindParam(':username', $_SESSION['username']);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_id = $user['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $group_name = $_POST['group_name'];
        
        // Insert new group
        $stmt = $conn->prepare("INSERT INTO groups (group_name, created_at) VALUES (:group_name, NOW()) RETURNING group_id");
        $stmt->bindParam(':group_name', $group_name);
        $stmt->execute();
        $group_id = $stmt->fetchColumn();

        // Add current user to group_members
        $stmt = $conn->prepare("INSERT INTO group_members (group_id, user_id, joined_at) VALUES (:group_id, :user_id, NOW())");
        $stmt->bindParam(':group_id', $group_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
    }

    // Fetch user's groups
    $stmt = $conn->prepare("SELECT g.group_id, g.group_name FROM groups g JOIN group_members gm ON g.group_id = gm.group_id WHERE gm.user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Groups - MoneyMate</title>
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

        .groups {
            margin-top: 30px;
        }

        .groups h2 {
            color: #333;
            font-size: 24px;
        }

        .group-item {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .group-item a {
            text-decoration: none;
            color: #007BFF;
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
            <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
        </div>
        
        <div class="groups">
            <h2>Your Groups</h2>
            <?php foreach ($groups as $group): ?>
                <div class="group-item">
                    <div><?php echo htmlspecialchars($group['group_name']); ?></div>
                    <div><a href="group_details.php?group_id=<?php echo $group['group_id']; ?>" onclick="showLoading()">View Details</a></div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="footer">
            <p>Create a new group:</p>
            <form method="POST">
                <input type="text" name="group_name" required placeholder="Group Name">
                <button type="submit" onclick="showLoading()">Create Group</button>
            </form>
            <div>
                <p>Go to home</p>
                <a href="home2.php" class="btn">Home</a>
            </div>
        </div>
    </div>
</body>
</html>
