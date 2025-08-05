<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

// Retrieve data from session or query string
$name = $_GET['name'] ?? $_SESSION['name'] ?? '';
$phone = $_GET['phone'] ?? $_SESSION['phone'] ?? '';
$visit_date = $_GET['visit_date'] ?? $_SESSION['visit_date'] ?? '';
$museum = $_GET['museum'] ?? $_SESSION['museum'] ?? '';
$adults = $_GET['adults'] ?? $_SESSION['adults'] ?? 0;
$children = $_GET['children'] ?? $_SESSION['children'] ?? 0;
$total = $_GET['total'] ?? $_SESSION['total'] ?? 0;

// Validate required fields
if (empty($name) || empty($phone) || empty($visit_date) || empty($museum)) {
    die("❌ Error: Missing required booking details.");
}

// Save booking to database
$conn = new mysqli("localhost", "root", "", "museumbooking");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$booking_reference = strtoupper(uniqid('REF'));
$booking_status = 'Confirmed';
$booking_date = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO bookings 
    (user_id, name, email, phone, visit_date, museum, adult_tickets, child_tickets, total_price, booking_reference, booking_status, booking_date) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("isssssiiisss", 
    $_SESSION['user_id'], $name, $_GET['email'], $phone, $visit_date, 
    $museum, $adults, $children, $total, 
    $booking_reference, $booking_status, $booking_date
);

if ($stmt->execute()) {
    $booking_id = $stmt->insert_id; // Get the booking ID for redirection
} else {
    echo "Error: " . $stmt->error;
    exit;
}

$stmt->close();
$conn->close();

// Redirect to chatbot with booking ID
header("Location: index.php?chatbot=1&booking_id=$booking_id");
exit;
?>
