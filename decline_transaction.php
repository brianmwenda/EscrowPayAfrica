<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php"); // Redirect to the login page if not logged in
    exit();
}

include 'config.php'; // Include your database configuration
include 'sms-services.php'; // Include your SMS API service
// Check if the transaction_id is provided via POST
if (isset($_POST['transaction_id'])) {
    $transaction_id = $_POST["transaction_id"];

           $sql = "SELECT * FROM transactions WHERE id = '$transaction_id'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $buyerName = $row['paidby'];
        $buyerPhoneNumber ='0' . $row['buyerPhoneNumber'];

        $sellerName = $row['sellerName'];
        $sellerPhoneNumber = '0' . $row['sellerPhoneNumber'];


                // Send SMS to the buyer
        $message1 = "Hello $buyerName, seller: ($sellerName : $sellerPhoneNumber) has declined your invitation. Please contact the seller for more details. Thankyou for choosing EscrowPayAfrica";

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

    // Check if the action is delete

        // Query to delete the payment (you might need to adjust this based on your database structure)
        $sql = "DELETE FROM transactions WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();

            // Check if the delete was successful
            if ($stmt->affected_rows > 0) {

                echo "<script>
              alert('invitations declined successfully!');
              window.location.href = 'invitation.php'; // Redirect using JavaScript
          </script>";



                exit();
            } else {
                // Error occurred while deleting the payment
                echo "<script>
              alert('Error occurred while declining invite!');
              window.location.href = 'invitation.php'; // Redirect using JavaScript
          </script>";
                exit();
            }
        } else {
            // Error occurred in the database query
            echo "<script>
              alert('Error occurred in the database query!');
              window.location.href = 'invitation.php'; // Redirect using JavaScript
          </script>";
            exit();
        }


}

$conn->close();
?>
