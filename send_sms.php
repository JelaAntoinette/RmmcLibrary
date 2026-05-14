<?php
session_start();
if (!isset($_SESSION['fullname'])) {
    header("Location: 0.1.php");
    exit();
}
$role = strtolower($_SESSION['role'] ?? 'student');
$isAdmin = ($role === 'admin');
$backLink = $isAdmin ? 'admin.dashboard.php' : '1.userdashboard.php';
$roleLabel = $isAdmin ? 'Administrator' : 'Library Member';
$prefillPnum = htmlspecialchars($_GET['pnum'] ?? '', ENT_QUOTES);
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
        <h2>Library</h2>
        <p style="text-align:center; margin-bottom: 20px;">
            <?php echo $_SESSION['fullname']; ?><br><small><?php echo htmlspecialchars($roleLabel); ?></small>
        </p>
        <a href="<?php echo $backLink; ?>">← Back to Dashboard</a>
    </div>

    <!-- Main content -->
    <div class="main">
        <div class="sms-box">
            <h2>📩 Send SMS</h2>
            <form id="smsForm">
                <input type="text" id="pnum" name="pnum" value="<?= $prefillPnum ?>" placeholder="Enter phone number (e.g. 09171234567)" required>
                <textarea id="msg" name="msg" maxlength="160" placeholder="Enter message (max 160 characters)" required></textarea>
                <button type="submit" id="sendBtn">Send SMS</button>
            </form>
            <div class="status" id="status"></div>
        </div>
    </div>

<script>
document.getElementById('smsForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const phoneInput = document.getElementById('pnum').value.trim();
    const msg = document.getElementById('msg').value.trim();
    const statusDiv = document.getElementById('status');
    const sendBtn = document.getElementById('sendBtn');

    // Validate number: accept 09XXXXXXXXX or 63XXXXXXXXXX
    if (!/^(09\d{9}|63\d{10})$/.test(phoneInput)) {
        statusDiv.innerHTML = "⚠️ Invalid Philippine number format.";
        return;
    }

    // Convert local 09XXXXXXXXX to international 63XXXXXXXXXX
    let apiNumber = phoneInput.startsWith("0") ? "63" + phoneInput.slice(1) : phoneInput;

    sendBtn.disabled = true;
    sendBtn.textContent = "Sending...";
    statusDiv.innerHTML = "Please wait...";

    const rid = Date.now() + '-' + Math.random().toString(16).slice(2);
    const body = new URLSearchParams({ pnum: apiNumber, msg: msg, rid: rid });
    fetch('sendsms.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body
    })
        .then(response => response.json())
        .then(d => {
            if (d && d.success) {
                statusDiv.innerHTML = d.duplicate ? "✅ Duplicate ignored." : "✅ SMS sent successfully!";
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
