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
      --available-color: #28a745;
      --borrowed-color: #dc3545;
      --processing-color: #ffc107;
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

    /* Main Content Styles */
    .main-content {
      flex: 1;
      margin-left: 250px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .fitness-title {
      font-size: 35px;
      text-align: center;
      color: var(--primary-color);
    }

    .fitness-subtitle {
      text-align: center;
      color: var(--secondary-color);
    }

    .logos {
      width: 500px;
      margin-bottom: 20px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    /* Responsive Sidebar */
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
        <a href="0.0.php" class="nav-item active">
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
        <a href="0.5.php" class="nav-item">
          <i class="fas fa-question-circle"></i> Help
        </a>
      </div>
      
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <br>
                <br>

                        <br>

                                <br>
        <br>


      <h1 class="fitness-title">Ramon Magsaysay Memorial Colleges</h1>
      <h1 class="fitness-subtitle">General Santos City</h1>
      <img src="pictures/library-logo-design-abstract-vector-50857709-removebg-preview.png" 
           alt="school-logo" class="logos">
    </div>
  </div>
</body>
</html>
