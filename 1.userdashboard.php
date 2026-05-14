<?php 
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: 0.1.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .user-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: var(--primary-color);
            font-size: 30px;
        }

        .user-info {
            text-align: center;
        }

        .user-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .user-role {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--light-text);
            text-decoration: none;
            transition: all 0.3s;
        }

        .nav-item:hover {
            background-color: var(--secondary-color);
        }

        .nav-item i {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-title {
            color: white;
            background-color: var(--primary-color);
            padding: 15px;
            width: 80%;
            text-align: center;
            margin: 20px 0;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* Welcome Section */
        .welcome-container {
            width: 80%;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= $_SESSION['fullname'] ?? $_SESSION['username'] ?></div>
                        <div class="user-role">Library Member</div>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="1.userdashboard.php" class="nav-item">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="2.account.php" class="nav-item">
                    <i class="fas fa-bookmark"></i> Account
                </a>
                <a href="3.list.php" class="nav-item">
                    <i class="fas fa-book"></i> Books
                </a>
                <a href="6.transactions.php" class="nav-item">
                    <i class="fas fa-exchange-alt"></i> Transactions
                </a>
                <a href="4.messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>
                <a href="barcode_scanner.php" class="nav-item">
                    <i class="fas fa-qrcode"></i> Barcode Scanner
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-title">Welcome to the Library Dashboard</div>

            <div class="welcome-container">
                <h1 style="text-align: center; color: #2c3e50;">Ramon Magsaysay Memorial Colleges</h1>
                <h2 style="text-align: center;">General Santos City</h2>
                <br>
                <img src="pictures/library-logo-design-abstract-vector-50857709-removebg-preview.png"
                    alt="school-logo"
                    style="width: 500px; margin: 0 auto; display: block;">
                <br>
                <p style="text-align: center; color: #555;">
                    Welcome, <strong><?= $_SESSION['fullname'] ?? $_SESSION['username'] ?></strong>!  
                    Explore books, view your account, and track your activity history.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
