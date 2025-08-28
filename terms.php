<?php
session_start();
// Check if user is logged in
// if (!isset($_SESSION["user_id"])) {
//   header("Location: index.php"); // Redirect to login page if not logged in
//   exit();
// }

include 'config.php'; // Include your database configuration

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
  <script>
    function showTransactionDetails(transactionType) {
      // Hide all transaction details divs
      var transactionDetailsDivs = document.querySelectorAll('.transaction-details');
      for (var i = 0; i < transactionDetailsDivs.length; i++) {
        transactionDetailsDivs[i].classList.remove('active');
      }

      // Show the selected transaction details div
      document.querySelector('#' + transactionType + '-details').classList.add('active');
    }
  </script>
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8NS91EV93N"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8NS91EV93N');
</script>

<body>

  <header id="header" class="fixed-top">
    <div class="container">
      <div class="logo float-left">
        <a href="index.php#intro" class="scrollto" id="log">Escrow<a href="index.php#intro" style="color:#405394;" id="log">PayAfrica</a> </a>

      </div>
      <nav class="main-nav float-right d-none d-lg-block">
        <ul>
          <li><a href="index.php#intro">Home</a></li>
          <li><a href="transact.php">Start Transaction</a></li>
          <li><a href="acceptdelivery.php">Finish Transaction</a></li>
          <li><a href="index.php#about">About</a></li>
          <li><a href="index.php#services">Services</a></li>
          <li><a href="index.php#contact">Contact</a></li>
          <li class="drop-down" style="background-color:#007bff;border-radius:10px;color:white;"><a><i class="uil uil-users-alt" style="color:#405394;"></i><?php echo $_SESSION["user_name"]; ?></a>
            <ul>
              <li><a href="summary.php">My transactions</a></li>
              <li><a href="invitation.php">My invitations</a></li>
              <li><a href="admin/adminhome.php">Admin</a></li>
              <li><a href="logout.php">Log Out</a></li>
            </ul>
          </li>

        </ul>
      </nav>
    </div>
  </header>

   <br><br><br><br>

  <div class="titl">
 <p>Terms of Service <br> Last Updated: 12 September 2023</p>

  </div>

  <div class="titl3">
<h3>1. Introduction</h3>
<p>
Welcome to EscrowPayAfrica, a service provided by EPA Escrow Services ("EPA," "we," "us," or "our"). These Terms and Conditions ("Terms") govern your use of our escrow services via the website located at escrowpayafrica.com (the "Website"). By using the Website and our escrow services, you agree to comply with these Terms and any additional terms and policies referenced herein. If you do not agree to these Terms, please do not use our services.

</p>

<h3>
    2. Definitions
</h3>
<li>
    "Buyer" refers to the party purchasing goods or services.
</li>
<li>
    "Seller" refers to the party selling goods or services.
</li>
<li>
    "Escrow Account" refers to the temporary holding account managed by EPA to facilitate the escrow transaction.
</li>
<li>
    "Escrow Services" refer to the services provided by EPA Escrow Services for the secure handling of funds during a transaction.
</li>
<li>
    "Transaction" refers to the agreement between the Buyer and Seller facilitated by the Website.
</li>

<h3>3. Use of Escrow Services</h3>
<h4>3.1 Eligibility</h4>
<p>
    You must be at least 18 years old and capable of forming a legally binding contract under Kenyan law to use our Escrow Services. If you are using our services on behalf of a business entity, you represent that you have the authority to bind that entity to these Terms.
</p>
<h4>3.2 Account Registration</h4>
<p>
    To use our Escrow Services, you may need to create an account on our Website. You agree to provide accurate, current, and complete information during the registration process and to keep your account information updated. You are responsible for maintaining the security of your account credentials.
</p>


<h4>3.3 Escrow Transaction</h4>
<p>

When a Buyer and Seller agree to use our Escrow Services for a transaction, both parties must provide the necessary information and funds as requested by EPA. Funds will be held in the Escrow Account until the terms of the transaction are fulfilled, as outlined in the specific transaction agreement.
</p>

<h4>3.4 Dispute Resolution</h4>
<p>
    In the event of a dispute between the Buyer and Seller regarding the transaction, both parties agree to cooperate with EPA in reaching a resolution. EPA will make reasonable efforts to mediate and resolve disputes. If a resolution cannot be reached, funds in the Escrow Account may be released as determined by Kenyan law and the terms of the transaction agreement.
</p>


<h3>4. Fees</h3>
<p>
    EPA Escrow Services charges fees for the use of our services. These fees will be clearly disclosed to you before you initiate a transaction. By using our services, you agree to pay any applicable fees.
</p>


<h3>5. Privacy and Data Security</h3>
<p>
    Please review our Privacy Policy to understand how we collect, use, and protect your personal information when you use our services.
</p>


<h3>6. Termination</h3>
<p>
    EPA Escrow Services reserves the right to terminate or suspend your account and access to our services at our discretion, with or without cause.
</p>


<h3>7. Limitation of Liability</h3>
<p>

To the extent permitted by applicable law, EPA Escrow Services shall not be liable for any direct, indirect, incidental, special, consequential, or punitive damages arising out of or in connection with your use of our services.
</p>

<h3>8. Governing Law and Jurisdiction</h3>
<p>
   These Terms and any dispute arising from your use of our services shall be governed by and construed in accordance with the laws of Kenya. Any legal action or proceeding related to these Terms shall be brought exclusively in the courts located in Nairobi, Kenya.
</p>


<h3>9. Contact Information</h3>
<p>
    If you have any questions or concerns about these Terms or our services, please contact us at <strong>info@escrowpayafrica.com</strong>.
By using our Escrow Services, you acknowledge that you have read, understood, and agreed to these Terms and our Privacy Policy. These Terms constitute a binding agreement between you and EPA Escrow Services.
</p>






  </div>
  <br><br>


<!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-info">

            <h2>EscrowPayAfrica</h2>


            <p>Escrow Pay Africa is a leading provider of secure and efficient escrow services, dedicated to revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction, we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards and ensure that every transaction is marked by trust, reliability, and convenience.</p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="index.php">Home</a></li>
              <li><a href="index.php#about">About us</a></li>
              <li><a href="index.php#services">Services</a></li>
              <li><a href="terms.php">Terms of service</a></li>
              <li><a href="policy.php">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 footer-contact">
            <h4>Contact Us</h4>
            <p>
              Milestone Business Centre 2nd Floor, Ridgeways Total Petrol Station, Suite C8, Kiambu Road.<br>
              Nairobi, 00100<br>
              Kenya <br>
              <strong>Phone:</strong> +1 5589 55488 55<br>
              <strong>Email:</strong> info@example.com<br>
            </p>

            <div class="social-links">
              <a href="https://x.com/escrowpayafrica?s=11" class="twitter"><i class="fa fa-twitter"></i></a>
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
</body>

</html>
