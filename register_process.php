<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = sanitizeInput($_POST['fullname'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        setMessage('error', 'All fields are required');
        redirect('0.2.php');
    }
    
    if (!validateEmail($email)) {
        setMessage('error', 'Please enter a valid email address');
        redirect('0.2.php');
    }
    
    if ($password !== $confirm_password) {
        setMessage('error', 'Passwords do not match');
        redirect('0.2.php');
    }
    
    if (strlen($password) < 6) {
        setMessage('error', 'Password must be at least 6 characters long');
        redirect('0.2.php');
    }
    
    if (strlen($username) < 3) {
        setMessage('error', 'Username must be at least 3 characters long');
        redirect('0.2.php');
    }
    
    try {
        $db = new Database();
        
        // Check if username or email already exists
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $existing = $db->fetchOne($sql, [$username, $email]);
        
        if ($existing) {
            setMessage('error', 'Username or email already exists');
            redirect('0.2.php');
        }
        
        // Create new user
        $userData = [
            'username' => $username,
            'email' => $email,
            'password' => hashPassword($password),
            'fullname' => $fullname,
            'role' => 'student',
            'membership_type' => 'basic',
            'membership_expiry' => date('Y-m-d', strtotime('+1 year'))
        ];
        
        $userId = $db->insert('users', $userData);
        
        if ($userId) {
            // Set session variables
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['role'] = 'student';
            $_SESSION['membership_type'] = 'basic';
            $_SESSION['login_time'] = time();
            
            setMessage('success', 'Registration successful! Welcome to RMMC Library!');
            redirect('1.userdashboard.php');
        } else {
            setMessage('error', 'Registration failed. Please try again.');
            redirect('0.2.php');
        }
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        setMessage('error', 'Registration failed. Please try again.');
        redirect('0.2.php');
    }
} else {
    redirect('0.2.php');
}
?>
=======
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = sanitizeInput($_POST['fullname'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        setMessage('error', 'All fields are required');
        redirect('0.2.php');
    }
    
    if (!validateEmail($email)) {
        setMessage('error', 'Please enter a valid email address');
        redirect('0.2.php');
    }
    
    if ($password !== $confirm_password) {
        setMessage('error', 'Passwords do not match');
        redirect('0.2.php');
    }
    
    if (strlen($password) < 6) {
        setMessage('error', 'Password must be at least 6 characters long');
        redirect('0.2.php');
    }
    
    if (strlen($username) < 3) {
        setMessage('error', 'Username must be at least 3 characters long');
        redirect('0.2.php');
    }
    
    try {
        $db = new Database();
        
        // Check if username or email already exists
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $existing = $db->fetchOne($sql, [$username, $email]);
        
        if ($existing) {
            setMessage('error', 'Username or email already exists');
            redirect('0.2.php');
        }
        
        // Create new user
        $userData = [
            'username' => $username,
            'email' => $email,
            'password' => hashPassword($password),
            'fullname' => $fullname,
            'role' => 'student',
            'membership_type' => 'basic',
            'membership_expiry' => date('Y-m-d', strtotime('+1 year'))
        ];
        
        $userId = $db->insert('users', $userData);
        
        if ($userId) {
            // Set session variables
            $_SESSION['user_id'] = $userId;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['role'] = 'student';
            $_SESSION['membership_type'] = 'basic';
            $_SESSION['login_time'] = time();
            
            setMessage('success', 'Registration successful! Welcome to RMMC Library!');
            redirect('1.userdashboard.php');
        } else {
            setMessage('error', 'Registration failed. Please try again.');
            redirect('0.2.php');
        }
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        setMessage('error', 'Registration failed. Please try again.');
        redirect('0.2.php');
    }
} else {
    redirect('0.2.php');
}
?>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
