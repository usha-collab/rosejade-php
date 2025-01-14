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

$response = ['status' => 'error', 'errors' => []];

// Input validation
function validateInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = validateInput($_POST['name']);
    $email = validateInput($_POST['email']);
    $contact = validateInput($_POST['contact']);
    $business_age = validateInput($_POST['business_age']);
    $agreement = isset($_POST['agreement']) ? true : false;

    // Validate inputs
    if (empty($name)) $response['errors']['name'] = "Name is required.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $response['errors']['email'] = "Valid email is required.";
    if (empty($contact) || !preg_match('/^\d+$/', $contact)) $response['errors']['contact'] = "Valid contact number is required.";
    if (empty($business_age)) $response['errors']['business_age'] = "Please select the age of the business.";
    if (!$agreement) $response['errors']['agreement'] = "You must agree to receive calls and emails.";

    if (!empty($response['errors'])) {
        echo json_encode($response);
        exit;
    }


    // Check for duplicate email
    $emailCheck = $conn->prepare("SELECT id FROM `request-call` WHERE email = ?");
    $emailCheck->bind_param("s", $email);
    $emailCheck->execute();
    $emailCheck->store_result();
    if ($emailCheck->num_rows > 0) {
        $response['errors']['email'] = "This email is already registered.";
    }
    $emailCheck->close();

    // Check for duplicate contact
    $contactCheck = $conn->prepare("SELECT id FROM `request-call` WHERE contact = ?");
    $contactCheck->bind_param("s", $contact);
    $contactCheck->execute();
    $contactCheck->store_result();
    if ($contactCheck->num_rows > 0) {
        $response['errors']['contact'] = "This contact number is already registered.";
    }
    $contactCheck->close();

    // Return errors if email or contact is not unique
    if (!empty($response['errors'])) {
        echo json_encode($response);
        exit;
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO `request-call` (name, email, contact, business_age) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $contact, $business_age);

    if ($stmt->execute()) {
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
            $mail->addAddress('anisha@difm.tech');
            $mail->isHTML(true);
            $mail->Subject = 'New Request Call Submission';
            $mail->Body = "
            <!DOCTYPE html>
            <html>
            <head>
                <title>New Request Call Submission</title>
            </head>
            <body>
                <div>
                    <h1 style='color: #d44467;'>New Request Call Received</h1>
                    <p>Dear Admin,</p>
                    <p>You have received a new 'Request a Call' submission. Here are the details:</p>
                    <table style='width: 100%; border-collapse: collapse;'>
                        <tr>
                            <td style='padding: 8px; border: 1px solid #ddd;'><strong>Name:</strong></td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$name</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px; border: 1px solid #ddd;'><strong>Email:</strong></td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$email</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px; border: 1px solid #ddd;'><strong>Contact Number:</strong></td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$contact</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px; border: 1px solid #ddd;'><strong>Business Age:</strong></td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>$business_age</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px; border: 1px solid #ddd;'><strong>Agreement:</strong></td>
                            <td style='padding: 8px; border: 1px solid #ddd;'>" . ($agreement ? 'Agreed' : 'Not Agreed') . "</td>
                        </tr>
                    </table>
                    <p>Please review and respond promptly.</p>
                    <p>Best Regards,<br><strong>Rose Jade INC Team</strong></p>
                </div>
            </body>
            </html>
            ";

            $mail->send();
            $response['status'] = 'success';
            $response['message'] = 'Your request has been submitted successfully!';
        } catch (Exception $e) {
            $response['message'] = 'Mailer Error: ' . $mail->ErrorInfo;
        }
    } else {
        $response['message'] = 'Failed to save your request. Please try again.';
    }

    $stmt->close();
    $conn->close();

    echo json_encode($response);
    exit;
}
?>
