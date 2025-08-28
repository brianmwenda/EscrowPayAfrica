<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST["token"];
    $new_password = $_POST["new_password"];
    $confirm_new_password = $_POST["confirm_new_password"];

    // Validate new password and confirm new password
    if ($new_password !== $confirm_new_password) {
        echo '<script>alert("Passwords do not match. Please try again.");</script>';
    } else {
        // Update the password using the reset token
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $sql = "UPDATE users SET password = '$hashed_password', reset_token = NULL WHERE reset_token = '$token'";

        if ($conn->query($sql)) {
            echo '<script>alert("Password updated successfully. You can now login with your new password.");</script>';
        } else {
            echo "Error updating password: " . $conn->error;
        }
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>EscrowPayAfrica</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="img/png/logo-color.png" rel="icon">


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">


</head>
<style media="screen">
/* Reset default margin and padding */
body, h2, form {
    margin: 0;
    padding: 0;
}

/* Center content vertically and horizontally */
body {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100vh;
    background-color: #f4f4f4;
}

/* Style form container */
.formdiv2 {
    background-color: #fff;
    border-radius: 5px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    width: 80%; /* Adjust width as needed */
    max-width: 400px; /* Set maximum width */
}

/* Style form elements */
label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 3px;
    font-size: 14px;
    margin-bottom: 15px;
}

button {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 3px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

/* Media queries for responsiveness */
@media (max-width: 768px) {
    .formdiv {
        width: 90%;
        padding: 15px;
    }
}

</style>
<body>

  <header id="header" class="fixed-top">
    <div class="container">
      <div class="logo float-left">
              <a href="index.php" class="scrollto" id="log">Escrow<a href="index.php" style="color:#405394;" id="log">PayAfrica</a> </a>
      </div>
    </div>
  </header>

    <div class="formdiv2">
        <form action="resetpassform.php" method="post" enctype="multipart/form-data">
          <label for="">Change Password</label>
            <input type="hidden" name="token" value="<?php echo $_GET['token']; ?>">
            <input type="password" id="new_password" name="new_password" placeholder="Enter New Password" required>
            <input type="password" id="confirm_new_password" name="confirm_new_password" placeholder="Confirm New Password" required>
            <button type="submit">Update Password</button>
            <br>
            <a href="index.php">Back to login</a>
        </form>
    </div>

</body>
</html>
