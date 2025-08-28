<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php"); // Redirect to the login page if not logged in
    exit();
}

include '../config.php'; // Include your database configuration

// Check if the transaction_id is provided via POST
if (isset($_POST["transaction_id"])) {
    $transaction_id = $_POST["transaction_id"];

    // Query to update the payment status (you might need to adjust this based on your database structure)
    $sql = "UPDATE payments SET confirmed = 'no' WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $transaction_id);
        $stmt->execute();

        // Check if the update was successful
        if ($stmt->affected_rows > 0) {
            // Payment confirmed successfully
            header("Location: completedpayments.php"); // Redirect to a success page
            exit();
        } else {
            // Error occurred while updating the payment status
            header("Location: confirmpayment.php?error=1"); // Redirect with an error message
            exit();
        }
    } else {
        // Error occurred in the database query
        header("Location: confirmpayment.php?error=2"); // Redirect with an error message
        exit();
    }
} else {
    // Transaction ID not provided
    header("Location: confirmpayment.php?error=3"); // Redirect with an error message
    exit();
}

$conn->close();
?>
