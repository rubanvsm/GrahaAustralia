<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php'; // Load PHPMailer
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if required fields are empty
    if (empty($_POST['user_name']) || empty($_POST['user_mail']) || empty($_POST['subject']) || empty($_POST['message'])) {
        echo "<script>alert('Error: All fields are required!');</script>";
        exit;
    }

    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hiterhitman@gmail.com'; 
        $mail->Password   = 'jwgh tqyq wrlf ohud'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom('hiterhitman@gmail.com', 'Ruban');
        $mail->addAddress('hiterhitman@gmail.com');  // Admin email address

        // Email content
        $mail->isHTML(false);
        $mail->Subject = "New Contact Form Submission from " . $_POST['user_name'];
        $mail->Body    = "Name: " . $_POST['user_name'] . "\n";
        $mail->Body   .= "Email: " . $_POST['user_mail'] . "\n";
        $mail->Body   .= "Subject: " . $_POST['subject'] . "\n";
        $mail->Body   .= "Message: " . $_POST['message'];

        // Send email
        $mail->send();

        // Redirect to the same page and reset form after successful email send
        
        header("Location: contact.php?status=success");
        exit; // Make sure to exit after the header redirect
    } catch (Exception $e) {
        echo "<script>alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
    }
} else {
    // If it's not a POST request, no need to handle the form
    echo "<script>alert('Invalid request.');</script>";
}
?>