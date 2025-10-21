<?php
// process_booking.php - Handle Table Booking
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo = getDBConnection();
        
        // Validate and sanitize input
        $customer_name = trim($_POST['customer_name']);
        $customer_email = trim($_POST['customer_email']);
        $customer_phone = trim($_POST['customer_phone']);
        $party_size = (int)$_POST['party_size'];
        $booking_date = $_POST['booking_date'];
        $booking_time = $_POST['booking_time'];
        $selected_items = trim($_POST['selected_items']);
        $special_requests = trim($_POST['special_requests']);
        $total_price = (float)$_POST['total_price'];
        
        // Validate required fields
        if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || 
            empty($party_size) || empty($booking_date) || empty($booking_time)) {
            throw new Exception('All required fields must be filled');
        }
        
        // Validate email
        if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format');
        }
        
        // Validate date (must be today or future)
        $booking_datetime = DateTime::createFromFormat('Y-m-d', $booking_date);
        $today = new DateTime();
        if ($booking_datetime < $today) {
            throw new Exception('Booking date cannot be in the past');
        }
        
        // Generate booking ID
        $booking_id = 'BK' . date('Ymd') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        // Insert booking into database
        $sql = "INSERT INTO bookings (booking_id, customer_name, customer_email, customer_phone, 
                party_size, booking_date, booking_time, selected_items, special_requests, 
                total_price, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed', NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $booking_id, $customer_name, $customer_email, $customer_phone,
            $party_size, $booking_date, $booking_time, $selected_items,
            $special_requests, $total_price
        ]);
        
        // Send confirmation email (optional)
        sendConfirmationEmail($customer_email, $customer_name, $booking_id, $booking_date, $booking_time);
        
        echo json_encode([
            'success' => true,
            'message' => 'Booking confirmed successfully!',
            'booking_id' => $booking_id
        ]);
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

function sendConfirmationEmail($email, $name, $booking_id, $date, $time) {
    $subject = "MyMeal - Booking Confirmation";
    $message = "
    <html>
    <head>
        <title>Booking Confirmation</title>
    </head>
    <body>
        <h2>Dear $name,</h2>
        <p>Thank you for booking with MyMeal!</p>
        <p><strong>Booking Details:</strong></p>
        <ul>
            <li>Booking ID: $booking_id</li>
            <li>Date: $date</li>
            <li>Time: $time</li>
        </ul>
        <p>We look forward to serving you!</p>
        <p>Best regards,<br>MyMeal Team</p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: noreply@mymeal.com' . "\r\n";
    
    mail($email, $subject, $message, $headers);
}
?>