<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Database connection
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if (!$email) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email format']);
        exit;
    }

    // Sanitize email to prevent SQL injection
    $email = $conn->real_escape_string($email);

    // Check if email already exists
    $query = "SELECT id FROM subscribers WHERE email = '$email'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email is already subscribed']);
        exit;
    }

    // Insert email into the database
    $query = "INSERT INTO subscribers (email) VALUES ('$email')";
    if ($conn->query($query) === TRUE) {
        // Send confirmation email using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'anisha@difm.tech'; 
            $mail->Password = 'glmg ytxr ycbw vaek'; 
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
    
            $mail->setFrom('anisha@difm.tech', 'Rose Jade');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Welcome to Rose Jade - Subscription Confirmed!';
            $mail->Body = "
                <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; }
                            .container { padding: 20px; }
                            .header { font-size: 24px; color: #d44467; }
                            .content { font-size: 16px; line-height: 1.5; }
                            .footer { margin-top: 20px; font-size: 14px; color: #d44467; }
                        </style>
                    </head>
                    <body>
                        <div class='container'>
                            <div class='header'>Welcome to Rose Jade Inc.!</div>
                            <div class='content'>
                                <p>Thank you for subscribing to our newsletter. We're excited to have you with us!</p>
                                <p><strong>Here’s what you’ll gain access to:</strong></p>
                                <ul>
                                    <li>Expert Advice: Insights to make smarter financial decisions.</li>
                                    <li>News Highlights: Stay on top of the latest financial trends and updates.</li>
                                    <li>Exclusive Offers: Access to premium content and resources.</li>
                                </ul>
                                <p>If you have any questions or feedback, feel free to contact us at 
                                <a href='mailto:info@rosejadeinc.com'>info@rosejadeinc.com</a>.</p>
                                <p>Welcome aboard!</p>
                            </div>
                            <div class='footer'>
                                <p>Best regards,</p>
                                <p><strong>The Rose Jade Team</strong></p>
                            </div>
                        </div>
                    </body>
                </html>
            ";

            // Send the email
            $mail->send();

            echo json_encode(['status' => 'success', 'message' => 'Subscription successful and email sent']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => 'Subscription successful, but email failed to send: ' . $mail->ErrorInfo]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save subscription: ' . $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

// Close connection
$conn->close();
