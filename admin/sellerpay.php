<?php
ob_start();
session_start();
// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php"); // Redirect to the login page if not logged in
    exit();
}

include '../config.php'; // Include your database configuration
include '../sms-services.php';

// Check if the transaction_id is provided via POST
if (isset($_POST["id"])) {
    $id = $_POST["id"];

    // Query transansaction details
    $sql = "SELECT * FROM bankdetails WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Send SMS to seller to notify them of payment made
    if ($result->num_rows === 1) {
        while ($row = $result->fetch_assoc()) {
            $sellername= $row['sellername'];
            $sellerPhoneNumber ='0' . $row['sellerPhone'];
            $item = $row['item'];
        }
    }

    // Query admin details
    $sql3 = "SELECT * FROM admin";
    $stmt = $conn->prepare($sql3);
    $stmt->execute();
    $result3 = $stmt->get_result();

    if ($result3->num_rows === 1) {
        while ($row3 = $result3->fetch_assoc()) {
            $adminName = $row3['name'];
            $adminPhoneNumber = '0' . $row3['phone'];
        }
    }

    include '../handle-email-sms.php';

    // Send SMS and email notifications
    $message1 = "Hello $sellername, your payment has been made. Please check your account. Contact us on 0702396416  \n\n How was your experience with us? Please rate us on Google https://g.page/r/CfTkSBOKOiEXEB0/review ";

    sendSMS($sellerPhoneNumber, $message1);

    $sql = "SELECT email FROM users WHERE phone = '$sellerPhoneNumber'";
    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();

        if ($row) {
            $email1 = $row['email'];
            $email_subject = "Transaction Notice";
            $email_body = $message1;

            sendemailsms($email1, $email_subject, $email_body);
        }
    }

    $message2 = "Hello $adminName, you have successfully made payment to ($sellername) for ($item)";
    sendSMS($adminPhoneNumber, $message2);

    $sql = "SELECT email FROM admin WHERE phone = '$adminPhoneNumber'";
    $result = $conn->query($sql);

    if ($result) {
        $row = $result->fetch_assoc();

        if ($row) {
            $email1 = $row['email'];
            $email_subject = "Transaction Notice";
            $email_body = $message2;

            sendemailsms($email1, $email_subject, $email_body);
        }
    }

    // Delete the record after all messages have been sent successfully
    $sql = "DELETE FROM bankdetails WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();

    echo "<script>
        alert('Payment to seller successful');
        window.location.href = 'payseller.php'; // Redirect using JavaScript
    </script>";

    $stmt->close();
    $conn->close();

} else {
    // Transaction ID not provided
    echo "<script>
        alert('Cannot find id!');
        window.location.href = 'payseller.php'; // Redirect using JavaScript
    </script>";
    exit();
}
?>
