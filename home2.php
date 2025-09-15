<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$initial = strtoupper($username[0]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyMate - Home</title>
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
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            text-align: center;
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

        .nav-links {
            margin-top: 20px;
            text-align: center;
        }

        .nav-links a {
            margin: 0 15px;
            text-decoration: none;
            color: #007BFF;
            font-size: 20px;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #0056b3;
        }

        .user-info {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            align-items: center;
        }

        .user-initial {
            background: #007BFF;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            margin-right: 10px;
        }

        .logout-button {
            text-decoration: none;
            background: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            transition: background 0.3s;
        }

        .logout-button:hover {
            background: #0056b3;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
            text-align: center;
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 30px;
        }

        .feature-item {
            width: 45%;
            margin: 20px 0;
            background: rgba(0, 0, 0, 0.8);
            border-radius: 10px;
            padding: 20px;
            text-align: left;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            animation: slideInFromRight 1s ease-out;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .feature-item img {
            width: 100%;
            height: auto;
            border-radius: 10px 10px 0 0;
        }

        .feature-item h3 {
            font-size: 28px;
            color: #007BFF;
            margin-bottom: 10px;
        }

        .feature-item p {
            font-size: 18px;
            color: #ccc;
            line-height: 1.5;
        }

        .footer p {
            font-size: 16px;
            color: #ccc;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideInFromRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
/* The entire scrollbar */
::-webkit-scrollbar {
    width: 12px;  /* Adjust the width of the scrollbar */
}

/* The track (background of the scrollbar) */
::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.5);  /* Background color of the scrollbar track */
    border-radius: 10px;  /* Rounded corners for the track */
}

/* The draggable thumb (scrollable part) */
::-webkit-scrollbar-thumb {
    background: rgba(0, 0, 0, 0.7);  /* Color of the scrollbar thumb */
    border-radius: 10px;  /* Rounded corners for the thumb */
}

/* Thumb color when hovered */
::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 0, 0, 0.7);  /* Darker blue when hovering */
}

/* Thumb color when active (while being dragged) */
::-webkit-scrollbar-thumb:active {
    background: rgba(0, 0, 0, 0.7);  /* Even darker blue when actively dragging */
}
    </style>
</head>
<body>
    <div class="header">
        <h1>MoneyMate</h1>
        <div class="caption">Your Personal Finance Companion</div>
        <div class="nav-links">
            <a href="user.php">Dashboard</a>
            <a href="groups.php">Groups</a>
            <a href="addtrans.php">Transactions</a>
            <a href="map.php">Map</a>
            <a href="chatbot.html">AI Chatbot</a>
        </div>
    </div>

    <div class="user-info">
        <div class="user-initial"><?php echo $initial; ?></div>
        <a href="logout.php" class="logout-button">Logout</a>
    </div>

    <div class="container">
        <div class="features">
            <div class="feature-item">
                <img src="images/1.jpg">
                <h3>Track Income and Expenses</h3>
                <p>Effortlessly monitor your income and expenditures. Gain insights into your spending habits and make informed financial decisions with our comprehensive tracking tools.</p>
            </div>

            <div class="feature-item">
                <img src="images/2.png">
                <h3>Manage Budgets and Savings Goals</h3>
                <p>Set and track your budgets to ensure you never overspend. Create savings goals and watch your progress in real-time, making it easier to achieve your financial objectives.</p>
            </div>

            <div class="feature-item">
                <img src="images/3.png" alt="Splitwise Feature">
                <h3>Splitwise Feature</h3>
                <p>Split bills and settle debts with friends seamlessly. Our Splitwise feature simplifies shared expenses, ensuring everyone pays their fair share without any hassle.</p>
            </div>

            <div class="feature-item">
                <img src="images/4.jpg" alt="Detailed Reports and Insights">
                <h3>Detailed Reports and Insights</h3>
                <p>Access detailed reports and visualizations of your financial data. Understand where your money goes and identify areas for improvement with our insightful analytics.</p>
            </div>

            <div class="feature-item">
                <img src="images/7.jpg" alt="Secure and Easy-to-Use Interface">
                <h3>Secure and Easy-to-Use Interface</h3>
                <p>Our platform is designed with your security in mind. Enjoy a user-friendly experience with robust security features that keep your financial information safe and private.</p>
            </div>

            <div class="feature-item">
                <img src="images/8.jpg" alt="Maps for Locating Nearby ATMs">
                <h3>Maps for Locating Nearby ATMs</h3>
                <p>Find the nearest ATMs quickly and easily. Our integrated map feature helps you locate ATMs in your vicinity, ensuring you can access cash whenever you need it.</p>
            </div>
        </div>
    </div>

    <div class="footer">
        <h1>MoneyMate</h1>
        <div class="caption">Empowering Your Financial Journey</div>
        <p>&copy; 2024 MoneyMate. All rights reserved.</p>
    </div>
</body>
</html>
