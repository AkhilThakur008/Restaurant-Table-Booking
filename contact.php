<?php
// contact.php - Handle Contact Form
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = getDBConnection();
        
        // Validate and sanitize input
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $message = trim($_POST['message']);
        
        // Validate required fields
        if (empty($name) || empty($email) || empty($phone) || empty($message)) {
            throw new Exception('All fields are required');
        }
        
        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format');
        }
        
        // Insert contact message into database
        $sql = "INSERT INTO contacts (name, email, phone, message, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $phone, $message]);
        
        // Redirect with success message
        header('Location: index.html?contact=success');
        exit();
        
    } catch (Exception $e) {
        // Redirect with error message
        header('Location: index.html?contact=error&msg=' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('Location: index.html');
    exit();
}
?>