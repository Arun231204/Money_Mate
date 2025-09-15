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

        // Fetch user's expense data grouped by description
        $stmt = $conn->prepare("
            SELECT description, ABS(SUM(amount)) AS total 
            FROM transactions 
            WHERE user_id = :user_id AND amount < 0 
            GROUP BY description
        ");
        $stmt->bindParam(':user_id', $user['user_id']);
        $stmt->execute();
        $expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Prepare data for the pie chart
        $labels = [];
        $data = [];
        foreach ($expenses as $expense) {
            $labels[] = $expense['description'];
            $data[] = $expense['total'];
        }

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
    <title>Expense Pie Chart - MoneyMate</title>
    <link rel="stylesheet" href="pie.css"> <!-- Include the CSS provided -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Chart.js Library -->
</head>
<body>
    <div class="loading-overlay">
        <div class="loading-container">
            <div class="loading-text">Loading</div>
            <div class="spinner"></div>
        </div>
    </div>


    <div class="container">
        <div class="header">
            <div class="app-name">MoneyMate</div>
            <div class="caption">Visualize Your Expenses</div>
            <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>
        </div>

        <div class="pie-chart">
            <canvas id="expenseChart" class="chart-container"></canvas>
        </div>

        <div class="footer">
            <p>Manage your expenses better:</p>
            <a href="addtrans.php">Add New Transaction</a> | 
            <a href="groups.php">Groups</a> | 
            <a href="home2.php">Home</a> |
            <a class="login-logout" href="user.php">Back to Dashboard</a>

        </div>
    </div>

    <script>
        // Data for the pie chart
        const labels = <?php echo json_encode($labels); ?>;
        const data = <?php echo json_encode($data); ?>;

        // Render the pie chart
        const ctx = document.getElementById('expenseChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ],
                    hoverBackgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                    font: {
                        size: 16 // Increase this value for larger text
                    },
                    padding: 20 // Optional: Adds space between legend items
                }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return labels[tooltipItem.dataIndex] + ': ₹' + data[tooltipItem.dataIndex].toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
