<<<<<<< HEAD
<?php
// Test QR code and barcode image URLs
require_once 'config/database.php';
require_once 'libs/qrcode.php';

$db = new Database();

// Get a sample book
$bookSql = "SELECT * FROM books LIMIT 1";
$book = $db->fetchOne($bookSql);

if (!$book) {
    echo "<p>No books found. Please add some books first.</p>";
    exit;
}

// Generate codes
$codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);

echo "<h2>Image URL Test</h2>";
echo "<h3>Book: " . htmlspecialchars($book['title']) . "</h3>";

echo "<h4>QR Code URL:</h4>";
echo "<p><a href='" . $codes['qr_code']['image_url'] . "' target='_blank'>" . $codes['qr_code']['image_url'] . "</a></p>";

echo "<h4>Barcode URL:</h4>";
echo "<p><a href='" . $codes['barcode_image'] . "' target='_blank'>" . $codes['barcode_image'] . "</a></p>";

echo "<h4>QR Code Image:</h4>";
echo "<img src='" . $codes['qr_code']['image_url'] . "' alt='QR Code' style='border: 2px solid #ccc; max-width: 300px;'>";

echo "<h4>Barcode Image:</h4>";
echo "<img src='" . $codes['barcode_image'] . "' alt='Barcode' style='border: 2px solid #ccc; max-width: 400px;'>";

echo "<h4>Test with different APIs:</h4>";

// Test alternative QR code API
$altQRUrl = "https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=" . urlencode($codes['qr_code']['data']);
echo "<h5>Google Charts QR Code:</h5>";
echo "<img src='" . $altQRUrl . "' alt='Google QR Code' style='border: 2px solid #ccc; max-width: 200px;'>";

// Test alternative barcode API
$altBarcodeUrl = "https://barcode.tec-it.com/barcode.ashx?data=" . urlencode($codes['barcode']) . "&code=Code128&dpi=96&databar=false&height=100&width=300";
echo "<h5>Alternative Barcode:</h5>";
echo "<img src='" . $altBarcodeUrl . "' alt='Alternative Barcode' style='border: 2px solid #ccc; max-width: 400px;'>";

echo "<h4>Raw Data:</h4>";
echo "<pre>" . print_r($codes, true) . "</pre>";

echo "<p><a href='3.list.php'>Go to Book List</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3, h4, h5 {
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
    font-size: 12px;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

img {
    margin: 10px 0;
}
</style>
=======
<?php
// Test QR code and barcode image URLs
require_once 'config/database.php';
require_once 'libs/qrcode.php';

$db = new Database();

// Get a sample book
$bookSql = "SELECT * FROM books LIMIT 1";
$book = $db->fetchOne($bookSql);

if (!$book) {
    echo "<p>No books found. Please add some books first.</p>";
    exit;
}

// Generate codes
$codes = QRCodeGenerator::generateBookCodes($book['id'], $book['isbn']);

echo "<h2>Image URL Test</h2>";
echo "<h3>Book: " . htmlspecialchars($book['title']) . "</h3>";

echo "<h4>QR Code URL:</h4>";
echo "<p><a href='" . $codes['qr_code']['image_url'] . "' target='_blank'>" . $codes['qr_code']['image_url'] . "</a></p>";

echo "<h4>Barcode URL:</h4>";
echo "<p><a href='" . $codes['barcode_image'] . "' target='_blank'>" . $codes['barcode_image'] . "</a></p>";

echo "<h4>QR Code Image:</h4>";
echo "<img src='" . $codes['qr_code']['image_url'] . "' alt='QR Code' style='border: 2px solid #ccc; max-width: 300px;'>";

echo "<h4>Barcode Image:</h4>";
echo "<img src='" . $codes['barcode_image'] . "' alt='Barcode' style='border: 2px solid #ccc; max-width: 400px;'>";

echo "<h4>Test with different APIs:</h4>";

// Test alternative QR code API
$altQRUrl = "https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=" . urlencode($codes['qr_code']['data']);
echo "<h5>Google Charts QR Code:</h5>";
echo "<img src='" . $altQRUrl . "' alt='Google QR Code' style='border: 2px solid #ccc; max-width: 200px;'>";

// Test alternative barcode API
$altBarcodeUrl = "https://barcode.tec-it.com/barcode.ashx?data=" . urlencode($codes['barcode']) . "&code=Code128&dpi=96&databar=false&height=100&width=300";
echo "<h5>Alternative Barcode:</h5>";
echo "<img src='" . $altBarcodeUrl . "' alt='Alternative Barcode' style='border: 2px solid #ccc; max-width: 400px;'>";

echo "<h4>Raw Data:</h4>";
echo "<pre>" . print_r($codes, true) . "</pre>";

echo "<p><a href='3.list.php'>Go to Book List</a></p>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f5f5f5;
}

h2, h3, h4, h5 {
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
    font-size: 12px;
}

a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

img {
    margin: 10px 0;
}
</style>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
