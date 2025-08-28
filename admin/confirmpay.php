<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php"); // Redirect to the login page if not logged in
    exit();
}

include '../config.php'; // Include your database configuration
include '../sms-services.php';

// Check if the transaction_id is provided via POST
if (isset($_POST["transaction_id"])) {
    $transaction_id = $_POST["transaction_id"];
    $payment_id = $_POST["payment_id"];

    // Query to update the payment status (you might need to adjust this based on your database structure)
    $sql = "UPDATE payments SET confirmed = 'yes' WHERE id = ?";
    $stmt = $conn->prepare($sql);


    if ($stmt) {
        $stmt->bind_param("s", $payment_id);
        $stmt->execute();

        // Check if the update was successful
        if ($stmt->affected_rows > 0) {
            // Query transansaction details
            $sql = "SELECT * FROM transactions WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $transaction_id);
            $stmt->execute();
            $result = $stmt->get_result();

            // Query payment details
            $sql2 = "SELECT * FROM payments WHERE transaction_id = ?";
            $stmt = $conn->prepare($sql2);
            $stmt->bind_param("s", $transaction_id);
            $stmt->execute();
            $result2 = $stmt->get_result();

            // Query admin details
            $sql3 = "SELECT * FROM admin";
                $stmt = $conn->prepare($sql3);
                $stmt->execute();
                $result3 = $stmt->get_result();


            // Send SMS to buyer to notify them of payment confirmation
            if ($result->num_rows === 1) {
                while ($row = $result->fetch_assoc()) {
                    $buyerName = $row['paidby'];
                    $buyerPhoneNumber = '0' . $row['buyerPhoneNumber'];
                    $item = $row['item'];

                    $sellerName = $row['sellerName'];
                    $sellerPhoneNumber = '0' . $row['sellerPhoneNumber'];
                }
            }
            // Send SMS to buyer to notify them of payment confirmation
            if ($result2->num_rows === 1) {
                while ($row = $result2->fetch_assoc()) {
                   $verificationcode = $row['verification_code'];
                    $deliverypin = $row['delivery_pin'];

                }
            }

            // Send SMS to admin to notify them of payment completion
                if ($result3->num_rows === 1) {
                    while ($row = $result3->fetch_assoc()) {
                        $adminName = $row['name'];
                        $adminPhoneNumber = '0' . $row['phone'];
                    }
                }


            // Send SMS to buyer to notify them of payment confirmation
            $message1 = "Hello $buyerName, your payment for item: ($item) has been confirmed. We have informed the seller to begin delivery of your item. Please inspect the item and if satisfied, share this delivery pin: ($deliverypin) with the seller. DO NOT share the delivery pin before you inspect the item. The delivery pin releases your payment to the seller.";
            // die($message);
            sendSMS($buyerPhoneNumber, $message1);

            // send email starts
            // SQL query
            $sql = "SELECT email FROM users WHERE phone = '$buyerPhoneNumber'";
              $result = $conn->query($sql);

            // Check if a result was found
            if ($result) {
                $row = $result->fetch_assoc();

                if ($row) {
                    $email1 = $row['email'];
                    // echo '<script>alert("' . $email1 . '");</script>';
                    $reset_link = "https://www.escrowpayafrica.com/otp";
                    $email_subject = "Transaction Notice";
                    $email_body = $message1;

                    // mail($email, $email_subject, $email_body);

                    include '../handle-email-sms.php';

                    sendemailsms($email1, $email_subject, $email_body) ? $_SESSION['message'] = '' : $_SESSION['message'] = 'Error sending email.';
                }
            }
            // send email end


            // Send SMS to seller to notify them of payment confirmation
            $message2 = "Hello $sellerName, $buyerName has made payment for item: ($item). Kindly deliver the item as agreed. Once the item has been delivered, ask ($buyerName) for the DELIVERY PIN. The delivery pin will release payment to your account. Insert the delivery pin by clicking 'Delivery Pin' on the home page of the website https://www.escrowpayafrica.com/acceptdelivery.php DO NOT forget to ask for the delivery pin.";
            sendSMS($sellerPhoneNumber, $message2);

            // send email starts
            // SQL query
            $sql = "SELECT email FROM users WHERE phone = '$sellerPhoneNumber'";
              $result = $conn->query($sql);

            // Check if a result was found
            if ($result) {
                $row = $result->fetch_assoc();

                if ($row) {
                    $email1 = $row['email'];
                    // echo '<script>alert("' . $email1 . '");</script>';
                    $reset_link = "https://escrowpayafrica.com/otp";
                    $email_subject = "Transaction Notice";
                    $email_body = $message2;

                    // mail($email, $email_subject, $email_body);



                    sendemailsms($email1, $email_subject, $email_body);
                }
            }
            // send email end

            // Send SMS to admin
            $message3 = "Hello $adminName, you have confirmed payment for item: ($item) purchased by ($buyerName) from ($sellerName). The delivery pin is ($deliverypin) and payment verification code is ($verificationcode).";
            sendSMS($adminPhoneNumber, $message3);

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

            echo "<script>
              alert('Payment confirmed successfully!');
              window.location.href = 'completedpayments.php'; // Redirect using JavaScript
          </script>";

            // Payment confirmed successfully
            // header("Location: completedpayments.php"); // Redirect to a success page
            // exit();
        } else {
            // Error occurred while updating the payment status
            echo "<script>
              alert('Error occurred while updating the payment status!');
              window.location.href = 'completedpayments.php'; // Redirect using JavaScript
          </script>";
            exit();
        }
    } else {
        // Error occurred in the database query
        echo "<script>
              alert('Error occurred in the database query!');
              window.location.href = 'completedpayments.php'; // Redirect using JavaScript
          </script>";
        exit();
    }
} else {
    // Transaction ID not provided
    echo "<script>
              alert('Transaction ID not provided!');
              window.location.href = 'completedpayments.php'; // Redirect using JavaScript
          </script>";
    exit();
}

$conn->close();
