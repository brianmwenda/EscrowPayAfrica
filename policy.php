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
 <p>Privacy Policy <br> Last Updated: 12 September 2023</p>

  </div>

  <div class="titl3">
<h3>1. Introduction</h3>
<p>
Welcome to EscrowPayAfrica, a service provided by EPA Escrow Services ("EPA," "we," "us," or "our"). This Privacy Policy outlines how we collect, use, disclose, and protect your personal information when you use our website located at escrowpayafrica.com (the "Website") and our escrow services. We are committed to safeguarding your privacy, and we encourage you to read this Privacy Policy carefully to understand how your information is handled.

</p>


<h3>2. Information We Collect</h3>
<h4>2.1 Personal Information</h4>
<p>
    When you use our Escrow Services or interact with the Website, we may collect the following types of personal information: <br>
    <li>Contact Information: Your name, email address and phone number.</li>
    <li>Account Information: Information provided during account registration, including email and password.</li>
    <li>Transaction Information: Details related to escrow transactions, including transaction amount, goods or services involved, and transaction history.</li>
    <li>Communication Information: Records of your communication with EPA, including emails, chat logs, and customer support inquiries.</li>
</p>
<h4>2.2 Automatically Collected Information</h4>
<p>
 We may also collect certain information automatically when you visit the Website, including:<br>

 <li>Device Information: Information about the device you use to access our Website, such as your IP address, browser type, and operating system.</li>
  <li>Usage Information: Information about your use of the Website, including pages visited, actions taken, and referral sources.</li>

</p>


<h3>3. How We Use Your Information</h3>
<p>
We use the information we collect for the following purposes: <br>
<li>To provide and maintain our Escrow Services.</li>
<li>To verify your identity and process transactions.</li>
<li>To communicate with you regarding your transactions and account.</li>
<li>To improve and enhance our Website and services.</li>
<li>To respond to your inquiries and provide customer support.</li>
<li>To comply with legal obligations and resolve disputes.</li>


</p>

<h3>4. Information Sharing</h3>
<p>
    We may share your personal information in the following circumstances: <br>
    <li>With Sellers and Buyers for the purpose of facilitating escrow transactions.</li>
    <li>With service providers and partners who assist us in delivering our services.</li>
    <li>In response to legal requests, such as subpoenas or court orders.</li>
    <li>To protect our rights, privacy, safety, or property, or that of our users.</li>
</p>


<h3>5. Security</h3>
<p>
    We take reasonable measures to protect your personal information from unauthorized access, disclosure, alteration, and destruction. However, please be aware that no data transmission over the internet is completely secure, and we cannot guarantee the security of your information.
</p>


<h3>6. Your Choices</h3>
<p>
    You have the following rights regarding your personal information: <br>

    <li>Access: You can request access to your personal information.</li>
    <li>Correction: You can update or correct your personal information.</li>
    <li>Deletion: You can request the deletion of your personal information, subject to legal restrictions.</li>
    <li>Opt-Out: You can opt-out of marketing communications by following the instructions provided in the communication.</li>
</p>


<h3>7. Changes to this Privacy Policy</h3>
<p>
    We may update this Privacy Policy from time to time to reflect changes in our practices or for other operational, legal, or regulatory reasons. The updated Privacy Policy will be posted on the Website with a revised "Last Updated" date.
</p>


<h3>8. Contact Us</h3>
<p>

If you have any questions, concerns, or requests related to this Privacy Policy or our privacy practices, please contact us at <strong>info@escrowpayafrica.com</strong>
By using our Escrow Services and accessing our Website, you acknowledge that you have read, understood, and agreed to this Privacy Policy.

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
</body>

</html>
