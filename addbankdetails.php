<?php
ob_start();
session_start();
include 'sms-services.php';
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}
include 'config.php'; // Include your database configuration
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}



if (isset($_POST['senddetails'])) {
    $date = date("Y-m-d");

    $sellername = strtolower($_POST['sellername']);

    $phone1 = $_POST['sellerPhone'];

    // Remove spaces and hyphens
    $sellerPhone = str_replace(array(' ', '-'), '', $phone1);

    // Check if the phone number starts with +254 or 254
    if (substr($sellerPhone, 0, 4) === '+254' || substr($sellerPhone, 0, 3) === '254') {
        // If so, add a leading 0
        $sellerPhone = '0' . substr($sellerPhone, -9);
    }
    $item = strtolower($_POST['item']);

    $payment_method = $_POST['payment_method'];
    $mpesa_no = $_POST['mpesa-no'];
    $mpesa_uname = $_POST['mpesa-uname'];
    $bank_no = $_POST['bank-no'];
    $bank_uname = $_POST['bank-uname'];
    $bank_name = $_POST['bank-name'];

    $transaction_id = $_SESSION["transaction_id"];
    // Query to update the payment status (you might need to adjust this based on your database structure)
    $sql = "UPDATE payments SET goods_delivered = 'yes' WHERE transaction_id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $transaction_id);
        $stmt->execute();


    // Check if the M-Pesa details exist
    if ($payment_method === "mpesa") {

            // Insert the data
            $stmt = $conn->prepare("INSERT INTO bankdetails (dates, sellername,item, sellerPhone, payment_method, mpesa_no, mpesa_uname, bank_no, bank_uname, otp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)");
            $stmt->bind_param("ssssssssss", $date, $sellername, $item, $sellerPhone, $payment_method, $mpesa_no, $mpesa_uname, $bank_no, $bank_uname,$otp);

            if ($stmt->execute()) {
                $stmt->close();

                 echo "<script>
              alert('Success. Thank you');
              window.location.href = 'invitation.php'; // Redirect using JavaScript
          </script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();

    } elseif ($payment_method === "Bank") {

            // Insert the data
            $stmt = $conn->prepare("INSERT INTO bankdetails (dates, sellername,item, sellerPhone, payment_method, mpesa_no, mpesa_uname, bank_no, bank_uname, bank_name,otp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?, ?)");
            $stmt->bind_param("sssssssssss",$date,  $sellername, $item, $sellerPhone, $payment_method, $mpesa_no, $mpesa_uname, $bank_no, $bank_uname,$bank_name,$otp);

            if ($stmt->execute()) {

                $stmt->close();

                 echo "<script>
              alert('Success. Thank you');
              window.location.href = 'invitation.php'; // Redirect using JavaScript
          </script>";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();

    }
  }
}

$conn->close();
?>


<!-- The rest of your HTML code -->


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
        <a href="index.php#intro" class="scrollto" id="log">Escrow<a href="index.php#intro" style="color:#405394;" id="log">PayAfrica</a> </a>

      </div>
      <nav class="main-nav float-right d-none d-lg-block">
        <ul>
          <li><a href="index.php#intro">Home</a></li>
          <li><a href="transact.php">Start Transaction</a></li>
          <li><a href="acceptdelivery.php">Accept Delivery</a></li>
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
      </nav><!-- .main-nav -->
    </div>
  </header>


  <br><br><br>

  <div class="titl">


 <div class="code-input">
    <h3>Where will we send your money for the item?</h3>
   <form action="addbankdetails.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="sellername" placeholder="<?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES); ?>" value="<?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES); ?>" required readonly> <br>

    <input type="text" name="sellerPhone"  placeholder="<?php echo htmlspecialchars("0" . $_SESSION['buyer_phone'], ENT_QUOTES); ?>" value="<?php echo htmlspecialchars("0" . $_SESSION['buyer_phone'], ENT_QUOTES); ?>" required readonly> <br>
    <label for="item">Item</label> <br>
    <input type="text" name="item" placeholder="<?php echo htmlspecialchars($_SESSION['itemtobank'], ENT_QUOTES); ?>" value="<?php echo htmlspecialchars($_SESSION['itemtobank'], ENT_QUOTES); ?>" required readonly> <br>

    <label for="payment_method">Select Payment Method</label> <br>
    <select id="payment_method" name="payment_method" required onchange="togglePaymentFields()">
        <option value="mpesa">M-Pesa</option>
        <option value="Bank">Bank Transfer</option>
    </select> <br>
    <div id="mpesa_fields" class="form-fields" style="opacity: 1;">
        <input type="text" name="mpesa-no" placeholder="Mpesa Number/Till"> <br>
        <input type="text" name="mpesa-uname" placeholder="M-PESA Name"> <br>
    </div>
    <div id="bank_fields" class="form-fields" style="opacity: 0;">
        <input type="text" name="bank-no" placeholder="Bank account Number"> <br>
        <input type="text" name="bank-uname" placeholder="Account Name" > <br>
        <input type="text" name="bank-name" placeholder="Bank Name"> <br>
    </div>
    <button type="submit" name="senddetails" id="senddetails">Send details</button>
</form>

<style>
    .form-fields {
        position: relative;
        top: 0;
        left: 0;
        width: 100%;
        transition: opacity 0.3s ease-in-out;
    }
</style>

<script>
    function togglePaymentFields() {
        var paymentMethod = document.getElementById("payment_method").value;
        var mpesaFields = document.getElementById("mpesa_fields");
        var bankFields = document.getElementById("bank_fields");

        if (paymentMethod === "mpesa") {
            mpesaFields.style.opacity = 1;
            bankFields.style.opacity = 0;
        } else if (paymentMethod === "Bank") {
            mpesaFields.style.opacity = 0;
            bankFields.style.opacity = 1;
        }
    }

    // Initial call to set the initial state based on the default value
    togglePaymentFields();
</script>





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
