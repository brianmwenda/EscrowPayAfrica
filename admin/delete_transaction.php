<?php
include '../config.php'; // Include your database configuration

// Check if form is submitted
if (isset($_POST['transaction_id'])) {
    $transactionId = $_POST['transaction_id'];

    // Delete the transaction from the database
    $sql = "DELETE FROM transactions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $transactionId);
    if ($stmt->execute()) {
        header("Location: adminhome.php"); // Redirect to transaction view page
    } else {
        echo "Error deleting transaction: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

$conn->close();
?>
