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
if (isset($_POST["transaction_id"])) {
    $transaction_id = $_POST["transaction_id"];
    $payment_id = $_POST["payment_id"];

    // Query to update the payment status (you might need to adjust this based on your database structure)
    $sql = "UPDATE transactions SET declined = 'yes' WHERE id = ?";

    $stmt = $conn->prepare($sql);




    if ($stmt) {
        $stmt->bind_param("s", $transaction_id);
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


            // Send SMS to buyer to notify them delivery declined
            $message1 = "Hello $buyerName, you have successfully declined delivery for item: ($item). Please contact us using our customer support line (0702396412) if there is a dispute. Thank you for choosing EscrowPayAfrica.";
            // die($message);
            sendSMS($buyerPhoneNumber, $message1);

            // Send SMS to seller to notify them delivery declined
            $message2 = "Hello $sellerName, $buyerName has declined the delivery of item: ($item). Kindly contact our customer support line (0702396412) to resolve any disputes. Thank you for choosing EscrowPayAfrica.";
            sendSMS($sellerPhoneNumber, $message2);

            // Send SMS to admin delivery declined
            $message3 = "Hello $adminName, buyer: ($buyerName) has declined delivery of ($item) from seller: ($sellerName). Delivery pin was ($deliverypin)";
            sendSMS($adminPhoneNumber, $message3);

            echo "<script>
              alert('You have successfully declined delivery');
              window.location.href = 'acceptdelivery.php'; // Redirect using JavaScript
          </script>";

            // Payment confirmed successfully
            // header("Location: completedpayments.php"); // Redirect to a success page
            // exit();
        } else {
            echo "<script>
              alert('delivery decline failed!');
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
} else {
    // Transaction ID not provided
    echo "<script>
              alert('Can not find transaction id!');
              window.location.href = 'acceptdelivery.php'; // Redirect using JavaScript
          </script>";
    exit();
}

$conn->close();
