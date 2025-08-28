<?php
ob_start();
session_start();
// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php"); // Redirect to login page if not logged in
  exit();
}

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

</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8NS91EV93N"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8NS91EV93N');
</script>

<style>
*{
    font-family:serif;
}
    /* Preloader Styles */
.preloader {
    position: fixed;
    width: 100%;
    height: 100%;
    background-color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.loader {
    border: 6px solid #f3f3f3;
    border-top: 6px solid #3498db;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Hide the preloader when content is loaded */
.loaded .preloader {
    display: none;
}

</style>

<body>
     <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="preloader2" id="loader2">
         <div class="loader2">Processing...</div>
     </div>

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
          <li class="drop-down" style="background-color:#007bff;border-radius:0 10px;color:white;"><a><i class="uil uil-users-alt" style="color:#405394;"></i><?php echo $_SESSION["user_name"]; ?></a>
            <ul>
              <li><a href="summary.php">My transactions</a></li>
              <li><a href="invitation.php">My invitations</a></li>
              <li><a href="admin/adminhome.php">Admin</a></li>
              <li><a href="logout.php">Log Out</a></li>
            </ul>
          </li>

        </ul>
      </nav><!-- .main-nav -->
    </div>
  </header>
  <br><br><br>




  <div class="titl">



    <!-- M-Pesa Transaction Details -->


    <!-- I$M bank Transaction Details -->
    <!-- HTML structure with dropdown selection -->


<!-- Display transaction details and instructions -->









    <div class="code-input">
      <p> Confirm Mpesa Payment for <?php echo $_SESSION["user_name"]; ?></p>
<img src="img/mpesa.png" style="width:100%;">

      <!-- <h3>Enter Transaction Details</h3> -->
      <form action="finishpayment.php" method="POST" enctype="multipart/form-data" id="mpesaform">
        <label for="payment_method">Select Your Payment Method</label> <br>
        <select id="payment_method" name="payment_method" required>
          <option value="mpesa">M-Pesa</option>

        </select> <br>
        <label for="payment_method"><p>After Paying, enter last 4 digits of M-Pesa ref. code to help us confirm your payment eg.) SWEJZPYSAAL<a style="list-style-type:none;text-decoration:underline;">3XU4</a></p></label>
        <input type="text" id="verification_code" name="verification_code" placeholder="3XU4" required>

        <input type="text" id="delivery_code" name="delivery_code" required readonly style="display:none;"> <br>
        <!-- <label for="paydate">Transaction date</label> <br> -->
    <input type="date" id="paydate" name="paydate" required readonly style="display:none;"><br>
        <button type="submit" name="completepay" onclick="showPreloader()">Complete payment</button>
      </form>


    </div>
 <script>
    // Generate a random 8-digit number and set it as the value of the delivery_code input
    function generateUniqueCode() {
        let uniqueCode = sessionStorage.getItem("delivery_code");
        let  newuniqueCode = Math.floor(10000000 + Math.random() * 90000000); //
        if (uniqueCode !=  newuniqueCode) {

            sessionStorage.setItem("delivery_code", newuniqueCode);
            document.getElementById("delivery_code").value = newuniqueCode;
            document.getElementById("delivery_code2").value = newuniqueCode;
        }else{
            newuniqueCode = Math.floor(10000000 + Math.random() * 90000000);
            sessionStorage.setItem("delivery_code", newuniqueCode);
            document.getElementById("delivery_code").value = newuniqueCode;
            document.getElementById("delivery_code2").value = newuniqueCode;
        }


    }

    // Call the generateUniqueCode function when the page loads
    window.addEventListener("load", generateUniqueCode);
</script>




    <script>
    // Get the current date in yyyy-mm-dd format
    function getCurrentDate() {
        const today = new Date();
        const year = today.getFullYear();
        const month = String(today.getMonth() + 1).padStart(2, '0'); // Month is 0-based
        const day = String(today.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Set the current date as the default value for the paydate input field
    document.getElementById("paydate").value = getCurrentDate();
    document.getElementById("paydate2").value = getCurrentDate();
</script>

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
              <strong>Phone:</strong> +254 702 396 416 <br>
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
</body>

</html>
 <script>
    // Function to scroll to 100% width
    function scrollTo100PercentWidth() {
        const scrollContainer = document.querySelector(".tablecontainer");
        const scrollWidth = scrollContainer.scrollWidth;
        scrollContainer.scrollLeft = scrollWidth; // Scroll to the right-most position
    }


    </script>
    <script>
            document.getElementById("loader2").style.display = "none";
            function showPreloader() {
                document.getElementById("loader2").style.display = "";
                // You can perform form submission here
                // For example, you can use AJAX to submit the form data to the server
                // After the form submission is complete, hide the preloader



            }
        </script>
