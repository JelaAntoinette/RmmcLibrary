<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Scanner - RMMC Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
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

        .nav-item:hover, .nav-item.active {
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

        /* Scanner Container */
        .scanner-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .scanner-header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .scanner-body {
            padding: 20px;
        }

        .scanner-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        /* Scanner Interface */
        .scanner-interface {
            text-align: center;
            margin-bottom: 20px;
        }

        #scanner-container {
            width: 100%;
            max-width: 500px;
            height: 300px;
            margin: 0 auto 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .scanner-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Manual Input */
        .manual-input {
            margin-top: 20px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
        }

        /* Results */
        .scan-results {
            margin-top: 20px;
        }

        .book-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .book-author {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .book-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status-available {
            background-color: #d4edda;
            color: var(--success-color);
        }

        .status-unavailable {
            background-color: #f8d7da;
            color: var(--danger-color);
        }

        .book-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .action-btn.borrow {
            background-color: var(--success-color);
            color: white;
        }

        .action-btn.return {
            background-color: var(--warning-color);
            color: white;
        }

        .action-btn.info {
            background-color: var(--primary-color);
            color: white;
        }

        .action-btn:hover {
            opacity: 0.9;
        }

        /* Status Messages */
        .status-message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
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
                padding: 10px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px 0;
            }
            
            .nav-item {
                padding: 10px 15px;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .scanner-container {
                width: 100%;
            }
            
            #scanner-container {
                height: 250px;
            }
            
            .scanner-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .input-group {
                flex-direction: column;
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
                        <div class="user-name"><?= htmlspecialchars($user['fullname']) ?></div>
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
                <a href="4.messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>
                <a href="barcode_scanner.php" class="nav-item active">
                    <i class="fas fa-qrcode"></i> Barcode Scanner
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">BARCODE SCANNER</h2>

            <!-- Scanner Container -->
            <div class="scanner-container">
                <div class="scanner-header">
                    <h2><i class="fas fa-qrcode"></i> Book Scanner</h2>
                    <p>Scan book barcodes or QR codes to manage library items</p>
                </div>
                
                <div class="scanner-body">
                    <!-- Scanner Interface -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-camera"></i>
                            Scanner Interface
                        </h3>
                        
                        <div class="scanner-interface">
                            <div id="scanner-container"></div>
                            
                            <div class="scanner-controls">
                                <button class="btn btn-primary" id="startScanner">
                                    <i class="fas fa-play"></i> Start Scanner
                                </button>
                                <button class="btn btn-danger" id="stopScanner" disabled>
                                    <i class="fas fa-stop"></i> Stop Scanner
                                </button>
                                <button class="btn btn-success" id="switchCamera">
                                    <i class="fas fa-sync"></i> Switch Camera
                                </button>
                            </div>
                            
                            <div id="scannerStatus" class="status-message" style="display: none;"></div>
                        </div>
                    </div>

                    <!-- Manual Input -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-keyboard"></i>
                            Manual Input
                        </h3>
                        
                        <div class="manual-input">
                            <div class="input-group">
                                <input type="text" class="form-input" id="manualBarcode" placeholder="Enter barcode or QR code data">
                                <button class="btn btn-primary" id="manualScan">
                                    <i class="fas fa-search"></i> Lookup Book
                                </button>
                            </div>
                            <p style="color: #6c757d; font-size: 0.9rem;">
                                You can manually enter barcode numbers, ISBN, or QR code data
                            </p>
                        </div>
                    </div>

                    <!-- Scan Results -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-search"></i>
                            Scan Results
                        </h3>
                        
                        <div id="scanResults" class="scan-results">
                            <div style="text-align: center; color: #6c757d; padding: 40px;">
                                <i class="fas fa-qrcode" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                                <p>Scan a book barcode or QR code to see results here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let scannerActive = false;
        let currentCamera = 'environment'; // 'environment' for back camera, 'user' for front camera

        // Initialize scanner
        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
        });

        function initializeScanner() {
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const switchBtn = document.getElementById('switchCamera');
            const manualScanBtn = document.getElementById('manualScan');
            const manualInput = document.getElementById('manualBarcode');

            startBtn.addEventListener('click', startScanner);
            stopBtn.addEventListener('click', stopScanner);
            switchBtn.addEventListener('click', switchCamera);
            manualScanBtn.addEventListener('click', manualScan);
            manualInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    manualScan();
                }
            });
        }

        function startScanner() {
            if (scannerActive) return;

            const scannerContainer = document.getElementById('scanner-container');
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const statusDiv = document.getElementById('scannerStatus');

            // Clear previous scanner
            scannerContainer.innerHTML = '';

            // Show status
            showStatus('Initializing scanner...', 'info');

            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: scannerContainer,
                    constraints: {
                        width: 500,
                        height: 300,
                        facingMode: currentCamera
                    }
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "codabar_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "i2of5_reader"
                    ]
                },
                locate: true,
                locator: {
                    patchSize: "medium",
                    halfSample: true
                }
            }, function(err) {
                if (err) {
                    console.error('Scanner initialization error:', err);
                    showStatus('Failed to initialize scanner: ' + err.message, 'error');
                    return;
                }

                Quagga.start();
                scannerActive = true;
                startBtn.disabled = true;
                stopBtn.disabled = false;
                showStatus('Scanner is active. Point camera at a barcode or QR code.', 'success');

                // Listen for successful scans
                Quagga.onDetected(function(data) {
                    const code = data.codeResult.code;
                    console.log('Barcode detected:', code);
                    scanBook(code);
                });
            });
        }

        function stopScanner() {
            if (!scannerActive) return;

            Quagga.stop();
            scannerActive = false;
            
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const scannerContainer = document.getElementById('scanner-container');
            
            startBtn.disabled = false;
            stopBtn.disabled = true;
            scannerContainer.innerHTML = '';
            
            showStatus('Scanner stopped.', 'info');
        }

        function switchCamera() {
            if (scannerActive) {
                stopScanner();
                setTimeout(() => {
                    currentCamera = currentCamera === 'environment' ? 'user' : 'environment';
                    startScanner();
                }, 500);
            } else {
                currentCamera = currentCamera === 'environment' ? 'user' : 'environment';
                showStatus(`Camera switched to ${currentCamera === 'environment' ? 'back' : 'front'} camera.`, 'info');
            }
        }

        function manualScan() {
            const manualInput = document.getElementById('manualBarcode');
            const code = manualInput.value.trim();
            
            if (!code) {
                showStatus('Please enter a barcode or QR code.', 'error');
                return;
            }
            
            scanBook(code);
            manualInput.value = '';
        }

        function scanBook(code) {
            showStatus('Looking up book...', 'info');
            
            // Try different methods to find the book
            const methods = [
                { type: 'qr_data', data: code },
                { type: 'barcode', data: code },
                { type: 'isbn', data: code }
            ];
            
            let methodIndex = 0;
            
            function tryNextMethod() {
                if (methodIndex >= methods.length) {
                    showStatus('Book not found. Please check the barcode or QR code.', 'error');
                    return;
                }
                
                const method = methods[methodIndex];
                let url = '';
                
                switch (method.type) {
                    case 'qr_data':
                        url = `api/qrcode.php?action=get_book_by_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                    case 'barcode':
                        url = `api/qrcode.php?action=scan_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                    case 'isbn':
                        url = `api/qrcode.php?action=scan_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                }
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            displayBookResult(data.book, data.status);
                            showStatus('Book found successfully!', 'success');
                        } else {
                            methodIndex++;
                            tryNextMethod();
                        }
                    })
                    .catch(error => {
                        console.error('Error scanning book:', error);
                        methodIndex++;
                        tryNextMethod();
                    });
            }
            
            tryNextMethod();
        }

        function displayBookResult(book, status) {
            const resultsDiv = document.getElementById('scanResults');
            
            const isAvailable = status && status.available_copies > 0;
            const statusClass = isAvailable ? 'status-available' : 'status-unavailable';
            const statusText = isAvailable ? 'Available' : 'Unavailable';
            
            resultsDiv.innerHTML = `
                <div class="book-card">
                    <div class="book-title">${book.title}</div>
                    <div class="book-author">by ${book.author}</div>
                    <div style="margin-bottom: 10px;">
                        <strong>ISBN:</strong> ${book.isbn || 'N/A'}<br>
                        <strong>Publisher:</strong> ${book.publisher || 'N/A'}<br>
                        <strong>Year:</strong> ${book.publication_year || 'N/A'}<br>
                        <strong>Category:</strong> ${book.category || 'N/A'}<br>
                        <strong>Location:</strong> ${book.location || 'N/A'}
                    </div>
                    <div style="margin-bottom: 15px;">
                        <span class="book-status ${statusClass}">${statusText}</span>
                        ${status ? `<br><small>Available: ${status.available_copies}/${status.total_copies} copies</small>` : ''}
                    </div>
                    <div class="book-actions">
                        <button class="action-btn info" onclick="showBookDetails(${book.id})">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                        ${isAvailable ? `
                            <button class="action-btn borrow" onclick="borrowBook(${book.id})">
                                <i class="fas fa-book"></i> Borrow
                            </button>
                        ` : ''}
                        <button class="action-btn return" onclick="returnBook(${book.id})">
                            <i class="fas fa-undo"></i> Return
                        </button>
                    </div>
                </div>
            `;
        }

        function showBookDetails(bookId) {
            // Redirect to book details page or show modal
            window.open(`3.list.php?book_id=${bookId}`, '_blank');
        }

        function borrowBook(bookId) {
            // Implement book borrowing logic
            showStatus('Borrowing book...', 'info');
            
            // This would typically make an API call to borrow the book
            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'borrow',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showStatus('Book borrowed successfully!', 'success');
                    // Refresh the book status
                    setTimeout(() => {
                        const manualInput = document.getElementById('manualBarcode');
                        if (manualInput.value) {
                            manualScan();
                        }
                    }, 1000);
                } else {
                    showStatus('Failed to borrow book: ' + (data.error || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error borrowing book:', error);
                showStatus('Failed to borrow book. Please try again.', 'error');
            });
        }

        function returnBook(bookId) {
            // Implement book return logic
            showStatus('Returning book...', 'info');
            
            // This would typically make an API call to return the book
            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'return',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showStatus('Book returned successfully!', 'success');
                    // Refresh the book status
                    setTimeout(() => {
                        const manualInput = document.getElementById('manualBarcode');
                        if (manualInput.value) {
                            manualScan();
                        }
                    }, 1000);
                } else {
                    showStatus('Failed to return book: ' + (data.error || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error returning book:', error);
                showStatus('Failed to return book. Please try again.', 'error');
            });
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('scannerStatus');
            statusDiv.textContent = message;
            statusDiv.className = `status-message status-${type}`;
            statusDiv.style.display = 'block';
            
            // Auto-hide after 5 seconds for success/info messages
            if (type === 'success' || type === 'info') {
                setTimeout(() => {
                    statusDiv.style.display = 'none';
                }, 5000);
            }
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (scannerActive) {
                Quagga.stop();
            }
        });
    </script>
</body>
</html>
=======
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Scanner - RMMC Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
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

        .nav-item:hover, .nav-item.active {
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

        /* Scanner Container */
        .scanner-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .scanner-header {
            background-color: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .scanner-body {
            padding: 20px;
        }

        .scanner-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        /* Scanner Interface */
        .scanner-interface {
            text-align: center;
            margin-bottom: 20px;
        }

        #scanner-container {
            width: 100%;
            max-width: 500px;
            height: 300px;
            margin: 0 auto 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .scanner-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        /* Manual Input */
        .manual-input {
            margin-top: 20px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(44, 62, 80, 0.2);
        }

        /* Results */
        .scan-results {
            margin-top: 20px;
        }

        .book-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .book-author {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .book-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status-available {
            background-color: #d4edda;
            color: var(--success-color);
        }

        .status-unavailable {
            background-color: #f8d7da;
            color: var(--danger-color);
        }

        .book-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .action-btn.borrow {
            background-color: var(--success-color);
            color: white;
        }

        .action-btn.return {
            background-color: var(--warning-color);
            color: white;
        }

        .action-btn.info {
            background-color: var(--primary-color);
            color: white;
        }

        .action-btn:hover {
            opacity: 0.9;
        }

        /* Status Messages */
        .status-message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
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
                padding: 10px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px 0;
            }
            
            .nav-item {
                padding: 10px 15px;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .scanner-container {
                width: 100%;
            }
            
            #scanner-container {
                height: 250px;
            }
            
            .scanner-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .input-group {
                flex-direction: column;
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
                        <div class="user-name"><?= htmlspecialchars($user['fullname']) ?></div>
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
                <a href="4.messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>
                <a href="barcode_scanner.php" class="nav-item active">
                    <i class="fas fa-qrcode"></i> Barcode Scanner
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">BARCODE SCANNER</h2>

            <!-- Scanner Container -->
            <div class="scanner-container">
                <div class="scanner-header">
                    <h2><i class="fas fa-qrcode"></i> Book Scanner</h2>
                    <p>Scan book barcodes or QR codes to manage library items</p>
                </div>
                
                <div class="scanner-body">
                    <!-- Scanner Interface -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-camera"></i>
                            Scanner Interface
                        </h3>
                        
                        <div class="scanner-interface">
                            <div id="scanner-container"></div>
                            
                            <div class="scanner-controls">
                                <button class="btn btn-primary" id="startScanner">
                                    <i class="fas fa-play"></i> Start Scanner
                                </button>
                                <button class="btn btn-danger" id="stopScanner" disabled>
                                    <i class="fas fa-stop"></i> Stop Scanner
                                </button>
                                <button class="btn btn-success" id="switchCamera">
                                    <i class="fas fa-sync"></i> Switch Camera
                                </button>
                            </div>
                            
                            <div id="scannerStatus" class="status-message" style="display: none;"></div>
                        </div>
                    </div>

                    <!-- Manual Input -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-keyboard"></i>
                            Manual Input
                        </h3>
                        
                        <div class="manual-input">
                            <div class="input-group">
                                <input type="text" class="form-input" id="manualBarcode" placeholder="Enter barcode or QR code data">
                                <button class="btn btn-primary" id="manualScan">
                                    <i class="fas fa-search"></i> Lookup Book
                                </button>
                            </div>
                            <p style="color: #6c757d; font-size: 0.9rem;">
                                You can manually enter barcode numbers, ISBN, or QR code data
                            </p>
                        </div>
                    </div>

                    <!-- Scan Results -->
                    <div class="scanner-section">
                        <h3 class="section-title">
                            <i class="fas fa-search"></i>
                            Scan Results
                        </h3>
                        
                        <div id="scanResults" class="scan-results">
                            <div style="text-align: center; color: #6c757d; padding: 40px;">
                                <i class="fas fa-qrcode" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                                <p>Scan a book barcode or QR code to see results here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let scannerActive = false;
        let currentCamera = 'environment'; // 'environment' for back camera, 'user' for front camera

        // Initialize scanner
        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
        });

        function initializeScanner() {
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const switchBtn = document.getElementById('switchCamera');
            const manualScanBtn = document.getElementById('manualScan');
            const manualInput = document.getElementById('manualBarcode');

            startBtn.addEventListener('click', startScanner);
            stopBtn.addEventListener('click', stopScanner);
            switchBtn.addEventListener('click', switchCamera);
            manualScanBtn.addEventListener('click', manualScan);
            manualInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    manualScan();
                }
            });
        }

        function startScanner() {
            if (scannerActive) return;

            const scannerContainer = document.getElementById('scanner-container');
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const statusDiv = document.getElementById('scannerStatus');

            // Clear previous scanner
            scannerContainer.innerHTML = '';

            // Show status
            showStatus('Initializing scanner...', 'info');

            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: scannerContainer,
                    constraints: {
                        width: 500,
                        height: 300,
                        facingMode: currentCamera
                    }
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "codabar_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "i2of5_reader"
                    ]
                },
                locate: true,
                locator: {
                    patchSize: "medium",
                    halfSample: true
                }
            }, function(err) {
                if (err) {
                    console.error('Scanner initialization error:', err);
                    showStatus('Failed to initialize scanner: ' + err.message, 'error');
                    return;
                }

                Quagga.start();
                scannerActive = true;
                startBtn.disabled = true;
                stopBtn.disabled = false;
                showStatus('Scanner is active. Point camera at a barcode or QR code.', 'success');

                // Listen for successful scans
                Quagga.onDetected(function(data) {
                    const code = data.codeResult.code;
                    console.log('Barcode detected:', code);
                    scanBook(code);
                });
            });
        }

        function stopScanner() {
            if (!scannerActive) return;

            Quagga.stop();
            scannerActive = false;
            
            const startBtn = document.getElementById('startScanner');
            const stopBtn = document.getElementById('stopScanner');
            const scannerContainer = document.getElementById('scanner-container');
            
            startBtn.disabled = false;
            stopBtn.disabled = true;
            scannerContainer.innerHTML = '';
            
            showStatus('Scanner stopped.', 'info');
        }

        function switchCamera() {
            if (scannerActive) {
                stopScanner();
                setTimeout(() => {
                    currentCamera = currentCamera === 'environment' ? 'user' : 'environment';
                    startScanner();
                }, 500);
            } else {
                currentCamera = currentCamera === 'environment' ? 'user' : 'environment';
                showStatus(`Camera switched to ${currentCamera === 'environment' ? 'back' : 'front'} camera.`, 'info');
            }
        }

        function manualScan() {
            const manualInput = document.getElementById('manualBarcode');
            const code = manualInput.value.trim();
            
            if (!code) {
                showStatus('Please enter a barcode or QR code.', 'error');
                return;
            }
            
            scanBook(code);
            manualInput.value = '';
        }

        function scanBook(code) {
            showStatus('Looking up book...', 'info');
            
            // Try different methods to find the book
            const methods = [
                { type: 'qr_data', data: code },
                { type: 'barcode', data: code },
                { type: 'isbn', data: code }
            ];
            
            let methodIndex = 0;
            
            function tryNextMethod() {
                if (methodIndex >= methods.length) {
                    showStatus('Book not found. Please check the barcode or QR code.', 'error');
                    return;
                }
                
                const method = methods[methodIndex];
                let url = '';
                
                switch (method.type) {
                    case 'qr_data':
                        url = `api/qrcode.php?action=get_book_by_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                    case 'barcode':
                        url = `api/qrcode.php?action=scan_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                    case 'isbn':
                        url = `api/qrcode.php?action=scan_qr&qr_data=${encodeURIComponent(code)}`;
                        break;
                }
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            displayBookResult(data.book, data.status);
                            showStatus('Book found successfully!', 'success');
                        } else {
                            methodIndex++;
                            tryNextMethod();
                        }
                    })
                    .catch(error => {
                        console.error('Error scanning book:', error);
                        methodIndex++;
                        tryNextMethod();
                    });
            }
            
            tryNextMethod();
        }

        function displayBookResult(book, status) {
            const resultsDiv = document.getElementById('scanResults');
            
            const isAvailable = status && status.available_copies > 0;
            const statusClass = isAvailable ? 'status-available' : 'status-unavailable';
            const statusText = isAvailable ? 'Available' : 'Unavailable';
            
            resultsDiv.innerHTML = `
                <div class="book-card">
                    <div class="book-title">${book.title}</div>
                    <div class="book-author">by ${book.author}</div>
                    <div style="margin-bottom: 10px;">
                        <strong>ISBN:</strong> ${book.isbn || 'N/A'}<br>
                        <strong>Publisher:</strong> ${book.publisher || 'N/A'}<br>
                        <strong>Year:</strong> ${book.publication_year || 'N/A'}<br>
                        <strong>Category:</strong> ${book.category || 'N/A'}<br>
                        <strong>Location:</strong> ${book.location || 'N/A'}
                    </div>
                    <div style="margin-bottom: 15px;">
                        <span class="book-status ${statusClass}">${statusText}</span>
                        ${status ? `<br><small>Available: ${status.available_copies}/${status.total_copies} copies</small>` : ''}
                    </div>
                    <div class="book-actions">
                        <button class="action-btn info" onclick="showBookDetails(${book.id})">
                            <i class="fas fa-info-circle"></i> Details
                        </button>
                        ${isAvailable ? `
                            <button class="action-btn borrow" onclick="borrowBook(${book.id})">
                                <i class="fas fa-book"></i> Borrow
                            </button>
                        ` : ''}
                        <button class="action-btn return" onclick="returnBook(${book.id})">
                            <i class="fas fa-undo"></i> Return
                        </button>
                    </div>
                </div>
            `;
        }

        function showBookDetails(bookId) {
            // Redirect to book details page or show modal
            window.open(`3.list.php?book_id=${bookId}`, '_blank');
        }

        function borrowBook(bookId) {
            // Implement book borrowing logic
            showStatus('Borrowing book...', 'info');
            
            // This would typically make an API call to borrow the book
            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'borrow',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showStatus('Book borrowed successfully!', 'success');
                    // Refresh the book status
                    setTimeout(() => {
                        const manualInput = document.getElementById('manualBarcode');
                        if (manualInput.value) {
                            manualScan();
                        }
                    }, 1000);
                } else {
                    showStatus('Failed to borrow book: ' + (data.error || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error borrowing book:', error);
                showStatus('Failed to borrow book. Please try again.', 'error');
            });
        }

        function returnBook(bookId) {
            // Implement book return logic
            showStatus('Returning book...', 'info');
            
            // This would typically make an API call to return the book
            fetch('api/borrow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'return',
                    book_id: bookId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showStatus('Book returned successfully!', 'success');
                    // Refresh the book status
                    setTimeout(() => {
                        const manualInput = document.getElementById('manualBarcode');
                        if (manualInput.value) {
                            manualScan();
                        }
                    }, 1000);
                } else {
                    showStatus('Failed to return book: ' + (data.error || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Error returning book:', error);
                showStatus('Failed to return book. Please try again.', 'error');
            });
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('scannerStatus');
            statusDiv.textContent = message;
            statusDiv.className = `status-message status-${type}`;
            statusDiv.style.display = 'block';
            
            // Auto-hide after 5 seconds for success/info messages
            if (type === 'success' || type === 'info') {
                setTimeout(() => {
                    statusDiv.style.display = 'none';
                }, 5000);
            }
        }

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (scannerActive) {
                Quagga.stop();
            }
        });
    </script>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
