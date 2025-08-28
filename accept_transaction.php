<?php
include 'config.php'; // Include your database configuration
include 'sms-services.php'; // Include your SMS API service

if (isset($_POST['transaction_id'])) {
    $transactionId = $_POST['transaction_id'];

    // Update the 'accepted' column in the transactions table to 'yes'
  $sql = "UPDATE transactions SET accepted = 'yes', block = 'yes' WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $transactionId);
    if ($stmt->execute()) {
        $sql = "SELECT * FROM transactions WHERE id = '$transactionId'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $buyerName = $row['paidby'];
        $buyerPhoneNumber = '0' . $row['buyerPhoneNumber'];
        $sellerName = $row['sellerName'];
        $sellerPhoneNumber = '0' . $row['sellerPhoneNumber'];
        $amount = number_format($row['amount']);

        // Send SMS to the buyer
        $message1 = "Hello $buyerName, seller: ($sellerName : $sellerPhoneNumber) has accepted your invitation. Please pay Ksh ($amount) to EscrowPayAfrica by clicking 'My Transactions' under your name. Use the link: https://www.escrowpayafrica.com/summary.php ";
        sendSms($buyerPhoneNumber, $message1);
        
     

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
                $reset_link = "https://escrowpayafrica.com/otp";
                $email_subject = "Transaction Notice";
                $email_body = $message1;

                // mail($email, $email_subject, $email_body);

                include 'handle-email-sms.php';

                sendemailsms($email1, $email_subject, $email_body);
            }
        }
        // send email end

        // Send SMS to the seller
        $message2 = "Hello $sellerName, you have accepted an invite from ($buyerName). Please wait for the buyer to pay ($amount) to EscrowPayAfrica. You will receive a notification as soon as the payment is done. Thank you for choosing EscrowPayAfrica.";
        sendSms($sellerPhoneNumber, $message2);

        // send email starts
        // SQL query
        $sql = "SELECT email FROM users WHERE phone = '$sellerPhoneNumber'";
          $result = $conn->query($sql);

        // Check if a result was found
        if ($result) {
            $row = $result->fetch_assoc();

            if ($row) {
                $email2 = $row['email'];
                // echo '<script>alert("' . $email1 . '");</script>';
                $reset_link = "https://www.escrowpayafrica.com/otp.php";
                $email_subject = "Transaction Notice";
                $email_body = $message2;

                // mail($email, $email_subject, $email_body);



                sendemailsms($email2, $email_subject, $email_body);
            }
        }
        // send email end

        echo "<script>
      alert('Invitation accepted. Thank you for your response.');
      window.location.href = 'invitation.php'; // Redirect using JavaScript
  </script>";
    } else {
        echo "Error updating transaction: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

$conn->close();
