<<<<<<< HEAD
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    
    if (empty($email)) {
        $_SESSION['error'] = 'Email address is required';
        header('Location: 0.6.php');
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address';
        header('Location: 0.6.php');
        exit();
    }
    
    // In a real app, you would send a password reset email here
    // For now, we'll just show a success message
    $_SESSION['success'] = 'Password reset instructions have been sent to your email address.';
    header('Location: 0.1.php');
    exit();
} else {
    header('Location: 0.6.php');
    exit();
}
?>
=======
<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    
    if (empty($email)) {
        $_SESSION['error'] = 'Email address is required';
        header('Location: 0.6.php');
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Please enter a valid email address';
        header('Location: 0.6.php');
        exit();
    }
    
    // In a real app, you would send a password reset email here
    // For now, we'll just show a success message
    $_SESSION['success'] = 'Password reset instructions have been sent to your email address.';
    header('Location: 0.1.php');
    exit();
} else {
    header('Location: 0.6.php');
    exit();
}
?>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
