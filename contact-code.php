<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

include 'db.php';

// Initialize response
$response = ['status' => 'error', 'message' => '', 'errors' => []];

// Input validation function
function validateInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ob_start();
    $name = validateInput($_POST['name']);
    $email = validateInput($_POST['email']);
    $message = validateInput($_POST['message']);

    // Validate inputs
    if (empty($name)) {
        $response['errors']['name'] = "Name is required.";
    } elseif (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
        $response['errors']['name'] = "Only letters and spaces are allowed in the name.";
    }

    if (empty($email)) {
        $response['errors']['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['errors']['email'] = "Invalid email format.";
    }

    if (empty($message)) {
        $response['errors']['message'] = "Message is required.";
    }

    // Check for validation errors
    if (!empty($response['errors'])) {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Check if email already exists in the database
    $stmt = $conn->prepare("SELECT id FROM `contact-us` WHERE email = ?");
    if (!$stmt) {
        $response['message'] = 'Database error: ' . $conn->error;
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $response['errors']['email'] = "This email is already registered.";
        header('Content-Type: application/json');
        echo json_encode($response);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // Insert data into the database
    $stmt = $conn->prepare("INSERT INTO `contact-us` (name, email, message) VALUES (?, ?, ?)");
    if (!$stmt) {
        $response['message'] = 'Database error: ' . $conn->error;
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    $stmt->bind_param("sss", $name, $email, $message);

    if (!$stmt->execute()) {
        $response['message'] = 'Failed to insert data into the database.';
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Send email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'anisha@difm.tech'; 
        $mail->Password = 'glmg ytxr ycbw vaek'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('anisha@difm.tech', 'Rose Jade');
        $mail->addAddress('usha@difm.tech');
        $mail->isHTML(true);
        $mail->Subject = 'New Contact us Submission!';
        $mail->Body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f9f9f9;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    max-width: 600px;
                    margin: 20px auto;
                    background-color: #ffffff;
                    border: 1px solid #e0e0e0;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                }
                .header {
                    background-color: #d44467;
                    color: #ffffff;
                    text-align: center;
                    padding: 20px;
                    font-size: 20px;
                }
                .body {
                    padding: 20px;
                    color: #333333;
                    line-height: 1.6;
                }
                .body h4 {
                    margin-bottom: 10px;
                }
                .body p {
                    margin-bottom: 15px;
                }
                .details {
                    border: 1px solid #e0e0e0;
                    border-radius: 4px;
                    padding: 15px;
                    background-color: #f9f9f9;
                }
                .footer {
                    background-color: #d44467;
                    color: #ffffff;
                    text-align: center;
                    padding: 10px;
                    font-size: 12px;
                }
                .footer a {
                    color: #ffffff;
                    text-decoration: underline;
                }
                .footer a:hover {
                    color: #dddddd;
                }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    New Contact Form Submission
                </div>
                <div class='body'>
                <b>Dear Admin</b>
                    <h4>Details of the Customer:</h4>
                    <div class='details'>
                        <p><strong>Name:</strong> $name</p>
                        <p><strong>Email:</strong> $email</p>
                        <p><strong>Message:</strong></p>
                        <blockquote style='border-left: 4px solid #d44467; padding-left: 15px; margin: 10px 0; color: #555; font-style: italic;'>
                            $message
                        </blockquote>
                    </div>
                    <p>Please follow up with this inquiry as needed. If you have any questions about this email, contact the IT team.</p>
                </div>
                <div class='footer'>
                    &copy; " . date("Y") . " Rose Jade Inc. | <a href='https://test.rosejadeinc.com/'>Visit Website</a>
                </div>
            </div>
        </body>
        </html>
        ";
        
        

        if ($mail->send()) {
            $response['status'] = 'success';
            $response['message'] = 'Your message has been sent successfully!';
        } else {
            throw new Exception('Email sending failed.');
        }
    } catch (Exception $e) {
        $response['message'] = 'Mailer Error: ' . $mail->ErrorInfo;
    }

    $stmt->close();
    $conn->close();

    header('Content-Type: application/json');
    echo json_encode($response);
    ob_end_flush(); 
    exit;
}
?>
