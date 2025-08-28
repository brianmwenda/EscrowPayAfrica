<?php
ob_start();
session_start();
// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: payment_page.php"); // Redirect to login page if not logged in
    exit();
}

include 'config.php'; // Include your database configuration
include 'sms-services.php'; // Include your SMS API
$transactionId = $_SESSION["transaction_id"];

if (isset($_POST['completepay'])) {
    $deliverypin = $_POST['delivery_code'];
    // Check if the username or phone number already exists in the database
  $deliverypinExistsQuery = "SELECT * FROM payments WHERE delivery_pin = '$deliverypin' AND transaction_id = '$transactionId'";
  $deliverypinResult = $conn->query($deliverypinExistsQuery);
  if ($deliverypinResult->num_rows > 0) {
      echo "<script>alert('delivery pin already taken. Please go back and start the payment process again.')</script>";
  }else{



        $item = $_SESSION["item"];
        // Update completed field to "yes"
        $updateSql = "UPDATE transactions SET goodpaid = 'yes' WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("s", $transactionId);

        if ($updateStmt->execute()) {
            // Insert verification form data into database
            $paymentMethod = $_POST['payment_method'];
            $verificationCode = $_POST['verification_code'];
            $bankname = $_POST['accountname'];
            $payDate = $_POST['paydate'];
            $deliverypin = $_POST['delivery_code'];

            $insertSql = "INSERT INTO payments (item, delivery_pin, transaction_id, payment_method, verification_code, bankname, paydate) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("sssssss", $item, $deliverypin, $transactionId, $paymentMethod, $verificationCode, $bankname, $payDate);

            if ($insertStmt->execute()) {
                // Successfully inserted verification data
                // Send SMS to seller to notify them of payment completion
                $sql = "SELECT * FROM transactions WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $transactionId);
                $stmt->execute();
                $result = $stmt->get_result();

                // Send SMS to seller to notify them of payment completion
                if ($result->num_rows === 1) {
                    while ($row = $result->fetch_assoc()) {
                        $sellerName = $row['sellerName'];
                        $sellerPhoneNumber = '0' . $row['sellerPhoneNumber'];
                        $buyerName = $row['paidby'];
                        $buyerPhoneNumber = '0' . $row['buyerPhoneNumber'];
                    }
                }

                // // Send SMS to seller to notify them of payment completion
                // $message1 = "Hello $sellerName, a payment has been made for item: ($item) by buyer: ($buyerName). Kindly wait for EscrowPayAfrica to confirm the payment. You may login to your account in the transaction history tab to view the details. https://www.escrowpayafrica.com/summary.php";
                // sendSms($sellerPhoneNumber, $message1);

                // Send SMS to buyer to notify them of payment completion
                $message2 = "Hello $buyerName, you have successfully made a payment for item : ($item) to EscrowPayAfrica. Kindly wait for EscrowPayAfrica to confirm the payment. We will notify the seller of the payment. You may login to your account to view the details by clicking your name then 'my transactions' tab. Alternatively you can use the direct link https://www.escrowpayafrica.com/summary.php ";
                sendSms($buyerPhoneNumber, $message2);
                // send email startsS
                // SQL query
                $sql = "SELECT email FROM users WHERE phone = '$buyerPhoneNumber'";
                  $result = $conn->query($sql);

                // Check if a result was found
                if ($result) {
                    $row = $result->fetch_assoc();

                    if ($row) {
                        $email1 = $row['email'];
                        // echo '<script>alert("' . $email1 . '");</script>';
                        $reset_link = "https://escrowpayafrica.com/otp.php";
                        $email_subject = "Transaction Notice";
                        $email_body = $message2;

                        // mail($email, $email_subject, $email_body);

                        include 'handle-email-sms.php';

                        sendemailsms($email1, $email_subject, $email_body);
                    }
                }
                // send email end

                // Query admin details
                $sql = "SELECT * FROM admin";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $result = $stmt->get_result();

                // Send SMS to admin to notify them of payment completion
                if ($result->num_rows === 1) {
                    while ($row = $result->fetch_assoc()) {
                        $adminName = $row['name'];
                        $adminPhoneNumber = '0' . $row['phone'];
                    }
                }

                $message3 = "Hello $adminName, a payment has been made for item: $item by buyer: ($buyerName) to seller: ($sellerName). The verification code is: ($verificationCode). Please login to the admin portal and confirm the details: https://www.escrowpayafrica.com/admin/completedpayments.php ";
                sendSms($adminPhoneNumber, $message3);

                // send email starts
                // SQL query
                $sql = "SELECT email FROM admin WHERE phone = '$adminPhoneNumber'";
                  $result = $conn->query($sql);

                // Check if a result was found
                if ($result) {
                    $row = $result->fetch_assoc();

                    if ($row) {
                        $email1 = $row['email'];
                        // echo '<script>alert("' . $email1 . '");</script>';
                        $reset_link = "https://www.escrowpayafrica.com/otp.php";
                        $email_subject = "Transaction Notice";
                        $email_body = $message3;

                        // mail($email, $email_subject, $email_body);



                        sendemailsms($email1, $email_subject, $email_body);
                    }
                }
                // send email end

                // Redirect to a success page or perform other actions
                header("Location: summary.php");
                exit();
            } else {
                // Error inserting verification data
                echo "Error inserting verification data: " . $insertStmt->error;
            }
        } else {
            // Error updating completed field
            echo "Error updating completed field: " . $updateStmt->error;
        }

        $updateStmt->close();
        $insertStmt->close();

  }
}
