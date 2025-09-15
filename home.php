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
            background: url('images/home7.jpeg') ;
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

        .login-button {
            position: absolute;
            top: 20px;
            right: 20px;
            text-decoration: none;
            background: #007BFF;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            transition: background 0.3s;
        }

        .login-button:hover {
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
        /* Scrollbar for WebKit-based browsers (Chrome, Safari, Edge) */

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
    <a href="login.php" class="login-button">Login</a>

    <div class="header">
        <h1>MoneyMate</h1>
        <div class="caption">Your Personal Finance Companion</div>
    </div>

    <div class="container">
        <div class="features">
            <div class="feature-item">
                <img src="https://www.wellybox.com/wp-content/uploads/2021/01/2-9-reasons-for-having-an-expense-management-software-1-1024x682.jpg" alt="Track Income and Expenses">
                <h3>Track Income and Expenses</h3>
                <p>Effortlessly monitor your income and expenditures. Gain insights into your spending habits and make informed financial decisions with our comprehensive tracking tools.</p>
            </div>

            <div class="feature-item">
                <img src="https://media.licdn.com/dms/image/D4E12AQHAaq6_fE-gzw/article-cover_image-shrink_720_1280/0/1699017801972?e=2147483647&v=beta&t=1yx_aqY9zPpHmMtW0KbnqWTE-rtaY66alLiMmBRCaVA" alt="Manage Budgets and Savings Goals">
                <h3>Manage Budgets and Savings Goals</h3>
                <p>Set and track your budgets to ensure you never overspend. Create savings goals and watch your progress in real-time, making it easier to achieve your financial objectives.</p>
            </div>

            <div class="feature-item">
                <img src="https://miro.medium.com/v2/resize:fit:1200/0*fQZ0gv216P4fadiN.png" alt="Splitwise Feature">
                <h3>Splitwise Feature</h3>
                <p>Split bills and settle debts with friends seamlessly. Our Splitwise feature simplifies shared expenses, ensuring everyone pays their fair share without any hassle.</p>
            </div>

            <div class="feature-item">
                <img src="https://flexifin.in/wp-content/uploads/2022/06/finance-economics-work-male-discussion-laptop-min.jpg" alt="Detailed Reports and Insights">
                <h3>Detailed Reports and Insights</h3>
                <p>Access detailed reports and visualizations of your financial data. Understand where your money goes and identify areas for improvement with our insightful analytics.</p>
            </div>

            <div class="feature-item">
                <img src="https://w0.peakpx.com/wallpaper/686/39/HD-wallpaper-computer-security-cybersecurity-technology-background-with-lock-blue-neon-lock-digital-background.jpg" alt="Secure and Easy-to-Use Interface">
                <h3>Secure and Easy-to-Use Interface</h3>
                <p>Our platform is designed with your security in mind. Enjoy a user-friendly experience with robust security features that keep your financial information safe and private.</p>
            </div>

            <div class="feature-item">
                <img src="https://img.pikbest.com/wp/202345/atm-machine-an-with-a-computer-display-on-the-back_9580683.jpg!w700wp" alt="Maps for Locating Nearby ATMs">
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
