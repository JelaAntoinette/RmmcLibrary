<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: 0.1.php');
    exit();
}

$roomId = $_GET['room'] ?? '';
if (empty($roomId)) {
    header('Location: 4.messages.php');
    exit();
}

$db = new Database();
$userId = $_SESSION['user_id'];

// Verify room exists and user has access
$roomSql = "SELECT vc.*, 
            caller.fullname as caller_name,
            receiver.fullname as receiver_name
            FROM video_calls vc
            JOIN users caller ON vc.caller_id = caller.id
            JOIN users receiver ON vc.receiver_id = receiver.id
            WHERE vc.call_room_id = ? AND (vc.caller_id = ? OR vc.receiver_id = ?)";
$call = $db->fetchOne($roomSql, [$roomId, $userId, $userId]);

if (!$call) {
    header('Location: 4.messages.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Call - RMMC Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--light-text);
            height: 100vh;
            overflow: hidden;
        }

        .video-call-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative;
        }

        .call-header {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .call-info {
            display: flex;
            align-items: center;
        }

        .call-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }

        .call-details h3 {
            margin-bottom: 5px;
        }

        .call-status {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .call-timer {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--success-color);
        }

        .video-container {
            flex: 1;
            display: flex;
            position: relative;
            background: #000;
        }

        .video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            height: 100%;
            gap: 2px;
        }

        .video-feed {
            position: relative;
            background: #1a1a1a;
            overflow: hidden;
        }

        .video-feed video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }

        .video-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 25px;
            border-radius: 50px;
            z-index: 10;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: #555;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s;
        }

        .control-btn:hover {
            transform: scale(1.1);
        }

        .control-btn.active {
            background: var(--success-color);
        }

        .control-btn.muted {
            background: var(--danger-color);
        }

        .control-btn.end-call {
            background: var(--danger-color);
        }

        .control-btn.end-call:hover {
            background: #c82333;
        }

        .call-notification {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            z-index: 20;
        }

        .call-notification h3 {
            margin-bottom: 15px;
            color: var(--warning-color);
        }

        .call-notification .btn {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            margin: 0 10px;
            font-size: 1rem;
        }

        .call-notification .btn.decline {
            background: var(--danger-color);
        }

        .call-notification .btn:hover {
            opacity: 0.9;
        }

        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .participants-list {
            position: absolute;
            top: 80px;
            right: 20px;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px;
            border-radius: 10px;
            min-width: 200px;
            z-index: 10;
        }

        .participant {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .participant-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
        }

        .participant-name {
            font-size: 0.9rem;
        }

        .participant-status {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .video-grid {
                grid-template-columns: 1fr;
                grid-template-rows: 1fr 1fr;
            }

            .video-controls {
                bottom: 10px;
                padding: 10px 15px;
            }

            .control-btn {
                width: 45px;
                height: 45px;
                font-size: 16px;
            }

            .call-header {
                padding: 10px 15px;
            }

            .call-timer {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="video-call-container">
        <!-- Call Header -->
        <div class="call-header">
            <div class="call-info">
                <div class="call-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="call-details">
                    <h3 id="callerName"><?= htmlspecialchars($call['caller_name']) ?></h3>
                    <div class="call-status" id="callStatus">Connecting...</div>
                </div>
            </div>
            <div class="call-timer" id="callTimer">00:00</div>
        </div>

        <!-- Video Container -->
        <div class="video-container">
            <div class="video-grid">
                <div class="video-feed">
                    <video id="localVideo" autoplay playsinline muted></video>
                    <div class="video-label">You</div>
                </div>
                <div class="video-feed">
                    <video id="remoteVideo" autoplay playsinline></video>
                    <div class="video-label" id="remoteLabel"><?= htmlspecialchars($call['receiver_name']) ?></div>
                </div>
            </div>

            <!-- Participants List -->
            <div class="participants-list" id="participantsList">
                <h4>Participants</h4>
                <div class="participant">
                    <div class="participant-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="participant-name"><?= htmlspecialchars($call['caller_name']) ?></div>
                        <div class="participant-status">You</div>
                    </div>
                </div>
                <div class="participant">
                    <div class="participant-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="participant-name"><?= htmlspecialchars($call['receiver_name']) ?></div>
                        <div class="participant-status" id="remoteStatus">Connecting...</div>
                    </div>
                </div>
            </div>

            <!-- Video Controls -->
            <div class="video-controls">
                <button class="control-btn" id="toggleVideo" title="Toggle Video">
                    <i class="fas fa-video"></i>
                </button>
                <button class="control-btn" id="toggleAudio" title="Toggle Audio">
                    <i class="fas fa-microphone"></i>
                </button>
                <button class="control-btn" id="toggleChat" title="Toggle Chat">
                    <i class="fas fa-comment"></i>
                </button>
                <button class="control-btn end-call" id="endCall" title="End Call">
                    <i class="fas fa-phone"></i>
                </button>
            </div>
        </div>

        <!-- Call Notifications -->
        <div class="call-notification" id="callNotification" style="display: none;">
            <div class="loading-spinner"></div>
            <h3 id="notificationTitle">Connecting...</h3>
            <p id="notificationMessage">Please wait while we connect you to the call.</p>
            <div id="notificationButtons" style="display: none;">
                <button class="btn" id="acceptCall">Accept</button>
                <button class="btn decline" id="declineCall">Decline</button>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let localStream = null;
        let remoteStream = null;
        let isVideoEnabled = true;
        let isAudioEnabled = true;
        let callStartTime = null;
        let callTimer = null;
        let isConnected = false;

        // Call data from PHP
        const callData = {
            roomId: '<?= $roomId ?>',
            callId: '<?= $call['id'] ?>',
            callerId: '<?= $call['caller_id'] ?>',
            receiverId: '<?= $call['receiver_id'] ?>',
            callerName: '<?= htmlspecialchars($call['caller_name']) ?>',
            receiverName: '<?= htmlspecialchars($call['receiver_name']) ?>',
            currentUserId: <?= $userId ?>
        };

        // Initialize the video call
        document.addEventListener('DOMContentLoaded', function() {
            initializeVideoCall();
        });

        function initializeVideoCall() {
            // Set up event listeners
            document.getElementById('toggleVideo').addEventListener('click', toggleVideo);
            document.getElementById('toggleAudio').addEventListener('click', toggleAudio);
            document.getElementById('endCall').addEventListener('click', endCall);
            document.getElementById('acceptCall').addEventListener('click', acceptCall);
            document.getElementById('declineCall').addEventListener('click', declineCall);

            // Start the call
            startVideoCall();
        }

        async function startVideoCall() {
            try {
                // Get user media
                localStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: true
                });

                // Display local video
                document.getElementById('localVideo').srcObject = localStream;

                // Update call status
                updateCallStatus('Connected', 'success');
                showNotification('Call Connected', 'You are now connected to the video call.', false);

                // Start call timer
                startCallTimer();

                // Simulate remote stream (in a real app, this would be WebRTC)
                setTimeout(() => {
                    simulateRemoteConnection();
                }, 2000);

            } catch (error) {
                console.error('Error accessing media devices:', error);
                showNotification('Camera Access Error', 'Unable to access camera/microphone. Please check permissions.', false);
            }
        }

        function simulateRemoteConnection() {
            // In a real implementation, this would be handled by WebRTC
            // For demo purposes, we'll just show a placeholder
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.poster = `https://ui-avatars.com/api/?name=${encodeURIComponent(callData.receiverName)}&background=2c3e50&color=fff&size=300`;
            
            updateCallStatus('Connected', 'success');
            document.getElementById('remoteStatus').textContent = 'Connected';
        }

        function toggleVideo() {
            if (localStream) {
                const videoTracks = localStream.getVideoTracks();
                if (videoTracks.length > 0) {
                    isVideoEnabled = !isVideoEnabled;
                    videoTracks[0].enabled = isVideoEnabled;
                    
                    const btn = document.getElementById('toggleVideo');
                    btn.classList.toggle('muted', !isVideoEnabled);
                    btn.title = isVideoEnabled ? 'Turn off video' : 'Turn on video';
                }
            }
        }

        function toggleAudio() {
            if (localStream) {
                const audioTracks = localStream.getAudioTracks();
                if (audioTracks.length > 0) {
                    isAudioEnabled = !isAudioEnabled;
                    audioTracks[0].enabled = isAudioEnabled;
                    
                    const btn = document.getElementById('toggleAudio');
                    btn.classList.toggle('muted', !isAudioEnabled);
                    btn.title = isAudioEnabled ? 'Mute microphone' : 'Unmute microphone';
                }
            }
        }

        function endCall() {
            // Stop local stream
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }

            // Update call status in database
            updateCallStatusInDatabase('ended');

            // Redirect back to messages
            window.location.href = '4.messages.php';
        }

        function acceptCall() {
            showNotification('Call Accepted', 'Connecting...', false);
            updateCallStatusInDatabase('answered');
            startVideoCall();
        }

        function declineCall() {
            updateCallStatusInDatabase('missed');
            window.location.href = '4.messages.php';
        }

        function updateCallStatus(status, type = 'info') {
            document.getElementById('callStatus').textContent = status;
            const statusElement = document.getElementById('callStatus');
            
            // Remove existing status classes
            statusElement.classList.remove('success', 'warning', 'error');
            
            // Add new status class
            if (type) {
                statusElement.classList.add(type);
            }
        }

        function showNotification(title, message, showButtons = false) {
            const notification = document.getElementById('callNotification');
            const titleElement = document.getElementById('notificationTitle');
            const messageElement = document.getElementById('notificationMessage');
            const buttonsElement = document.getElementById('notificationButtons');

            titleElement.textContent = title;
            messageElement.textContent = message;
            buttonsElement.style.display = showButtons ? 'block' : 'none';
            notification.style.display = 'block';

            if (!showButtons) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            }
        }

        function startCallTimer() {
            callStartTime = new Date();
            callTimer = setInterval(updateCallTimer, 1000);
        }

        function updateCallTimer() {
            if (callStartTime) {
                const now = new Date();
                const duration = Math.floor((now - callStartTime) / 1000);
                
                const minutes = Math.floor(duration / 60);
                const seconds = duration % 60;
                
                const timeString = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                document.getElementById('callTimer').textContent = timeString;
            }
        }

        function updateCallStatusInDatabase(status) {
            const formData = new FormData();
            formData.append('action', 'update_call_status');
            formData.append('call_id', callData.callId);
            formData.append('status', status);

            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .catch(error => console.error('Error updating call status:', error));
        }

        // Handle page unload
        window.addEventListener('beforeunload', function() {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }
            if (callTimer) {
                clearInterval(callTimer);
            }
            updateCallStatusInDatabase('ended');
        });

        // Handle visibility change (tab switching)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                // Page is hidden, pause video if needed
                if (localStream) {
                    const videoTracks = localStream.getVideoTracks();
                    videoTracks.forEach(track => track.enabled = false);
                }
            } else {
                // Page is visible, resume video
                if (localStream && isVideoEnabled) {
                    const videoTracks = localStream.getVideoTracks();
                    videoTracks.forEach(track => track.enabled = true);
                }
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
if (!isLoggedIn()) {
    header('Location: 0.1.php');
    exit();
}

$roomId = $_GET['room'] ?? '';
if (empty($roomId)) {
    header('Location: 4.messages.php');
    exit();
}

$db = new Database();
$userId = $_SESSION['user_id'];

// Verify room exists and user has access
$roomSql = "SELECT vc.*, 
            caller.fullname as caller_name,
            receiver.fullname as receiver_name
            FROM video_calls vc
            JOIN users caller ON vc.caller_id = caller.id
            JOIN users receiver ON vc.receiver_id = receiver.id
            WHERE vc.call_room_id = ? AND (vc.caller_id = ? OR vc.receiver_id = ?)";
$call = $db->fetchOne($roomSql, [$roomId, $userId, $userId]);

if (!$call) {
    header('Location: 4.messages.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Call - RMMC Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--light-text);
            height: 100vh;
            overflow: hidden;
        }

        .video-call-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: relative;
        }

        .call-header {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .call-info {
            display: flex;
            align-items: center;
        }

        .call-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 20px;
        }

        .call-details h3 {
            margin-bottom: 5px;
        }

        .call-status {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .call-timer {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--success-color);
        }

        .video-container {
            flex: 1;
            display: flex;
            position: relative;
            background: #000;
        }

        .video-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            height: 100%;
            gap: 2px;
        }

        .video-feed {
            position: relative;
            background: #1a1a1a;
            overflow: hidden;
        }

        .video-feed video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-label {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
        }

        .video-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 25px;
            border-radius: 50px;
            z-index: 10;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: #555;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: all 0.3s;
        }

        .control-btn:hover {
            transform: scale(1.1);
        }

        .control-btn.active {
            background: var(--success-color);
        }

        .control-btn.muted {
            background: var(--danger-color);
        }

        .control-btn.end-call {
            background: var(--danger-color);
        }

        .control-btn.end-call:hover {
            background: #c82333;
        }

        .call-notification {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            z-index: 20;
        }

        .call-notification h3 {
            margin-bottom: 15px;
            color: var(--warning-color);
        }

        .call-notification .btn {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            margin: 0 10px;
            font-size: 1rem;
        }

        .call-notification .btn.decline {
            background: var(--danger-color);
        }

        .call-notification .btn:hover {
            opacity: 0.9;
        }

        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .participants-list {
            position: absolute;
            top: 80px;
            right: 20px;
            background: rgba(0, 0, 0, 0.8);
            padding: 15px;
            border-radius: 10px;
            min-width: 200px;
            z-index: 10;
        }

        .participant {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .participant-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
        }

        .participant-name {
            font-size: 0.9rem;
        }

        .participant-status {
            font-size: 0.8rem;
            opacity: 0.7;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .video-grid {
                grid-template-columns: 1fr;
                grid-template-rows: 1fr 1fr;
            }

            .video-controls {
                bottom: 10px;
                padding: 10px 15px;
            }

            .control-btn {
                width: 45px;
                height: 45px;
                font-size: 16px;
            }

            .call-header {
                padding: 10px 15px;
            }

            .call-timer {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="video-call-container">
        <!-- Call Header -->
        <div class="call-header">
            <div class="call-info">
                <div class="call-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="call-details">
                    <h3 id="callerName"><?= htmlspecialchars($call['caller_name']) ?></h3>
                    <div class="call-status" id="callStatus">Connecting...</div>
                </div>
            </div>
            <div class="call-timer" id="callTimer">00:00</div>
        </div>

        <!-- Video Container -->
        <div class="video-container">
            <div class="video-grid">
                <div class="video-feed">
                    <video id="localVideo" autoplay playsinline muted></video>
                    <div class="video-label">You</div>
                </div>
                <div class="video-feed">
                    <video id="remoteVideo" autoplay playsinline></video>
                    <div class="video-label" id="remoteLabel"><?= htmlspecialchars($call['receiver_name']) ?></div>
                </div>
            </div>

            <!-- Participants List -->
            <div class="participants-list" id="participantsList">
                <h4>Participants</h4>
                <div class="participant">
                    <div class="participant-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="participant-name"><?= htmlspecialchars($call['caller_name']) ?></div>
                        <div class="participant-status">You</div>
                    </div>
                </div>
                <div class="participant">
                    <div class="participant-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="participant-name"><?= htmlspecialchars($call['receiver_name']) ?></div>
                        <div class="participant-status" id="remoteStatus">Connecting...</div>
                    </div>
                </div>
            </div>

            <!-- Video Controls -->
            <div class="video-controls">
                <button class="control-btn" id="toggleVideo" title="Toggle Video">
                    <i class="fas fa-video"></i>
                </button>
                <button class="control-btn" id="toggleAudio" title="Toggle Audio">
                    <i class="fas fa-microphone"></i>
                </button>
                <button class="control-btn" id="toggleChat" title="Toggle Chat">
                    <i class="fas fa-comment"></i>
                </button>
                <button class="control-btn end-call" id="endCall" title="End Call">
                    <i class="fas fa-phone"></i>
                </button>
            </div>
        </div>

        <!-- Call Notifications -->
        <div class="call-notification" id="callNotification" style="display: none;">
            <div class="loading-spinner"></div>
            <h3 id="notificationTitle">Connecting...</h3>
            <p id="notificationMessage">Please wait while we connect you to the call.</p>
            <div id="notificationButtons" style="display: none;">
                <button class="btn" id="acceptCall">Accept</button>
                <button class="btn decline" id="declineCall">Decline</button>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let localStream = null;
        let remoteStream = null;
        let isVideoEnabled = true;
        let isAudioEnabled = true;
        let callStartTime = null;
        let callTimer = null;
        let isConnected = false;

        // Call data from PHP
        const callData = {
            roomId: '<?= $roomId ?>',
            callId: '<?= $call['id'] ?>',
            callerId: '<?= $call['caller_id'] ?>',
            receiverId: '<?= $call['receiver_id'] ?>',
            callerName: '<?= htmlspecialchars($call['caller_name']) ?>',
            receiverName: '<?= htmlspecialchars($call['receiver_name']) ?>',
            currentUserId: <?= $userId ?>
        };

        // Initialize the video call
        document.addEventListener('DOMContentLoaded', function() {
            initializeVideoCall();
        });

        function initializeVideoCall() {
            // Set up event listeners
            document.getElementById('toggleVideo').addEventListener('click', toggleVideo);
            document.getElementById('toggleAudio').addEventListener('click', toggleAudio);
            document.getElementById('endCall').addEventListener('click', endCall);
            document.getElementById('acceptCall').addEventListener('click', acceptCall);
            document.getElementById('declineCall').addEventListener('click', declineCall);

            // Start the call
            startVideoCall();
        }

        async function startVideoCall() {
            try {
                // Get user media
                localStream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: true
                });

                // Display local video
                document.getElementById('localVideo').srcObject = localStream;

                // Update call status
                updateCallStatus('Connected', 'success');
                showNotification('Call Connected', 'You are now connected to the video call.', false);

                // Start call timer
                startCallTimer();

                // Simulate remote stream (in a real app, this would be WebRTC)
                setTimeout(() => {
                    simulateRemoteConnection();
                }, 2000);

            } catch (error) {
                console.error('Error accessing media devices:', error);
                showNotification('Camera Access Error', 'Unable to access camera/microphone. Please check permissions.', false);
            }
        }

        function simulateRemoteConnection() {
            // In a real implementation, this would be handled by WebRTC
            // For demo purposes, we'll just show a placeholder
            const remoteVideo = document.getElementById('remoteVideo');
            remoteVideo.poster = `https://ui-avatars.com/api/?name=${encodeURIComponent(callData.receiverName)}&background=2c3e50&color=fff&size=300`;
            
            updateCallStatus('Connected', 'success');
            document.getElementById('remoteStatus').textContent = 'Connected';
        }

        function toggleVideo() {
            if (localStream) {
                const videoTracks = localStream.getVideoTracks();
                if (videoTracks.length > 0) {
                    isVideoEnabled = !isVideoEnabled;
                    videoTracks[0].enabled = isVideoEnabled;
                    
                    const btn = document.getElementById('toggleVideo');
                    btn.classList.toggle('muted', !isVideoEnabled);
                    btn.title = isVideoEnabled ? 'Turn off video' : 'Turn on video';
                }
            }
        }

        function toggleAudio() {
            if (localStream) {
                const audioTracks = localStream.getAudioTracks();
                if (audioTracks.length > 0) {
                    isAudioEnabled = !isAudioEnabled;
                    audioTracks[0].enabled = isAudioEnabled;
                    
                    const btn = document.getElementById('toggleAudio');
                    btn.classList.toggle('muted', !isAudioEnabled);
                    btn.title = isAudioEnabled ? 'Mute microphone' : 'Unmute microphone';
                }
            }
        }

        function endCall() {
            // Stop local stream
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }

            // Update call status in database
            updateCallStatusInDatabase('ended');

            // Redirect back to messages
            window.location.href = '4.messages.php';
        }

        function acceptCall() {
            showNotification('Call Accepted', 'Connecting...', false);
            updateCallStatusInDatabase('answered');
            startVideoCall();
        }

        function declineCall() {
            updateCallStatusInDatabase('missed');
            window.location.href = '4.messages.php';
        }

        function updateCallStatus(status, type = 'info') {
            document.getElementById('callStatus').textContent = status;
            const statusElement = document.getElementById('callStatus');
            
            // Remove existing status classes
            statusElement.classList.remove('success', 'warning', 'error');
            
            // Add new status class
            if (type) {
                statusElement.classList.add(type);
            }
        }

        function showNotification(title, message, showButtons = false) {
            const notification = document.getElementById('callNotification');
            const titleElement = document.getElementById('notificationTitle');
            const messageElement = document.getElementById('notificationMessage');
            const buttonsElement = document.getElementById('notificationButtons');

            titleElement.textContent = title;
            messageElement.textContent = message;
            buttonsElement.style.display = showButtons ? 'block' : 'none';
            notification.style.display = 'block';

            if (!showButtons) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            }
        }

        function startCallTimer() {
            callStartTime = new Date();
            callTimer = setInterval(updateCallTimer, 1000);
        }

        function updateCallTimer() {
            if (callStartTime) {
                const now = new Date();
                const duration = Math.floor((now - callStartTime) / 1000);
                
                const minutes = Math.floor(duration / 60);
                const seconds = duration % 60;
                
                const timeString = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                document.getElementById('callTimer').textContent = timeString;
            }
        }

        function updateCallStatusInDatabase(status) {
            const formData = new FormData();
            formData.append('action', 'update_call_status');
            formData.append('call_id', callData.callId);
            formData.append('status', status);

            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .catch(error => console.error('Error updating call status:', error));
        }

        // Handle page unload
        window.addEventListener('beforeunload', function() {
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
            }
            if (callTimer) {
                clearInterval(callTimer);
            }
            updateCallStatusInDatabase('ended');
        });

        // Handle visibility change (tab switching)
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                // Page is hidden, pause video if needed
                if (localStream) {
                    const videoTracks = localStream.getVideoTracks();
                    videoTracks.forEach(track => track.enabled = false);
                }
            } else {
                // Page is visible, resume video
                if (localStream && isVideoEnabled) {
                    const videoTracks = localStream.getVideoTracks();
                    videoTracks.forEach(track => track.enabled = true);
                }
            }
        });
    </script>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
