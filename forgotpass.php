<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];

  // Check if the email exists in the database
  $sql = "SELECT * FROM users WHERE email = '$email'";
  $result = $conn->query($sql);

  if ($result->num_rows == 1) {
    // Generate a unique token for password reset
    $reset_token = generateToken();

    // Store the reset token in the database
    $sql = "UPDATE users SET reset_token = '$reset_token' WHERE email = '$email'";
    if ($conn->query($sql)) {
      // Send an email to the user with a password reset link
      $reset_link = "https://www.escrowpayafrica.com/resetpassform.php?token=$reset_token";
      $email_subject = "Password Reset";
      $email_body = "Click the following link to reset your password: $reset_link \n\n <a href='$reset_link'>Reset Password</a>";
      // mail($email, $email_subject, $email_body);

      include 'handle-reset-password.php';

      sendResetPasswordLink($email, $email_subject, $email_body) ? $_SESSION['message'] = 'A link to reset your password has been sent to your email.' : $_SESSION['message'] = 'Error sending email.';

      // echo '<script>alert("Password reset link has been sent to your email.");</script>';

    } else {
      echo "Error updating reset token: " . $conn->error;
    }
  } else {

    echo '<script>alert("No user found with that email.");</script>';
  }

  $conn->close();
}

function generateToken($length = 32)
{
  $randomBinary = random_bytes($length);
  $token = bin2hex($randomBinary);
  return $token;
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
  <link rel="stylesheet" href="forgetpass.css">

</head>

<body>

  <header id="header" class="fixed-top">
    <div class="container">
      <div class="logo float-left">
              <a href="#intro" class="scrollto" id="log">Escrow<a style="color:#405394;" id="log">PayAfrica</a> </a>
      </div>
    </div>
  </header>

  <div class="fomdiv">
    <form action="forgotpass.php" method="post" enctype="multipart/form-data">
      <label for="email">Enter the email used to register this account to reset your password.</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>
      <button type="submit">Reset Password</button>
      <br>
      <a href="login.php">Back to login</a>
    </form>
  </div>


  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-info">

            <h2>EscrowPayAfrica</h2>


            <p>
              Escrow Pay Africa is a leading provider of secure and efficient escrow services, dedicated to
              revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction,
              we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards
              and ensure that every transaction is marked by trust, reliability, and convenience.
            </p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="#about">About us</a></li>
              <li><a href="#services">Services</a></li>
              <li><a href="terms.php">Terms of service</a></li>
              <li><a href="policy.php">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-contact">
            <h4>Contact Us</h4>
            <p>
              Thika road, Ruaraka<br>
              Nairobi, 00100<br>
              Kenya <br>
              <strong>Phone:</strong> +254 701 017 044 <br>
              <strong>Email:</strong> info@escrowpayafrica.com<br>
            </p>

            <div class="social-links">
              <a href="#" class="twitter"><i class="fa fa-twitter"></i></a>
              <a href="#" class="facebook"><i class="fa fa-facebook"></i></a>
              <a href="#" class="instagram"><i class="fa fa-instagram"></i></a>
              <a href="#" class="linkedin"><i class="fa fa-linkedin"></i></a>
            </div>

          </div>

          <div class="col-lg-3 col-md-6 footer-newsletter">

            <h3> <img src="img/logo.png" alt=""> </h3>
            <p>*Funds held in escrow are protected until the transaction is successfully completed.*</p>

          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>EscrowPayAfrica</strong>. All Rights Reserved
      </div>
      <div class="credits">
        <!--
          All the links in the footer should remain intact.
          You can delete the links only if you purchased the pro version.
          Licensing information: https://bootstrapmade.com/license/
          Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=NewBiz
        -->
        Designed by <a href="https://www.softechguru.com">SofTech Guru</a>
      </div>
    </div>
  </footer><!-- #footer -->

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
  <!-- Uncomment below i you want to use a preloader -->
  <!-- <div id="preloader"></div> -->

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/mobile-nav/mobile-nav.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/counterup/counterup.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/isotope/isotope.pkgd.min.js"></script>
  <script src="lib/lightbox/js/lightbox.min.js"></script>
  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

  <script>
    // JavaScript code to display session message
    var message = '<?php echo isset($_SESSION["message"]) ? $_SESSION["message"] : "" ?>';
    if (message !== '') {
      alert(message);
      <?php unset($_SESSION["message"]); ?>
    }
  </script>


</body>

</html>
