<<<<<<< HEAD
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        setMessage('error', 'Username and password are required');
        redirect('0.1.php');
    }
    
    try {
        $db = new Database();
        
        // Check if user exists
        $sql = "SELECT id, username, email, password, fullname, role, membership_type, is_active 
                FROM users 
                WHERE (username = ? OR email = ?) AND is_active = 1";
        $user = $db->fetchOne($sql, [$username, $username]);
        
        if ($user && verifyPassword($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['membership_type'] = $user['membership_type'];
            $_SESSION['login_time'] = time();
            
            setMessage('success', 'Login successful! Welcome back, ' . $user['fullname']);
            redirect('1.userdashboard.php');
        } else {
            setMessage('error', 'Invalid username or password');
            redirect('0.1.php');
        }
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        setMessage('error', 'Login failed. Please try again.');
        redirect('0.1.php');
    }
} else {
    redirect('0.1.php');
}
?>
=======
<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        setMessage('error', 'Username and password are required');
        redirect('0.1.php');
    }
    
    try {
        $db = new Database();
        
        // Check if user exists
        $sql = "SELECT id, username, email, password, fullname, role, membership_type, is_active 
                FROM users 
                WHERE (username = ? OR email = ?) AND is_active = 1";
        $user = $db->fetchOne($sql, [$username, $username]);
        
        if ($user && verifyPassword($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['membership_type'] = $user['membership_type'];
            $_SESSION['login_time'] = time();
            
            setMessage('success', 'Login successful! Welcome back, ' . $user['fullname']);
            redirect('1.userdashboard.php');
        } else {
            setMessage('error', 'Invalid username or password');
            redirect('0.1.php');
        }
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        setMessage('error', 'Login failed. Please try again.');
        redirect('0.1.php');
    }
} else {
    redirect('0.1.php');
}
?>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
