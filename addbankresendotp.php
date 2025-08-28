<?php
session_start();

// Database connection
include 'config.php'; // Make sure this file contains a valid database connection.
include 'sms-services.php'; // Assuming this file contains the sendSms() function.

// Check if the 'buyer_phone' session variable is set
if (isset($_SESSION["buyer_phone"])) {
  $phone = '0' . $_SESSION["seller-phone"];


// Now $phone contains the modified phone number


    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there is exactly one user with the specified phone number
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $otp = $row['otp'];

        // Escape user input in the SMS message
        $message ="Use this OTP to verify your account: " . $otp . "\n\nRegards\nEscrow Pay Africa";

        // Call the sendSms() function to send the message
        sendSms($phone, $message);

        // send email starts
        // SQL query
        $sql = "SELECT email FROM users WHERE phone = '$phone'";
          $result = $conn->query($sql);

        // Check if a result was found
        if ($result) {
            $row = $result->fetch_assoc();

            if ($row) {
                $email1 = $row['email'];
                // echo '<script>alert("' . $email1 . '");</script>';
                $reset_link = "https://www.escrowpayafrica.com/addbankotp.php";
                $email_subject = "Bank Details Verification";
                $email_body = $message;

                // mail($email, $email_subject, $email_body);

                include 'handle-email-sms.php';

                sendemailsms($email1, $email_subject, $email_body);
            }
        }
        // send email end


         echo "<script>
            alert('Otp sent to seller phone number.');
            window.location.href = 'addbankotp.php'; // Redirect using JavaScript
        </script>";
    } else {
        // Handle the case where no user or multiple users with the same phone number are found.

         echo "<script>
            alert('Error: No user found or multiple users with the same phone number.');
            window.location.href = 'addbankotp.php'; // Redirect using JavaScript
        </script>";
    }
} else {
    // Handle the case where the 'buyer_phone' session variable is not set.

     echo "<script>
            alert('Error: 'seller_phone' session variable not set.');
            window.location.href = 'addbankotp.php'; // Redirect using JavaScript
        </script>";
}
?>
