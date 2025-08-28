<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $otp = $_POST["otp"];

    $sql = "SELECT * FROM users WHERE otp = '$otp'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $sql = "UPDATE users SET addbankotpverified	 = 1 WHERE otp = $otp";
        $conn->query($sql);


        echo "<script>
              // alert('Verification successfully');
              window.location.href = 'accept.php'; // Redirect using JavaScript
          </script>";
        exit();
    } else {
        echo '<script>alert("Invalid OTP token");</script>';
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
     <link rel="stylesheet" href="summary.css">

</head>


<body>
  <div class="preloader2" id="loader2">
       <div class="loader2">Processing...</div>
   </div>

    <header id="header" class="fixed-top">
        <div class="container">
            <div class="logo float-left">
                <a href="" class="scrollto" id="log">Escrow<a href="" style="color:#405394;" id="log">PayAfrica</a> </a>
            </div>
             <nav class="main-nav float-right d-none d-lg-block">
        <ul>
          <!--<li><a href="">Home</a></li>-->
          <!--<li><a href="">Start Transaction</a></li>-->
          <!--<li><a href="">Accept Delivery</a></li>-->
          <!--<li><a href="">About Us</a></li>-->
          <!--<li><a href="">Services</a></li>-->
          <!--<li><a href="">Contact Us</a></li>-->
          <li class="drop-down" style="background-color:#007bff;border-radius:10px;color:white;"><a><i class="uil uil-users-alt" style="color:#405394;"></i>My Account</a>
             <ul>

              <li><a href="index.php">LogIn</a></li>


            </ul>
          </li>

        </ul>
      </nav><!-- .main-nav -->
        </div>
    </header>
    <br><br><br><br>

  <!--       <div class="titl">-->


  <!--</div>-->

    <div class="tablecontainer">
        <p> We sent you an OTP to your phone; use it to verify below.</p>

        <div class="code-input">
        <form id="firstform" action="addbankotp.php" method="post" enctype="multipart/form-data">

            <input type="text" name="otp" placeholder="Enter OTP" required><br>
            <button type="submit" onclick='showPreloader()'>Verify</button>

        </form>
        <br>
        <form action="addbankresendotp.php" method="post" enctype="multipart/form-data">
            <button id="resendbtn" type="submit" onclick='showPreloader()'>Resend</button>
        </form>
        </div>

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
              EscrowPay Africa is a leading provider of secure and efficient escrow services, dedicated to
              revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction,
              we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards
              and ensure that every transaction is marked by trust, reliability, and convenience.
            </p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="">Home</a></li>
              <li><a href="">About us</a></li>
              <li><a href="">Services</a></li>
              <li><a href="">Terms of service</a></li>
              <li><a href="">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-contact">
            <h4>Contact Us</h4>
            <p>
              Milestone Business Centre 2nd Floor, Ridgeways Total Petrol Station, Suite C8, Kiambu Road.<br>
              Nairobi, 00100<br>
              Kenya <br>
              <strong>Phone:</strong> +254 701 017 044 <br>
              <strong>Email:</strong> info@escrowpayafrica.com<br>
            </p>

             <div class="social-links">
              <a href="https://twitter.com/escrowpayafrica" class="twitter"><i class="fa fa-twitter"></i></a>
              <!--<a href="#" class="facebook"><i class="fa fa-facebook"></i></a>-->
              <a href="https://www.instagram.com/escrowpayafrica/?igshid=MzRlODBiNWFlZA%3D%3D" class="instagram"><i class="fa fa-instagram"></i></a>
              <a href="https://www.linkedin.com/company/escrowpayafricalinkedin/" class="linkedin"><i class="fa fa-linkedin"></i></a>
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

</body>

</html>
<script>
        document.getElementById("loader2").style.display = "none";
        function showPreloader() {
            document.getElementById("loader2").style.display = "";
            // You can perform form submission here
            // For example, you can use AJAX to submit the form data to the server
            // After the form submission is complete, hide the preloader



        }
    </script>
