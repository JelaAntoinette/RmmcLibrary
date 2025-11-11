<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library Management System - Help</title>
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

    /* Sidebar */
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

    .sidebar-header img {
      width: 80%;
      margin-bottom: 10px;
    }

    .sidebar-header h2 {
      color: white;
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
      padding: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* Help Section */
    .help-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 800px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-top: 40px;
    }

    .help-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: var(--primary-color);
    }

    .help-container h3 {
      margin-top: 15px;
      color: var(--secondary-color);
    }

    .help-container p {
      margin-bottom: 15px;
      text-align: justify;
    }

    .help-container ul {
      margin: 10px 0 20px 20px;
    }

    .help-container li {
      margin-bottom: 8px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .main-content {
        margin-left: 0;
      }

      .sidebar-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
      }

      .nav-item {
        padding: 10px 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <img src="pictures/high_quality_logo.png" alt="Library Logo" class="logo">
        <h2>RMMC</h2>
      </div>

      <div class="sidebar-nav">
         <a href="0.0.php" class="nav-item">
          <i class="fas fa-home"></i> Homepage
        </a>
        <a href="0.1.php" class="nav-item">
          <i class="fas fa-user"></i> Log In
        </a>
        <a href="0.2.php" class="nav-item">
          <i class="fas fa-user-plus"></i> Register
        </a>
        <a href="0.3.php" class="nav-item">
          <i class="fas fa-info-circle"></i> About
        </a>
        <a href="0.4.php" class="nav-item">
          <i class="fas fa-user-shield"></i> Privacy & Policy
        </a>
        <a href="0.5.php" class="nav-item active">
          <i class="fas fa-question-circle"></i> Help
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="help-container">
        <h2>Help & Support</h2>
        <p>
          Welcome to the RMMC Library Management System Help page. Here you will find guidance on how to use the system 
          effectively as a student, faculty member, or staff.
        </p>

        <h3>📘 For Students</h3>
        <ul>
          <li>Register or log in to your account to access the library system.</li>
          <li>Search for books using the catalog search bar.</li>
          <li>Borrow, reserve, or renew books online.</li>
          <li>Check your borrowing history and due dates in your account dashboard.</li>
        </ul>

        <h3>👨‍🏫 For Faculty</h3>
        <ul>
          <li>Log in with your faculty account to manage course-related references.</li>
          <li>Request new books or resources for your classes.</li>
          <li>Access e-books and journals available to faculty members.</li>
        </ul>

        <h3>🛠 For Staff</h3>
        <ul>
          <li>Manage student and faculty accounts through the admin dashboard.</li>
          <li>Update book inventory, track borrowing activities, and handle overdue items.</li>
          <li>Assist students and faculty with technical issues or account recovery.</li>
        </ul>

        <h3>📞 Need More Help?</h3>
        <p>
          If you encounter any problems, please contact the library support team:
        </p>
        <ul>
          <li><i class="fas fa-envelope"></i> Email: support@rmmclibrary.edu</li>
          <li><i class="fas fa-phone"></i> Phone: (083) 123-4567</li>
          <li><i class="fas fa-map-marker-alt"></i> Visit us at the RMMC Library Help Desk</li>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>
