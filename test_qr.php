<<<<<<< HEAD
<?php
// Test script for QR code generation
require_once 'config/database.php';
require_once 'libs/qrcode.php';

echo "<h2>QR Code Generation Test</h2>";

$db = new Database();

// Get a sample book
$bookSql = "SELECT * FROM books LIMIT 1";
$book = $db->fetchOne($bookSql);

if (!$book) {
    echo "<p style='color: red;'>No books found in database. Please add some books first.</p>";
    exit;
}

echo "<h3>Testing with book: " . htmlspecialchars($book['title']) . "</h3>";
echo "<p>Book ID: " . $book['id'] . "</p>";
echo "<p>ISBN: " . ($book['isbn'] ?: 'N/A') . "</p>";

try {
    // Test QR code generation
    $codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);
    
    echo "<h4>Generated Codes:</h4>";
    echo "<pre>" . print_r($codes, true) . "</pre>";
    
    // Test database update
    $updateSql = "UPDATE books SET qr_code = ?, barcode = ? WHERE id = ?";
    $result = $db->query($updateSql, [$codes['qr_code']['data'], $codes['barcode'], $book['id']]);
    
    if ($result !== false) {
        echo "<p style='color: green;'>✅ Database update successful!</p>";
        
        // Verify the update
        $verifySql = "SELECT qr_code, barcode FROM books WHERE id = ?";
        $updatedBook = $db->fetchOne($verifySql, [$book['id']]);
        
        echo "<h4>Updated Book Data:</h4>";
        echo "<p>QR Code: " . ($updatedBook['qr_code'] ?: 'NULL') . "</p>";
        echo "<p>Barcode: " . ($updatedBook['barcode'] ?: 'NULL') . "</p>";
        
        // Display QR code image
        echo "<h4>QR Code Image:</h4>";
        echo "<img src='" . $codes['qr_code']['image_url'] . "' alt='QR Code' style='border: 1px solid #ccc;'>";
        
        echo "<h4>Barcode Image:</h4>";
        echo "<img src='" . $codes['barcode_image'] . "' alt='Barcode' style='border: 1px solid #ccc;'>";
        
    } else {
        echo "<p style='color: red;'>❌ Database update failed!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Complete</h3>";
echo "<p><a href='3.list.php'>Go to Book List</a> | <a href='0.0.php'>Go to Homepage</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3, h4 {
    color: #2c3e50;
}

p {
    margin: 10px 0;
    padding: 10px;
    background-color: white;
    border-radius: 5px;
}

pre {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    overflow-x: auto;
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
// Test script for QR code generation
require_once 'config/database.php';
require_once 'libs/qrcode.php';

echo "<h2>QR Code Generation Test</h2>";

$db = new Database();

// Get a sample book
$bookSql = "SELECT * FROM books LIMIT 1";
$book = $db->fetchOne($bookSql);

if (!$book) {
    echo "<p style='color: red;'>No books found in database. Please add some books first.</p>";
    exit;
}

echo "<h3>Testing with book: " . htmlspecialchars($book['title']) . "</h3>";
echo "<p>Book ID: " . $book['id'] . "</p>";
echo "<p>ISBN: " . ($book['isbn'] ?: 'N/A') . "</p>";

try {
    // Test QR code generation
    $codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);
    
    echo "<h4>Generated Codes:</h4>";
    echo "<pre>" . print_r($codes, true) . "</pre>";
    
    // Test database update
    $updateSql = "UPDATE books SET qr_code = ?, barcode = ? WHERE id = ?";
    $result = $db->query($updateSql, [$codes['qr_code']['data'], $codes['barcode'], $book['id']]);
    
    if ($result !== false) {
        echo "<p style='color: green;'>✅ Database update successful!</p>";
        
        // Verify the update
        $verifySql = "SELECT qr_code, barcode FROM books WHERE id = ?";
        $updatedBook = $db->fetchOne($verifySql, [$book['id']]);
        
        echo "<h4>Updated Book Data:</h4>";
        echo "<p>QR Code: " . ($updatedBook['qr_code'] ?: 'NULL') . "</p>";
        echo "<p>Barcode: " . ($updatedBook['barcode'] ?: 'NULL') . "</p>";
        
        // Display QR code image
        echo "<h4>QR Code Image:</h4>";
        echo "<img src='" . $codes['qr_code']['image_url'] . "' alt='QR Code' style='border: 1px solid #ccc;'>";
        
        echo "<h4>Barcode Image:</h4>";
        echo "<img src='" . $codes['barcode_image'] . "' alt='Barcode' style='border: 1px solid #ccc;'>";
        
    } else {
        echo "<p style='color: red;'>❌ Database update failed!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Complete</h3>";
echo "<p><a href='3.list.php'>Go to Book List</a> | <a href='0.0.php'>Go to Homepage</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3, h4 {
    color: #2c3e50;
}

p {
    margin: 10px 0;
    padding: 10px;
    background-color: white;
    border-radius: 5px;
}

pre {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    overflow-x: auto;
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
