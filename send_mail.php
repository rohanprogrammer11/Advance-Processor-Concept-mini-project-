<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader
require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'rohangiri050@gmail.com'; // Your Gmail
        $mail->Password = 'swny jkdv pyww eyxl'; // App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender and Recipient
        $mail->setFrom($email, $name);
        $mail->addAddress('rohangiri050@gmail.com'); // Your receiving email

        // Email Content
        $mail->Subject = 'New Contact Form Submission';
        $mail->Body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        // Send Email
        if ($mail->send()) {
            header("Location: contact.html?status=success"); // Redirect with success message
            exit();
        } else {
            header("Location: contact.html?status=error"); // Redirect with error message
            exit();
        }
    } catch (Exception $e) {
        header("Location: contact.html?status=error");
        exit();
    }
}
?>
