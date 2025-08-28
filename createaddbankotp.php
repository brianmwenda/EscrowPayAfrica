<?php
ob_start();
session_start();
include 'sms-services.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

include 'config.php'; // Include your database configuration

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$otp = rand(100000, 999999);

$stmt = $conn->prepare("UPDATE users SET otp = ? WHERE id = ?");
$stmt->bind_param("si", $otp, $_SESSION["user_id"]);

if ($stmt->execute()) {
    $stmt = $conn->prepare("SELECT phone, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $stmt->bind_result($phone_number, $email);

    if ($stmt->fetch()) {
        if ($phone_number == $_SESSION["seller-phone"]) {

            $message = "Use this OTP to verify your account: " . $otp . "\n\nRegards\nEscrow Pay Africa";
            sendSms($phone_number, $message);

            // Debugging alert
            // echo '<script>alert("' . $email . '");</script>';

            $reset_link = "https://www.escrowpayafrica.com/addbankotp.php";
            $email_subject = "Bank Details Verification";
            $email_body = $message;

            include 'handle-email-sms.php';

            sendemailsms($email, $email_subject, $email_body);

            echo "<script>
                  alert('Please verify you are the seller');
                window.location.href = 'addbankotp.php'; // Redirect using JavaScript
              </script>";
        } else {
            echo "<script>
                  alert('You\\'re not the seller!');
                  window.location.href = 'acceptdelivery.php'; // Redirect using JavaScript
              </script>";
        }
    } else {
        echo "Error: Unable to retrieve phone number from the database.";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
?>
