<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
}

include 'config.php'; // Include your database configuration
include 'sms-services.php';

// Check if the transaction_id is provided via POST

    $transaction_id = $_SESSION["transaction_id"];
    $payment_id = $_POST["payment_id"];


    // Query to update the payment status (you might need to adjust this based on your database structure)
   $sql = "UPDATE payments SET goods_delivered = CASE WHEN goods_delivered IS NULL THEN 'no' ELSE NULL END WHERE transaction_id = ?";

    $stmt = $conn->prepare($sql);

     $sql2 = "UPDATE transactions SET completed = 'yes', block = 'no'  WHERE id = ?";

    $stmt2 = $conn->prepare($sql2);


    if ($stmt && $stmt2) {
        $stmt->bind_param("s", $transaction_id);
        $stmt->execute();

        $stmt2->bind_param("s", $transaction_id);
        $stmt2->execute();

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
            $message1 = "Hello $buyerName, you have confirmed that you have received item: ($item). Thank you for choosing EscrowPayAfrica.\n\n How was your experience with us? Please rate us on Google https://g.page/r/CfTkSBOKOiEXEB0/review ";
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
                    $reset_link = "https://www.escrowpayafrica.com/otp.php";
                    $email_subject = "Transaction Notice";
                    $email_body = $message1;

                    // mail($email, $email_subject, $email_body);

                    include 'handle-email-sms.php';

                    sendemailsms($email1, $email_subject, $email_body);
                }
            }
            // send email end


            // Send SMS to seller to notify them of payment confirmation
            $message2 = "Hello $sellerName, $buyerName has confirmed that item: ($item) has been delivered. Payment will be sent via your prefered banking method. Note: Payments are made between 8am - 5pm. Thank you for choosing EscrowPayAfrica.";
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
                    $reset_link = "https://www.escrowpayafrica.com/otp.php";
                    $email_subject = "Transaction Notice";
                    $email_body = $message2;

                    // mail($email, $email_subject, $email_body);



                    sendemailsms($email1, $email_subject, $email_body) ;
                }
            }
            // send email end


            // Send SMS to admin
            $message3 = "Hello $adminName, buyer: ($buyerName) has received ($item) from seller: ($sellerName). Please use the seller phone number ($sellerPhoneNumber) to retrieve banking details at https://www.escrowpayafrica.com/admin/payseller.php Delivery pin was ($deliverypin)";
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
              alert('Please provide us with an account to transfer your funds to.');
              window.location.href = 'addbankdetails.php'; // Redirect using JavaScript
          </script>";

            // Payment confirmed successfully
            // header("Location: completedpayments.php"); // Redirect to a success page
            // exit();
        } else {
            echo "<script>
              alert('delivery confirmation failed!');
              window.location.href = 'acceptdelivery.php'; // Redirect using JavaScript
          </script>";
            exit();
        }
    } else {
        echo "<script>
              alert('Can not connect to database!');
              window.location.href = 'acceptdelivery.php'; // Redirect using JavaScript
          </script>";
        exit();
    }

$conn->close();
