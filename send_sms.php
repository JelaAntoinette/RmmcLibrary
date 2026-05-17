<<<<<<< HEAD
<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: 0.1.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send SMS - Library Management System</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: #1f2937;
            height: 100vh;
            padding: 20px;
            color: #fff;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }
        .sidebar h2 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            text-decoration: none;
            color: #fff;
            background-color: #374151;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background-color: #2563eb;
        }

        /* Main content */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .sms-box {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }
        .sms-box h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
        }
        textarea {
            height: 100px;
            resize: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #006400;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }
        button:disabled {
            background-color: gray;
        }
        .status {
            text-align: center;
            margin-top: 12px;
            color: #333;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2> Library</h2>
        <p style="text-align:center; margin-bottom: 20px;"><?php echo $_SESSION['fullname']; ?><br><small>Library Member</small></p>
        <a href="1.userdashboard.php">← Back to Dashboard</a>
    </div>

    <!-- Main content -->
    <div class="main">
        <div class="sms-box">
            <h2>📩 Send SMS</h2>
            <form id="smsForm">
                <input type="text" id="pnum" name="pnum" placeholder="Enter phone number (e.g. 09171234567)" required>
                <textarea id="msg" name="msg" maxlength="160" placeholder="Enter message (max 160 characters)" required></textarea>
                <button type="submit" id="sendBtn">Send SMS</button>
            </form>
            <div class="status" id="status"></div>
        </div>
    </div>

<script>
document.getElementById('smsForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const phone = document.getElementById('pnum').value;
    const msg = document.getElementById('msg').value;
    const statusDiv = document.getElementById('status');
    const sendBtn = document.getElementById('sendBtn');

    if (!/^09\\d{9}$/.test(phone)) {
        statusDiv.innerHTML = "⚠️ Invalid Philippine number format.";
        return;
    }

    sendBtn.disabled = true;
    sendBtn.textContent = "Sending...";
    statusDiv.innerHTML = "Please wait...";

    fetch(`sendsms.php?pnum=${encodeURIComponent(phone)}&msg=${encodeURIComponent(msg)}`)
        .then(response => response.text())
        .then(data => {
            if (data.includes("successful")) {
                statusDiv.innerHTML = "✅ SMS sent successfully!";
                document.getElementById('smsForm').reset();
            } else {
                statusDiv.innerHTML = "❌ Failed to send SMS. Please try again.";
            }
            sendBtn.disabled = false;
            sendBtn.textContent = "Send SMS";
        })
        .catch(() => {
            statusDiv.innerHTML = "⚠️ Network error.";
            sendBtn.disabled = false;
            sendBtn.textContent = "Send SMS";
        });
});
</script>

</body>
</html>
=======
<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: 0.1.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send SMS - Library Management System</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background-color: #1f2937;
            height: 100vh;
            padding: 20px;
            color: #fff;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }
        .sidebar h2 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            text-decoration: none;
            color: #fff;
            background-color: #374151;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background-color: #2563eb;
        }

        /* Main content */
        .main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .sms-box {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }
        .sms-box h2 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 20px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
        }
        textarea {
            height: 100px;
            resize: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #006400;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
        }
        button:disabled {
            background-color: gray;
        }
        .status {
            text-align: center;
            margin-top: 12px;
            color: #333;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2> Library</h2>
        <p style="text-align:center; margin-bottom: 20px;"><?php echo $_SESSION['fullname']; ?><br><small>Library Member</small></p>
        <a href="1.userdashboard.php">← Back to Dashboard</a>
    </div>

    <!-- Main content -->
    <div class="main">
        <div class="sms-box">
            <h2>📩 Send SMS</h2>
            <form id="smsForm">
                <input type="text" id="pnum" name="pnum" placeholder="Enter phone number (e.g. 09171234567)" required>
                <textarea id="msg" name="msg" maxlength="160" placeholder="Enter message (max 160 characters)" required></textarea>
                <button type="submit" id="sendBtn">Send SMS</button>
            </form>
            <div class="status" id="status"></div>
        </div>
    </div>

<script>
document.getElementById('smsForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const phone = document.getElementById('pnum').value;
    const msg = document.getElementById('msg').value;
    const statusDiv = document.getElementById('status');
    const sendBtn = document.getElementById('sendBtn');

    if (!/^09\\d{9}$/.test(phone)) {
        statusDiv.innerHTML = "⚠️ Invalid Philippine number format.";
        return;
    }

    sendBtn.disabled = true;
    sendBtn.textContent = "Sending...";
    statusDiv.innerHTML = "Please wait...";

    fetch(`sendsms.php?pnum=${encodeURIComponent(phone)}&msg=${encodeURIComponent(msg)}`)
        .then(response => response.text())
        .then(data => {
            if (data.includes("successful")) {
                statusDiv.innerHTML = "✅ SMS sent successfully!";
                document.getElementById('smsForm').reset();
            } else {
                statusDiv.innerHTML = "❌ Failed to send SMS. Please try again.";
            }
            sendBtn.disabled = false;
            sendBtn.textContent = "Send SMS";
        })
        .catch(() => {
            statusDiv.innerHTML = "⚠️ Network error.";
            sendBtn.disabled = false;
            sendBtn.textContent = "Send SMS";
        });
});
</script>

</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
