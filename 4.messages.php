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

// Update user online status
updateUserOnlineStatus($userId, true, 'Available', $db);

// Get conversations
$conversations = getConversations($userId, $db);

// Get online users for new conversation
$onlineUsers = getOnlineUsers($db, $userId);

// Get unread message count
$unreadCount = getUnreadMessageCount($userId, $db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Messages</title>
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
            --unread-color: #e3f2fd;
            --online-color: #28a745;
            --offline-color: #6c757d;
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
        
        .unread-badge {
            background-color: var(--borrowed-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: auto;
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

        /* Messages Container */
        .messages-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
            display: flex;
            height: 70vh;
        }

        /* Conversations List */
        .conversations-list {
            width: 35%;
            border-right: 1px solid #eee;
            overflow-y: auto;
        }

        .conversations-header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .conversations-header h3 {
            color: var(--primary-color);
        }

        .new-conversation-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-conversations {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        .search-input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .conversation-item {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .conversation-item:hover {
            background-color: #f9f9f9;
        }

        .conversation-item.active {
            background-color: var(--unread-color);
        }

        .conversation-item.unread {
            background-color: var(--unread-color);
        }

        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 20px;
            margin-right: 15px;
            flex-shrink: 0;
            position: relative;
        }

        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
        }

        .online-indicator.online {
            background-color: var(--online-color);
        }

        .online-indicator.offline {
            background-color: var(--offline-color);
        }

        .conversation-details {
            flex: 1;
            overflow: hidden;
        }

        .conversation-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .conversation-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .conversation-time {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .conversation-preview {
            font-size: 0.9rem;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .unread-count {
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: 10px;
            flex-shrink: 0;
        }

        /* Conversation View */
        .conversation-view {
            width: 65%;
            display: flex;
            flex-direction: column;
        }

        .conversation-header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .conversation-header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 18px;
            margin-right: 15px;
            position: relative;
        }

        .conversation-header-details {
            flex: 1;
        }

        .conversation-header-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .conversation-header-status {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .video-call-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-left: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .video-call-btn:hover {
            background: var(--secondary-color);
        }

        .conversation-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .message {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            margin-bottom: 15px;
            position: relative;
        }

        .message-incoming {
            align-self: flex-start;
            background-color: #f0f2f5;
            color: var(--dark-text);
        }

        .message-outgoing {
            align-self: flex-end;
            background-color: var(--primary-color);
            color: white;
        }

        .message-time {
            font-size: 0.7rem;
            margin-top: 5px;
            text-align: right;
            opacity: 0.7;
        }

        .conversation-compose {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .message-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            margin-right: 10px;
            resize: none;
            height: 40px;
            font-family: Arial, sans-serif;
        }

        .send-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* New Message Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            display: none;
        }

        .modal {
            background-color: white;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-form .form-group {
            margin-bottom: 15px;
        }

        .modal-form .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .modal-form .form-input,
        .modal-form .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }

        .modal-form .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-footer {
            padding: 15px;
            border-top: 1px solid #eee;
            text-align: right;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            margin-right: 10px;
        }

        /* Video Call Styles */
        .video-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 15px;
        }

        .video-feed {
            width: 300px;
            height: 225px;
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
        }

        .video-feed video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background-color: var(--primary-color);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .control-btn.end-call {
            background-color: #dc3545;
        }

        .control-btn.muted {
            background-color: #6c757d;
        }

        .invite-section {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
            width: 100%;
        }

        .invite-input {
            display: flex;
            gap: 10px;
        }

        .invite-input input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .invite-btn {
            padding: 8px 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .no-conversations {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .no-conversations i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ddd;
        }

        .user-list-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .user-list-item:hover {
            background-color: #f9f9f9;
        }

        .user-list-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 16px;
            margin-right: 15px;
            position: relative;
        }

        .user-list-details {
            flex: 1;
        }

        .user-list-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .user-list-status {
            font-size: 0.8rem;
            color: #6c757d;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .messages-container {
                width: 90%;
            }
        }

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
            
            .messages-container {
                width: 100%;
                flex-direction: column;
                height: auto;
            }
            
            .conversations-list, .conversation-view {
                width: 100%;
            }
            
            .conversation-view {
                height: 500px;
            }
            
            .video-container {
                flex-direction: column;
            }
            
            .video-feed {
                width: 100%;
                max-width: 300px;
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
            
                <a href="4.messages.php" class="nav-item active">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if ($unreadCount > 0): ?>
                        <span class="unread-badge"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>

                 <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">MESSAGES</h2>

            <!-- Messages Container -->
            <div class="messages-container">
                <!-- Conversations List -->
                <div class="conversations-list">
                    <div class="conversations-header">
                        <h3>Conversations</h3>
                        <button class="new-conversation-btn" id="newMessageBtn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="search-conversations">
                        <input type="text" class="search-input" id="searchConversations" placeholder="Search conversations...">
                    </div>
                    <div id="conversationsList">
                        <?php if (empty($conversations)): ?>
                            <div class="no-conversations">
                                <i class="fas fa-comments"></i>
                                <p>No conversations yet</p>
                                <p>Start a new conversation to begin chatting!</p>
                        </div>
                        <?php else: ?>
                            <?php foreach ($conversations as $conv): ?>
                                <div class="conversation-item" data-conversation-id="<?= $conv['conversation_id'] ?>" data-other-user-id="<?= $conv['other_user_id'] ?>">
                        <div class="conversation-avatar">
                            <i class="fas fa-user"></i>
                                        <div class="online-indicator <?= $conv['is_online'] ? 'online' : 'offline' ?>"></div>
                        </div>
                        <div class="conversation-details">
                            <div class="conversation-top">
                                            <span class="conversation-name"><?= htmlspecialchars($conv['other_user_name']) ?></span>
                                            <span class="conversation-time"><?= $conv['last_message_time'] ? date('M j, g:i A', strtotime($conv['last_message_time'])) : '' ?></span>
                            </div>
                                        <div class="conversation-preview"><?= htmlspecialchars($conv['last_message'] ?: 'No messages yet') ?></div>
                        </div>
                                    <?php if ($conv['unread_count'] > 0): ?>
                                        <div class="unread-count"><?= $conv['unread_count'] ?></div>
                                    <?php endif; ?>
                    </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Conversation View -->
                <div class="conversation-view">
                    <div class="conversation-header" id="conversationHeader" style="display: none;">
                        <div class="conversation-header-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="conversation-header-details">
                            <div class="conversation-header-name" id="conversationHeaderName">Select a conversation</div>
                            <div class="conversation-header-status" id="conversationHeaderStatus">Choose someone to chat with</div>
                        </div>
                        <button class="video-call-btn" id="videoCallBtn" title="Start Video Call" style="display: none;">
                            <i class="fas fa-video"></i>
                        </button>
                    </div>
                    <div class="conversation-messages" id="messageContainer">
                        <div class="no-conversations">
                            <i class="fas fa-comments"></i>
                            <p>Select a conversation to start messaging</p>
                        </div>
                        </div>
                    <div class="conversation-compose" id="conversationCompose" style="display: none;">
                        <textarea class="message-input" id="messageInput" placeholder="Type your message..."></textarea>
                        <button class="send-btn" id="sendMessageBtn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Message Modal -->
    <div class="modal-overlay" id="newMessageModal">
        <div class="modal">
            <div class="modal-header">
                <h3>New Message</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                    <div class="form-group">
                    <label class="form-label">Search Users:</label>
                    <input type="text" class="form-input" id="userSearch" placeholder="Search by name or username...">
                    </div>
                <div id="userList" style="max-height: 300px; overflow-y: auto;">
                    <?php if (is_array($onlineUsers) && !empty($onlineUsers)): ?>
                        <?php foreach ($onlineUsers as $onlineUser): ?>
                            <div class="user-list-item" data-user-id="<?= $onlineUser['id'] ?>" data-user-name="<?= htmlspecialchars($onlineUser['fullname']) ?>">
                                <div class="user-list-avatar">
                                    <i class="fas fa-user"></i>
                                    <div class="online-indicator <?= $onlineUser['is_online'] ? 'online' : 'offline' ?>"></div>
                    </div>
                                <div class="user-list-details">
                                    <div class="user-list-name"><?= htmlspecialchars($onlineUser['fullname']) ?></div>
                                    <div class="user-list-status"><?= $onlineUser['is_online'] ? 'Online' : 'Offline' ?></div>
            </div>
            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px; color: #6c757d;">
                            <i class="fas fa-users" style="font-size: 24px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p>No users found. Try searching for a specific user.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Call Modal -->
    <div class="modal-overlay" id="videoCallModal">
        <div class="modal" style="width: 700px; max-width: 95%;">
            <div class="modal-header">
                <h3 id="videoCallTitle">Video Call</h3>
                <button class="modal-close" id="closeVideoCall">&times;</button>
            </div>
            <div class="modal-body">
                <div class="video-container" id="videoContainer">
                    <div class="video-feed">
                        <video id="localVideo" autoplay playsinline muted></video>
                    </div>
                    <div class="video-feed">
                        <video id="remoteVideo" autoplay playsinline></video>
                    </div>
                </div>
                
                <div class="video-controls">
                    <button class="control-btn" id="toggleVideo">
                        <i class="fas fa-video"></i>
                    </button>
                    <button class="control-btn" id="toggleAudio">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <button class="control-btn end-call" id="endCall">
                        <i class="fas fa-phone"></i>
                    </button>
                </div>
                
                <div class="invite-section">
                    <h4>Invite others to join:</h4>
                    <div class="invite-input">
                        <input type="text" id="inviteLink" readonly>
                        <button class="invite-btn" id="copyInviteLink">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentConversationId = null;
        let currentOtherUserId = null;
        let localStream = null;
        let isVideoEnabled = true;
        let isAudioEnabled = true;
        let currentCallId = null;

        // Initialize the messaging system
        document.addEventListener('DOMContentLoaded', function() {
            initializeMessaging();
            initializeVideoCalling();
            startIncomingCallWatcher();
        });

        function initializeMessaging() {
            // Conversation switching
            const conversationItems = document.querySelectorAll('.conversation-item');
            conversationItems.forEach(item => {
                item.addEventListener('click', function() {
                    selectConversation(this);
                });
            });

            // Send message functionality
        const sendMessageBtn = document.getElementById('sendMessageBtn');
            const messageInput = document.getElementById('messageInput');

            sendMessageBtn.addEventListener('click', sendMessage);
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // New message modal
            const newMessageBtn = document.getElementById('newMessageBtn');
            const newMessageModal = document.getElementById('newMessageModal');
            const closeModal = document.getElementById('closeModal');

            newMessageBtn.addEventListener('click', () => {
                newMessageModal.style.display = 'flex';
            });

            closeModal.addEventListener('click', () => {
                newMessageModal.style.display = 'none';
            });

            // User search
            const userSearch = document.getElementById('userSearch');
            userSearch.addEventListener('input', searchUsers);

            // User selection
            const userListItems = document.querySelectorAll('.user-list-item');
            userListItems.forEach(item => {
                item.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    startConversation(userId, userName);
                });
            });

            // Search conversations
            const searchConversations = document.getElementById('searchConversations');
            searchConversations.addEventListener('input', filterConversations);
        }

        function selectConversation(conversationElement) {
            // Remove active class from all items
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to clicked item
            conversationElement.classList.add('active');
            
            // Get conversation data
            currentConversationId = conversationElement.dataset.conversationId;
            currentOtherUserId = conversationElement.dataset.otherUserId;
            
            // Update conversation header
            const conversationName = conversationElement.querySelector('.conversation-name').textContent;
            const conversationHeader = document.getElementById('conversationHeader');
            const conversationHeaderName = document.getElementById('conversationHeaderName');
            const conversationHeaderStatus = document.getElementById('conversationHeaderStatus');
            const videoCallBtn = document.getElementById('videoCallBtn');
            const conversationCompose = document.getElementById('conversationCompose');
            
            conversationHeader.style.display = 'flex';
            conversationCompose.style.display = 'flex';
            videoCallBtn.style.display = 'flex';
            
            conversationHeaderName.textContent = conversationName;
            conversationHeaderStatus.textContent = "Loading...";
            
            // Load messages
            loadMessages(currentOtherUserId);
        }

        function loadMessages(otherUserId) {
            fetch(`api/messaging.php?action=get_messages&other_user_id=${otherUserId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.messages) {
                        displayMessages(data.messages);
                    }
                })
                .catch(error => {
                    console.error('Error loading messages:', error);
                });
        }

        function displayMessages(messages) {
        const messageContainer = document.getElementById('messageContainer');
            messageContainer.innerHTML = '';
            
            if (messages.length === 0) {
                messageContainer.innerHTML = '<div class="no-conversations"><i class="fas fa-comments"></i><p>No messages yet. Start the conversation!</p></div>';
                return;
            }
            
            messages.forEach(message => {
            const messageDiv = document.createElement('div');
                const isOutgoing = message.sender_id == <?= $userId ?>;
            messageDiv.className = `message ${isOutgoing ? 'message-outgoing' : 'message-incoming'}`;
            
                const timeString = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            messageDiv.innerHTML = `
                    <div class="message-text">${message.message}</div>
                <div class="message-time">${timeString}</div>
            `;
            
            messageContainer.appendChild(messageDiv);
            });
            
            messageContainer.scrollTop = messageContainer.scrollHeight;
        }
        
        function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const sendBtn = document.getElementById('sendMessageBtn');
            const message = messageInput.value.trim();
            if (!message || !currentOtherUserId) return;
            
            // Optimistic UI: render immediately
            const container = document.getElementById('messageContainer');
            const placeholder = container.querySelector('.no-conversations');
            if (placeholder) placeholder.remove();
            const tempDiv = document.createElement('div');
            tempDiv.className = 'message message-outgoing';
            const nowStr = new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
            tempDiv.innerHTML = `
                <div class="message-text">${message}</div>
                <div class="message-time">${nowStr}</div>
            `;
            container.appendChild(tempDiv);
            container.scrollTop = container.scrollHeight;
            messageInput.value = '';
            sendBtn.disabled = true;
            
            const formData = new FormData();
            formData.append('action', 'send_message');
            formData.append('recipient_id', currentOtherUserId);
            formData.append('message', message);
            
            fetch('api/messaging.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (!data || !data.success) {
                    alert('Failed to send message' + (data && data.error ? `: ${data.error}` : ''));
                    // rollback UI if needed
                    tempDiv.remove();
                } else {
                    // Optionally refresh to ensure ordering
                    loadMessages(currentOtherUserId);
                }
            })
            .catch(err => {
                console.error('send error', err);
                tempDiv.remove();
                alert('Failed to send message');
            })
            .finally(() => { sendBtn.disabled = false; });
        }

        function searchUsers() {
            const query = document.getElementById('userSearch').value;
            if (query.length < 2) return;
            
            fetch(`api/messaging.php?action=search_users&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displayUserSearchResults(data.users);
                })
                .catch(error => {
                    console.error('Error searching users:', error);
                });
        }

        function displayUserSearchResults(users) {
            const userList = document.getElementById('userList');
            userList.innerHTML = '';
            
            users.forEach(user => {
                const userDiv = document.createElement('div');
                userDiv.className = 'user-list-item';
                userDiv.dataset.userId = user.id;
                userDiv.dataset.userName = user.fullname;
                
                userDiv.innerHTML = `
                    <div class="user-list-avatar">
                        <i class="fas fa-user"></i>
                        <div class="online-indicator ${user.is_online ? 'online' : 'offline'}"></div>
                    </div>
                    <div class="user-list-details">
                        <div class="user-list-name">${user.fullname}</div>
                        <div class="user-list-status">${user.is_online ? 'Online' : 'Offline'}</div>
                    </div>
                `;
                
                userDiv.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    startConversation(userId, userName);
                });
                
                userList.appendChild(userDiv);
            });
        }

        function startConversation(userId, userName) {
            const formData = new FormData();
            formData.append('action', 'start_conversation');
            formData.append('other_user_id', userId);
            
            fetch('api/messaging.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.conversation_id) {
                    // Close modal
                    document.getElementById('newMessageModal').style.display = 'none';
                    
                    // Find or create conversation item
                    let conversationItem = document.querySelector(`[data-other-user-id="${userId}"]`);
                    if (!conversationItem) {
                        // Create new conversation item
                        conversationItem = createConversationItem(userId, userName, true);
                        document.getElementById('conversationsList').appendChild(conversationItem);
                    }
                    
                    // Select the conversation
                    selectConversation(conversationItem);
                } else {
                    alert('Failed to start conversation: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error starting conversation:', error);
                alert('Failed to start conversation');
            });
        }

        function createConversationItem(userId, userName, isOnline = false) {
            const conversationDiv = document.createElement('div');
            conversationDiv.className = 'conversation-item';
            conversationDiv.dataset.conversationId = 'new';
            conversationDiv.dataset.otherUserId = userId;
            
            conversationDiv.innerHTML = `
                <div class="conversation-avatar">
                    <i class="fas fa-user"></i>
                    <div class="online-indicator ${isOnline ? 'online' : 'offline'}"></div>
                </div>
                <div class="conversation-details">
                    <div class="conversation-top">
                        <span class="conversation-name">${userName}</span>
                        <span class="conversation-time">Now</span>
                    </div>
                    <div class="conversation-preview">No messages yet</div>
                </div>
            `;
            
            conversationDiv.addEventListener('click', function() {
                selectConversation(this);
            });
            
            return conversationDiv;
        }

        function filterConversations() {
            const query = document.getElementById('searchConversations').value.toLowerCase();
            const conversationItems = document.querySelectorAll('.conversation-item');
            
            conversationItems.forEach(item => {
                const userName = item.querySelector('.conversation-name').textContent.toLowerCase();
                const messagePreview = item.querySelector('.conversation-preview').textContent.toLowerCase();
                
                if (userName.includes(query) || messagePreview.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Video calling functionality (WebRTC + polling signaling)
        function initializeVideoCalling() {
            const videoCallBtn = document.getElementById('videoCallBtn');
            const videoCallModal = document.getElementById('videoCallModal');
            const closeVideoCall = document.getElementById('closeVideoCall');
            const localVideo = document.getElementById('localVideo');
            const remoteVideo = document.getElementById('remoteVideo');
            const toggleVideo = document.getElementById('toggleVideo');
            const toggleAudio = document.getElementById('toggleAudio');
            const endCall = document.getElementById('endCall');
            const copyInviteLink = document.getElementById('copyInviteLink');

            videoCallBtn.addEventListener('click', initiateVideoCall);
            closeVideoCall.addEventListener('click', endVideoCall);
            toggleVideo.addEventListener('click', toggleVideoStream);
            toggleAudio.addEventListener('click', toggleAudioStream);
            endCall.addEventListener('click', endVideoCall);
            copyInviteLink.addEventListener('click', copyInviteLinkToClipboard);
        }

        let pc = null;
        let candidatesAfterId = 0;
        let activeIncomingCallId = null;
        let incomingWatcher = null;

        function startIncomingCallWatcher() {
            // poll for incoming offers for this logged-in user
            incomingWatcher = setInterval(async () => {
                try {
                    const res = await fetch('api/video_calls.php?action=poll_incoming');
                    const data = await res.json();
                    if (data && data.call && data.offer && !pc && !activeIncomingCallId) {
                        activeIncomingCallId = data.call.id;
                        await startVideoCallAsCallee(activeIncomingCallId, JSON.parse(data.offer));
                    }
                } catch (e) { /* ignore */ }
            }, 1500);
        }

        function initiateVideoCall() {
            if (!currentOtherUserId) {
                alert('Please select a conversation first');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'initiate_call');
            formData.append('receiver_id', currentOtherUserId);
            
            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .then(async (res) => {
                if (!res.ok) {
                    const txt = await res.text();
                    throw new Error(`HTTP ${res.status}: ${txt}`);
                }
                return res.json();
            })
            .then((data) => {
                if (data && data.success) {
                    currentCallId = data.call_id;
                    startVideoCallAsCaller();
                } else {
                    alert('Failed to initiate call: ' + (data && data.error ? data.error : 'Unknown error'));
                }
            })
            .catch((err) => {
                console.error('Error initiating call:', err);
                alert('Failed to initiate call: ' + (err && err.message ? err.message : 'Network error'));
            });
        }

        async function startVideoCallAsCaller() {
            const videoCallModal = document.getElementById('videoCallModal');
            const videoCallTitle = document.getElementById('videoCallTitle');
            const inviteLink = document.getElementById('inviteLink');
            
            videoCallTitle.textContent = `Video Call - ${document.getElementById('conversationHeaderName').textContent}`;
            inviteLink.value = `${window.location.origin}/video_call.php?call=${currentCallId}`;
            videoCallModal.style.display = 'flex';
            
            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                document.getElementById('localVideo').srcObject = localStream;
            } catch (err) {
                console.error('Error accessing camera/microphone:', err);
                alert('Unable to access camera/microphone. Please allow permissions.');
                return;
            }

            pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
            localStream.getTracks().forEach(t => pc.addTrack(t, localStream));
            pc.ontrack = (e) => { remoteVideo.srcObject = e.streams[0]; };
            pc.onicecandidate = (e) => {
                if (e.candidate) {
                    const fd = new FormData();
                    fd.append('action', 'post_candidate');
                    fd.append('call_id', currentCallId);
                    fd.append('candidate', JSON.stringify(e.candidate));
                    fetch('api/video_calls.php', { method: 'POST', body: fd });
                }
            };

            const offer = await pc.createOffer();
            await pc.setLocalDescription(offer);

            const fd = new FormData();
            fd.append('action', 'post_offer');
            fd.append('call_id', currentCallId);
            fd.append('sdp', JSON.stringify(offer));
            await fetch('api/video_calls.php', { method: 'POST', body: fd });

            // Poll for answer and ICE
            const pollAnswer = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_answer&call_id=${currentCallId}`);
                const data = await res.json();
                if (data.sdp && !pc.currentRemoteDescription) {
                    await pc.setRemoteDescription(JSON.parse(data.sdp));
                    clearInterval(pollAnswer);
                }
            }, 1500);

            const pollCandidates = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_candidates&call_id=${currentCallId}&after_id=${candidatesAfterId}`);
                const data = await res.json();
                (data.candidates || []).forEach(async row => {
                    candidatesAfterId = row.id;
                    try { await pc.addIceCandidate(JSON.parse(row.payload)); } catch(e) { console.warn(e); }
                });
            }, 1500);
            // Track to cleanup
            window.__vcPolls = [pollAnswer, pollCandidates];
        }

        async function startVideoCallAsCallee(incomingCallId, offer) {
            const videoCallModal = document.getElementById('videoCallModal');
            const videoCallTitle = document.getElementById('videoCallTitle');
            const inviteLink = document.getElementById('inviteLink');
            currentCallId = incomingCallId;
            videoCallTitle.textContent = `Video Call - ${document.getElementById('conversationHeaderName').textContent}`;
            inviteLink.value = `${window.location.origin}/video_call.php?call=${currentCallId}`;
            videoCallModal.style.display = 'flex';

            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                document.getElementById('localVideo').srcObject = localStream;
            } catch (err) { alert('Unable to access camera/microphone.'); return; }

            pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
            localStream.getTracks().forEach(t => pc.addTrack(t, localStream));
            pc.ontrack = (e) => { remoteVideo.srcObject = e.streams[0]; };
            pc.onicecandidate = (e) => {
                if (e.candidate) {
                    const fd = new FormData();
                    fd.append('action', 'post_candidate');
                    fd.append('call_id', currentCallId);
                    fd.append('candidate', JSON.stringify(e.candidate));
                    fetch('api/video_calls.php', { method: 'POST', body: fd });
                }
            };

            await pc.setRemoteDescription(offer);
            const answer = await pc.createAnswer();
            await pc.setLocalDescription(answer);
            const fd = new FormData();
            fd.append('action', 'post_answer');
            fd.append('call_id', currentCallId);
            fd.append('sdp', JSON.stringify(answer));
            await fetch('api/video_calls.php', { method: 'POST', body: fd });

            // Poll remote ICE from caller
            const pollCandidates = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_candidates&call_id=${currentCallId}&after_id=${candidatesAfterId}`);
                const data = await res.json();
                (data.candidates || []).forEach(async row => {
                    candidatesAfterId = row.id;
                    try { await pc.addIceCandidate(JSON.parse(row.payload)); } catch(e) { console.warn(e); }
                });
            }, 1500);
            window.__vcPolls = [pollCandidates];
        }

        function toggleVideoStream() {
            if (localStream) {
                const videoTracks = localStream.getVideoTracks();
                if (videoTracks.length > 0) {
                    isVideoEnabled = !isVideoEnabled;
                    videoTracks[0].enabled = isVideoEnabled;
                    document.getElementById('toggleVideo').classList.toggle('muted', !isVideoEnabled);
                }
            }
        }
        
        function toggleAudioStream() {
            if (localStream) {
                const audioTracks = localStream.getAudioTracks();
                if (audioTracks.length > 0) {
                    isAudioEnabled = !isAudioEnabled;
                    audioTracks[0].enabled = isAudioEnabled;
                    document.getElementById('toggleAudio').classList.toggle('muted', !isAudioEnabled);
                }
            }
        }

        function endVideoCall() {
            if (currentCallId) {
                const formData = new FormData();
                formData.append('action', 'end_call');
                formData.append('call_id', currentCallId);
                
                fetch('api/video_calls.php', {
                    method: 'POST',
                    body: formData
                })
                .catch(error => console.error('Error ending call:', error));
            }
            
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
                localStream = null;
            }
            if (pc) { try { pc.close(); } catch(e){} pc = null; }
            if (window.__vcPolls) { window.__vcPolls.forEach(p=>clearInterval(p)); window.__vcPolls=[]; }
            activeIncomingCallId = null;
            
            document.getElementById('videoCallModal').style.display = 'none';
            currentCallId = null;
            isVideoEnabled = true;
            isAudioEnabled = true;
            document.getElementById('toggleVideo').classList.remove('muted');
            document.getElementById('toggleAudio').classList.remove('muted');
        }

        function copyInviteLinkToClipboard() {
            const inviteLink = document.getElementById('inviteLink');
            inviteLink.select();
            document.execCommand('copy');
            alert('Invite link copied to clipboard!');
        }

        // Update user status when page loads and before unload
        window.addEventListener('load', function() {
            updateUserStatus(true);
        });

        window.addEventListener('beforeunload', function() {
            updateUserStatus(false);
        });

        function updateUserStatus(isOnline) {
            const formData = new FormData();
            formData.append('action', 'update_user_status');
            formData.append('is_online', isOnline);
            formData.append('status_message', 'Available');
            
            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .catch(error => console.error('Error updating user status:', error));
        }
    </script>
</body>
</html>