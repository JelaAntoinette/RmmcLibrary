<<<<<<< HEAD
<?php
// Quick script to check if required tables exist and create them if needed
require_once 'config/database.php';

$db = new Database();

echo "<h2>Checking Database Tables</h2>";

// Check if user_status table exists
$checkTableSql = "SHOW TABLES LIKE 'user_status'";
$tableExists = $db->fetchOne($checkTableSql);

if (!$tableExists) {
    echo "<p style='color: orange;'>⚠️ user_status table does not exist. Creating it...</p>";
    
    $createTableSql = "CREATE TABLE user_status (
        user_id INT PRIMARY KEY,
        is_online BOOLEAN DEFAULT FALSE,
        last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status_message VARCHAR(255) DEFAULT 'Available',
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    try {
        $db->query($createTableSql);
        echo "<p style='color: green;'>✅ user_status table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating user_status table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ user_status table exists</p>";
}

// Check if conversations table exists
$checkConvSql = "SHOW TABLES LIKE 'conversations'";
$convExists = $db->fetchOne($checkConvSql);

if (!$convExists) {
    echo "<p style='color: orange;'>⚠️ conversations table does not exist. Creating it...</p>";
    
    $createConvSql = "CREATE TABLE conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user1_id INT NOT NULL,
        user2_id INT NOT NULL,
        last_message_id INT NULL,
        last_message_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (last_message_id) REFERENCES messages(id) ON DELETE SET NULL,
        UNIQUE KEY unique_conversation (user1_id, user2_id)
    )";
    
    try {
        $db->query($createConvSql);
        echo "<p style='color: green;'>✅ conversations table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating conversations table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ conversations table exists</p>";
}

// Check if video_calls table exists
$checkCallsSql = "SHOW TABLES LIKE 'video_calls'";
$callsExists = $db->fetchOne($checkCallsSql);

if (!$callsExists) {
    echo "<p style='color: orange;'>⚠️ video_calls table does not exist. Creating it...</p>";
    
    $createCallsSql = "CREATE TABLE video_calls (
        id INT AUTO_INCREMENT PRIMARY KEY,
        caller_id INT NOT NULL,
        receiver_id INT NOT NULL,
        call_status ENUM('initiated', 'ringing', 'answered', 'ended', 'missed') DEFAULT 'initiated',
        call_started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        call_ended_at TIMESTAMP NULL,
        duration_seconds INT DEFAULT 0,
        call_room_id VARCHAR(100) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (caller_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    try {
        $db->query($createCallsSql);
        echo "<p style='color: green;'>✅ video_calls table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating video_calls table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ video_calls table exists</p>";
}

// Check if books table has QR code fields
$checkBooksSql = "SHOW COLUMNS FROM books LIKE 'qr_code'";
$qrFieldExists = $db->fetchOne($checkBooksSql);

if (!$qrFieldExists) {
    echo "<p style='color: orange;'>⚠️ QR code fields missing from books table. Adding them...</p>";
    
    try {
        $db->query("ALTER TABLE books ADD COLUMN qr_code VARCHAR(255) UNIQUE");
        $db->query("ALTER TABLE books ADD COLUMN barcode VARCHAR(50) UNIQUE");
        echo "<p style='color: green;'>✅ QR code fields added to books table!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error adding QR code fields: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ QR code fields exist in books table</p>";
}

echo "<h3>Database Check Complete!</h3>";
echo "<p><a href='4.messages.php'>Go to Messages</a> | <a href='0.0.php'>Go to Homepage</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3 {
    color: #2c3e50;
}

p {
    margin: 10px 0;
    padding: 10px;
    background-color: white;
    border-radius: 5px;
    border-left: 4px solid #ddd;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
    margin-right: 15px;
}

a:hover {
    text-decoration: underline;
}
</style>
=======
<?php
// Quick script to check if required tables exist and create them if needed
require_once 'config/database.php';

$db = new Database();

echo "<h2>Checking Database Tables</h2>";

// Check if user_status table exists
$checkTableSql = "SHOW TABLES LIKE 'user_status'";
$tableExists = $db->fetchOne($checkTableSql);

if (!$tableExists) {
    echo "<p style='color: orange;'>⚠️ user_status table does not exist. Creating it...</p>";
    
    $createTableSql = "CREATE TABLE user_status (
        user_id INT PRIMARY KEY,
        is_online BOOLEAN DEFAULT FALSE,
        last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status_message VARCHAR(255) DEFAULT 'Available',
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    try {
        $db->query($createTableSql);
        echo "<p style='color: green;'>✅ user_status table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating user_status table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ user_status table exists</p>";
}

// Check if conversations table exists
$checkConvSql = "SHOW TABLES LIKE 'conversations'";
$convExists = $db->fetchOne($checkConvSql);

if (!$convExists) {
    echo "<p style='color: orange;'>⚠️ conversations table does not exist. Creating it...</p>";
    
    $createConvSql = "CREATE TABLE conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user1_id INT NOT NULL,
        user2_id INT NOT NULL,
        last_message_id INT NULL,
        last_message_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user1_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (user2_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (last_message_id) REFERENCES messages(id) ON DELETE SET NULL,
        UNIQUE KEY unique_conversation (user1_id, user2_id)
    )";
    
    try {
        $db->query($createConvSql);
        echo "<p style='color: green;'>✅ conversations table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating conversations table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ conversations table exists</p>";
}

// Check if video_calls table exists
$checkCallsSql = "SHOW TABLES LIKE 'video_calls'";
$callsExists = $db->fetchOne($checkCallsSql);

if (!$callsExists) {
    echo "<p style='color: orange;'>⚠️ video_calls table does not exist. Creating it...</p>";
    
    $createCallsSql = "CREATE TABLE video_calls (
        id INT AUTO_INCREMENT PRIMARY KEY,
        caller_id INT NOT NULL,
        receiver_id INT NOT NULL,
        call_status ENUM('initiated', 'ringing', 'answered', 'ended', 'missed') DEFAULT 'initiated',
        call_started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        call_ended_at TIMESTAMP NULL,
        duration_seconds INT DEFAULT 0,
        call_room_id VARCHAR(100) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (caller_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    try {
        $db->query($createCallsSql);
        echo "<p style='color: green;'>✅ video_calls table created successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error creating video_calls table: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ video_calls table exists</p>";
}

// Check if books table has QR code fields
$checkBooksSql = "SHOW COLUMNS FROM books LIKE 'qr_code'";
$qrFieldExists = $db->fetchOne($checkBooksSql);

if (!$qrFieldExists) {
    echo "<p style='color: orange;'>⚠️ QR code fields missing from books table. Adding them...</p>";
    
    try {
        $db->query("ALTER TABLE books ADD COLUMN qr_code VARCHAR(255) UNIQUE");
        $db->query("ALTER TABLE books ADD COLUMN barcode VARCHAR(50) UNIQUE");
        echo "<p style='color: green;'>✅ QR code fields added to books table!</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Error adding QR code fields: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: green;'>✅ QR code fields exist in books table</p>";
}

echo "<h3>Database Check Complete!</h3>";
echo "<p><a href='4.messages.php'>Go to Messages</a> | <a href='0.0.php'>Go to Homepage</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3 {
    color: #2c3e50;
}

p {
    margin: 10px 0;
    padding: 10px;
    background-color: white;
    border-radius: 5px;
    border-left: 4px solid #ddd;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
    margin-right: 15px;
}

a:hover {
    text-decoration: underline;
}
</style>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
