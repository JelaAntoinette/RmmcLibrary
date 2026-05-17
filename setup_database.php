<<<<<<< HEAD
<?php
// Database setup script for RMMC Library Management System
// Run this script to set up the database with all required tables

require_once 'config/database.php';

echo "<h1>RMMC Library Management System - Database Setup</h1>";

try {
    $db = new Database();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Read and execute the SQL setup file
    $sqlFile = 'database_setup.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL setup file not found: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    $statements = explode(';', $sql);
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement)) {
            continue;
        }
        
        try {
            $db->query($statement);
            $successCount++;
            echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>";
        } catch (Exception $e) {
            $errorCount++;
            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
        }
    }
    
    echo "<h2>Setup Summary</h2>";
    echo "<p>✓ Successful statements: $successCount</p>";
    echo "<p>✗ Failed statements: $errorCount</p>";
    
    if ($errorCount == 0) {
        echo "<h2 style='color: green;'>Database setup completed successfully!</h2>";
        echo "<p>You can now use the library management system.</p>";
        echo "<p><a href='0.0.php'>Go to Homepage</a></p>";
    } else {
        echo "<h2 style='color: orange;'>Database setup completed with some errors.</h2>";
        echo "<p>Please check the error messages above and fix any issues.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database setup failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/database.php</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h1, h2 {
    color: #2c3e50;
}

p {
    margin: 5px 0;
    padding: 5px;
    background-color: white;
    border-radius: 3px;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}
</style>
=======
<?php
// Database setup script for RMMC Library Management System
// Run this script to set up the database with all required tables

require_once 'config/database.php';

echo "<h1>RMMC Library Management System - Database Setup</h1>";

try {
    $db = new Database();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Read and execute the SQL setup file
    $sqlFile = 'database_setup.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL setup file not found: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    $statements = explode(';', $sql);
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement)) {
            continue;
        }
        
        try {
            $db->query($statement);
            $successCount++;
            echo "<p style='color: green;'>✓ Executed: " . substr($statement, 0, 50) . "...</p>";
        } catch (Exception $e) {
            $errorCount++;
            echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
        }
    }
    
    echo "<h2>Setup Summary</h2>";
    echo "<p>✓ Successful statements: $successCount</p>";
    echo "<p>✗ Failed statements: $errorCount</p>";
    
    if ($errorCount == 0) {
        echo "<h2 style='color: green;'>Database setup completed successfully!</h2>";
        echo "<p>You can now use the library management system.</p>";
        echo "<p><a href='0.0.php'>Go to Homepage</a></p>";
    } else {
        echo "<h2 style='color: orange;'>Database setup completed with some errors.</h2>";
        echo "<p>Please check the error messages above and fix any issues.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database setup failed: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration in config/database.php</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h1, h2 {
    color: #2c3e50;
}

p {
    margin: 5px 0;
    padding: 5px;
    background-color: white;
    border-radius: 3px;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}
</style>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
