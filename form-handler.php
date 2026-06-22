<?php
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Load PHPMailer classes
require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Sanitize helper
function sanitize($value) {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

// Collect & sanitize inputs
$fullName    = sanitize($_POST['full_name'] ?? '');
$company     = sanitize($_POST['company_name'] ?? '');
$email       = sanitize($_POST['work_email'] ?? '');
$phone       = sanitize($_POST['phone_number'] ?? '');
$interest    = sanitize($_POST['area_of_interest'] ?? '');
$message     = sanitize($_POST['message'] ?? '');

$errors = [];

// Validate required fields
if (empty($fullName)) {
    $errors[] = 'Full Name is required.';
}

if (empty($company)) {
    $errors[] = 'Company Name is required.';
}

if (empty($email)) {
    $errors[] = 'Work Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($interest)) {
    $errors[] = 'Please select a valid area of interest.';
}

// Return errors if any
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// Prepare PHPMailer
$mail = new PHPMailer(true);

try {
    // --------------------------------------------------------
    // GMAIL SMTP CONFIGURATION
    // --------------------------------------------------------
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Uncomment for debugging
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    
    // REPLACE these with your actual Gmail account and App Password
    $mail->Username   = 'nevasai2025@gmail.com'; // Your Gmail address
    $mail->Password   = 'uakj hhjx slrg qwek'; // Must be an App Password, not regular password
    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
    $mail->Port       = 465;

    // Recipients
    $mail->setFrom($mail->Username, 'Nevas Technologies Website');
    $mail->addAddress('john@nevastech.com');     // Where you want to receive the leads
    $mail->addReplyTo($email, $fullName);

    // Content
    $mail->isHTML(false); // Plain text email is often better for forms
    $mail->Subject = 'New Lead from Website: ' . $fullName . ' (' . $company . ')';
    
    $body    = "You have received a new consultation request from the Nevas Technologies website.\n\n";
    $body   .= "Full Name:        {$fullName}\n";
    $body   .= "Company Name:     {$company}\n";
    $body   .= "Work Email:       {$email}\n";
    $body   .= "Phone Number:     " . ($phone ?: 'Not provided') . "\n";
    $body   .= "Area of Interest: {$interest}\n";
    $body   .= "Message:\n" . ($message ?: 'No message provided') . "\n";
    
    $mail->Body = $body;

    // Send
    $mail->send();
    echo json_encode([
        'success' => true,
        'message' => 'Thank you, ' . $fullName . '! We\'ll be in touch within 24 hours.'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    // In production, you might want to log $mail->ErrorInfo instead of showing it to the user
    echo json_encode([
        'success' => false,
        'message' => 'We could not send your message right now. Please try again or email us directly at info@nevastech.com.'
    ]);
}
