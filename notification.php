<?php
include 'config.php';
// Fetch notifications based on the user ID
$userphone =  $_SESSION["user_phone_number"];
$sql = "SELECT * FROM transactions WHERE sellerPhone = $userphone AND accepted = 'no'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Display "Accept Invite" option
    echo '<a href="invitation.php">Accept Invite</a>';
} 

$conn->close();
?>
