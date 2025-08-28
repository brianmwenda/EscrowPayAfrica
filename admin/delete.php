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

    // Check if the action is delete

        // Query to delete the payment (you might need to adjust this based on your database structure)
        $sql = "DELETE FROM payments WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $transaction_id);
            $stmt->execute();

            // Check if the delete was successful
            if ($stmt->affected_rows > 0) {
                // Payment deleted successfully
                header("Location: completedpayments.php"); // Redirect to a success page
                exit();
            } else {
                // Error occurred while deleting the payment
                echo "<script>
              alert('Error occurred while deleting the payment!');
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


}

$conn->close();
?>
