<?php
ob_start();
session_start();
// Check if user is logged in and is an admin (assuming 'Admin' is the user type or role)
if (!isset($_SESSION["user_id"]) || $_SESSION["user_name"] !== "Admin") {
    header("Location: ../login.php"); // Redirect to login page if not logged in or not an admin
    exit();
}
include '../config.php'; // Include your database configuration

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
  <link href="../img/png/logo-color.png" rel="icon">


  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="../lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="../lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="../lib/animate/animate.min.css" rel="stylesheet">
  <link href="../lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="../lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="../lib/lightbox/css/lightbox.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="../css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="../summary.css">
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

<style>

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

  <header id="header" class="fixed-top">
    <div class="container">
      <div class="logo float-left">
        <a href="adminhome.php" class="scrollto" id="log">Escrow<a href="adminhome.php" style="color:#405394;" id="log">PayAfrica</a> </a>

      </div>
      <nav class="main-nav float-right d-none d-lg-block">
        <ul>
           <li ><a href="../index.php#intro">Home</a></li>
           <li><a href="../index.php#about">About</a></li>
           <li><a href="../index.php#services">Services</a></li>
           <li><a href="../index.php#contact">Contact</a></li>
           <li class="drop-down" style="background-color:#007bff;border-radius:0 10px;color:white;"><a><i class="uil uil-users-alt" style="color:#405394;"></i><?php echo $_SESSION["user_name"]; ?></a>
            <ul>
                <li class="active"><a href="adminhome.php">Transaction History</a></li>
              <li><a href="completedpayments.php">Completed Payments</a></li>
              <li><a href="payseller.php">Pay Seller</a></li>
              <li><a href="getemail.php">Find Email</a></li>
               <li><a href="../logout.php">Log Out</a></li>


             </ul>
           </li>

         </ul>
      </nav>
    </div>
  </header>

   <br><br><br><br>

  <div class="titl">
    <p> Find emails <br> <a style="font-style:italic;"> (Inserting user phone number to find email)</a></p>

  </div>
  <div class="tablecontainer" style="max-width:350px;">
   <?php
// Check if the form is submitted
if (isset($_POST['query_delivery'])) {
    $phone = $_POST['phone'];
    // $verificationcode = $_POST['verificationcode'];

    // Query to retrieve transaction details based on delivery pin
    $sql = "SELECT * FROM users WHERE phone = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any transactions are found

    // Check if any transactions are found
    if ($result->num_rows > 0) {
      echo "<table>";
      echo "<tr>
                   <th>Name</th>
                   <th>Email</th>

               </tr>";

      while ($row = $result->fetch_assoc()) {
        echo "<tr>";


        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";

      }

      echo "</table>";

    } else {
      echo "No payments found.";
    }

    $conn->close();
}
?>


  </div>
  <br>


  <div class="titl2">

<div class="code-input">
    <a>Search for item</a>
    <form action="" method="POST" enctype="multipart/form-data">
           <input type="text" id="phone" name="phone" placeholder="Phone Number" required> <br>
        <!--<input type="text" name="verificationcode" placeholder="Verification Code" required> <br>-->
        <button type="submit" name="query_delivery">Search</button>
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


            <p>EscrowPay Africa is a leading provider of secure and efficient escrow services, dedicated to revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction, we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards and ensure that every transaction is marked by trust, reliability, and convenience.</p>
          </div>

          <div class="col-lg-2 col-md-6 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="../index.php">Home</a></li>
              <li><a href="../index.php#about">About us</a></li>
              <li><a href="../index.php#services">Services</a></li>
              <li><a href="../terms.php">Terms of service</a></li>
              <li><a href="../policy.php">Privacy policy</a></li>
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
              <a href="https://twitter.com/escrowpayafrica" class="twitter"><i class="fa fa-twitter"></i></a>
              <!--<a href="#" class="facebook"><i class="fa fa-facebook"></i></a>-->
              <a href="https://www.instagram.com/escrowpayafrica/?igshid=MzRlODBiNWFlZA%3D%3D" class="instagram"><i class="fa fa-instagram"></i></a>
              <a href="https://www.linkedin.com/company/escrowpayafricalinkedin/" class="linkedin"><i class="fa fa-linkedin"></i></a>
            </div>

          </div>

          <div class="col-lg-3 col-md-6 footer-newsletter">

            <h3> <img src="../img/logo.png" alt=""> </h3>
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
  <script src="../lib/jquery/jquery.min.js"></script>
  <script src="../lib/jquery/jquery-migrate.min.js"></script>
  <script src="../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../lib/easing/easing.min.js"></script>
  <script src="../lib/mobile-nav/mobile-nav.js"></script>
  <script src="../lib/wow/wow.min.js"></script>
  <script src="../lib/waypoints/waypoints.min.js"></script>
  <script src="../lib/counterup/counterup.min.js"></script>
  <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="../lib/isotope/isotope.pkgd.min.js"></script>
  <script src="../lib/lightbox/js/lightbox.min.js"></script>
  <!-- Contact Form JavaScript File -->
  <script src="../contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="../js/main.js"></script>
</body>

</html>
