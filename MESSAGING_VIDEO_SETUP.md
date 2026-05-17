<<<<<<< HEAD
# RMMC Library Management System - Messaging & Video Calling Setup

## Overview
Your library management system has been enhanced with real-time user-to-user messaging and video calling capabilities. Users can now communicate with each other directly and make video calls through the system.

## New Features Added

### 1. Real-Time Messaging System
- **User-to-User Chat**: Registered users can send messages to each other
- **Conversation Management**: Automatic conversation creation and management
- **Message History**: All messages are stored in the database
- **Online Status**: Shows which users are currently online
- **Unread Message Count**: Displays unread message count in the sidebar

### 2. Video Calling System
- **One-on-One Video Calls**: Users can initiate video calls with other users
- **Call Management**: Track call status, duration, and history
- **Video Controls**: Mute/unmute audio and video during calls
- **Call History**: View past video calls and their details

### 3. Enhanced Database Schema
- **conversations**: Manages chat conversations between users
- **messages**: Stores all chat messages with read status
- **video_calls**: Tracks video call sessions and metadata
- **user_status**: Manages user online/offline status

## Setup Instructions

### 1. Database Setup
1. Run the database setup script:
   ```
   http://your-domain/setup_database.php
   ```
   Or manually execute the SQL in `database_setup.sql` in phpMyAdmin

### 2. File Structure
The following new files have been added:
```
api/
├── messaging.php          # Messaging API endpoints
└── video_calls.php        # Video calling API endpoints

video_call.php             # Video call interface
websocket_server.php       # Optional WebSocket server for real-time features
setup_database.php         # Database setup script
MESSAGING_VIDEO_SETUP.md   # This documentation
```

### 3. Updated Files
- `4.messages.php` - Complete rewrite with real messaging functionality
- `5.history.php` - Enhanced with message and call history
- `config/functions.php` - Added messaging and video call functions
- `database_setup.sql` - Updated with new tables

## How to Use

### For Users

#### Messaging
1. **Start a Conversation**:
   - Go to Messages page
   - Click the "+" button to start a new conversation
   - Search for users by name or username
   - Click on a user to start chatting

2. **Send Messages**:
   - Select a conversation from the left panel
   - Type your message in the input field
   - Press Enter or click Send

3. **View Message History**:
   - All conversations are automatically saved
   - View message history in the Activity History page

#### Video Calling
1. **Start a Video Call**:
   - Open a conversation with another user
   - Click the video call button in the conversation header
   - Allow camera and microphone permissions when prompted

2. **During a Call**:
   - Use the control buttons to mute/unmute audio/video
   - Click the phone button to end the call
   - Call duration is automatically tracked

3. **View Call History**:
   - Check the Activity History page for past video calls
   - View call duration, participants, and status

### For Administrators

#### Monitoring
- View all user activities in the Activity History
- Monitor message and call statistics
- Track user online status

#### Database Management
- All messages are stored in the `messages` table
- Video call records are in the `video_calls` table
- User status is tracked in the `user_status` table

## Technical Details

### API Endpoints

#### Messaging API (`api/messaging.php`)
- `get_conversations` - Get user's conversations
- `get_messages` - Get messages for a conversation
- `send_message` - Send a new message
- `mark_as_read` - Mark message as read
- `get_online_users` - Get list of online users
- `start_conversation` - Start new conversation
- `search_users` - Search for users

#### Video Calls API (`api/video_calls.php`)
- `initiate_call` - Start a video call
- `answer_call` - Answer incoming call
- `end_call` - End current call
- `get_call_status` - Get call status
- `get_call_history` - Get call history
- `update_user_status` - Update online status

### Database Tables

#### conversations
- `id` - Primary key
- `user1_id`, `user2_id` - Conversation participants
- `last_message_id` - Reference to last message
- `last_message_at` - Timestamp of last message

#### messages
- `id` - Primary key
- `sender_id`, `recipient_id` - Message participants
- `message` - Message content
- `message_type` - Type of message (chat, system, etc.)
- `is_read` - Read status
- `created_at` - Message timestamp

#### video_calls
- `id` - Primary key
- `caller_id`, `receiver_id` - Call participants
- `call_status` - Status (initiated, ringing, answered, ended, missed)
- `call_room_id` - Unique room identifier
- `duration_seconds` - Call duration
- `call_started_at`, `call_ended_at` - Call timestamps

#### user_status
- `user_id` - User ID
- `is_online` - Online status
- `last_seen` - Last activity timestamp
- `status_message` - User status message

## Security Features

1. **Authentication Required**: All messaging and video calling requires user login
2. **User Validation**: Only registered users can participate
3. **Data Sanitization**: All inputs are sanitized and validated
4. **Session Management**: Proper session handling for user identification

## Browser Compatibility

- **Modern Browsers**: Chrome, Firefox, Safari, Edge
- **WebRTC Support**: Required for video calling
- **JavaScript**: Required for real-time features

## Troubleshooting

### Common Issues

1. **Video Call Not Working**:
   - Check browser permissions for camera/microphone
   - Ensure HTTPS is enabled (required for WebRTC)
   - Check browser console for errors

2. **Messages Not Sending**:
   - Check database connection
   - Verify API endpoints are accessible
   - Check browser console for JavaScript errors

3. **User Status Not Updating**:
   - Ensure user status API is working
   - Check database connection
   - Verify user is properly logged in

### Debug Mode
Enable error reporting in PHP to see detailed error messages:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Future Enhancements

1. **Group Messaging**: Support for group conversations
2. **File Sharing**: Send files and images in messages
3. **Push Notifications**: Real-time notifications for new messages
4. **Screen Sharing**: Share screen during video calls
5. **Call Recording**: Record video calls (with permission)
6. **Mobile App**: Native mobile applications

## Support

For technical support or questions about the messaging and video calling system, please contact your system administrator or refer to the main system documentation.

---

**Note**: This system is designed for educational and library management purposes. Ensure compliance with privacy laws and regulations when handling user communications and data.
=======
# RMMC Library Management System - Messaging & Video Calling Setup

## Overview
Your library management system has been enhanced with real-time user-to-user messaging and video calling capabilities. Users can now communicate with each other directly and make video calls through the system.

## New Features Added

### 1. Real-Time Messaging System
- **User-to-User Chat**: Registered users can send messages to each other
- **Conversation Management**: Automatic conversation creation and management
- **Message History**: All messages are stored in the database
- **Online Status**: Shows which users are currently online
- **Unread Message Count**: Displays unread message count in the sidebar

### 2. Video Calling System
- **One-on-One Video Calls**: Users can initiate video calls with other users
- **Call Management**: Track call status, duration, and history
- **Video Controls**: Mute/unmute audio and video during calls
- **Call History**: View past video calls and their details

### 3. Enhanced Database Schema
- **conversations**: Manages chat conversations between users
- **messages**: Stores all chat messages with read status
- **video_calls**: Tracks video call sessions and metadata
- **user_status**: Manages user online/offline status

## Setup Instructions

### 1. Database Setup
1. Run the database setup script:
   ```
   http://your-domain/setup_database.php
   ```
   Or manually execute the SQL in `database_setup.sql` in phpMyAdmin

### 2. File Structure
The following new files have been added:
```
api/
├── messaging.php          # Messaging API endpoints
└── video_calls.php        # Video calling API endpoints

video_call.php             # Video call interface
websocket_server.php       # Optional WebSocket server for real-time features
setup_database.php         # Database setup script
MESSAGING_VIDEO_SETUP.md   # This documentation
```

### 3. Updated Files
- `4.messages.php` - Complete rewrite with real messaging functionality
- `5.history.php` - Enhanced with message and call history
- `config/functions.php` - Added messaging and video call functions
- `database_setup.sql` - Updated with new tables

## How to Use

### For Users

#### Messaging
1. **Start a Conversation**:
   - Go to Messages page
   - Click the "+" button to start a new conversation
   - Search for users by name or username
   - Click on a user to start chatting

2. **Send Messages**:
   - Select a conversation from the left panel
   - Type your message in the input field
   - Press Enter or click Send

3. **View Message History**:
   - All conversations are automatically saved
   - View message history in the Activity History page

#### Video Calling
1. **Start a Video Call**:
   - Open a conversation with another user
   - Click the video call button in the conversation header
   - Allow camera and microphone permissions when prompted

2. **During a Call**:
   - Use the control buttons to mute/unmute audio/video
   - Click the phone button to end the call
   - Call duration is automatically tracked

3. **View Call History**:
   - Check the Activity History page for past video calls
   - View call duration, participants, and status

### For Administrators

#### Monitoring
- View all user activities in the Activity History
- Monitor message and call statistics
- Track user online status

#### Database Management
- All messages are stored in the `messages` table
- Video call records are in the `video_calls` table
- User status is tracked in the `user_status` table

## Technical Details

### API Endpoints

#### Messaging API (`api/messaging.php`)
- `get_conversations` - Get user's conversations
- `get_messages` - Get messages for a conversation
- `send_message` - Send a new message
- `mark_as_read` - Mark message as read
- `get_online_users` - Get list of online users
- `start_conversation` - Start new conversation
- `search_users` - Search for users

#### Video Calls API (`api/video_calls.php`)
- `initiate_call` - Start a video call
- `answer_call` - Answer incoming call
- `end_call` - End current call
- `get_call_status` - Get call status
- `get_call_history` - Get call history
- `update_user_status` - Update online status

### Database Tables

#### conversations
- `id` - Primary key
- `user1_id`, `user2_id` - Conversation participants
- `last_message_id` - Reference to last message
- `last_message_at` - Timestamp of last message

#### messages
- `id` - Primary key
- `sender_id`, `recipient_id` - Message participants
- `message` - Message content
- `message_type` - Type of message (chat, system, etc.)
- `is_read` - Read status
- `created_at` - Message timestamp

#### video_calls
- `id` - Primary key
- `caller_id`, `receiver_id` - Call participants
- `call_status` - Status (initiated, ringing, answered, ended, missed)
- `call_room_id` - Unique room identifier
- `duration_seconds` - Call duration
- `call_started_at`, `call_ended_at` - Call timestamps

#### user_status
- `user_id` - User ID
- `is_online` - Online status
- `last_seen` - Last activity timestamp
- `status_message` - User status message

## Security Features

1. **Authentication Required**: All messaging and video calling requires user login
2. **User Validation**: Only registered users can participate
3. **Data Sanitization**: All inputs are sanitized and validated
4. **Session Management**: Proper session handling for user identification

## Browser Compatibility

- **Modern Browsers**: Chrome, Firefox, Safari, Edge
- **WebRTC Support**: Required for video calling
- **JavaScript**: Required for real-time features

## Troubleshooting

### Common Issues

1. **Video Call Not Working**:
   - Check browser permissions for camera/microphone
   - Ensure HTTPS is enabled (required for WebRTC)
   - Check browser console for errors

2. **Messages Not Sending**:
   - Check database connection
   - Verify API endpoints are accessible
   - Check browser console for JavaScript errors

3. **User Status Not Updating**:
   - Ensure user status API is working
   - Check database connection
   - Verify user is properly logged in

### Debug Mode
Enable error reporting in PHP to see detailed error messages:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Future Enhancements

1. **Group Messaging**: Support for group conversations
2. **File Sharing**: Send files and images in messages
3. **Push Notifications**: Real-time notifications for new messages
4. **Screen Sharing**: Share screen during video calls
5. **Call Recording**: Record video calls (with permission)
6. **Mobile App**: Native mobile applications

## Support

For technical support or questions about the messaging and video calling system, please contact your system administrator or refer to the main system documentation.

---

**Note**: This system is designed for educational and library management purposes. Ensure compliance with privacy laws and regulations when handling user communications and data.
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
