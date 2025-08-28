<?php
session_start();

date_default_timezone_set('Africa/Nairobi');

//   echo "<script>alert('" .  date("d-m-Y h:i:sa"). "');</script>";
include 'config.php';
include 'sms-services.php';

// Check if form is submitted
if (isset($_GET['activity'])) {

  // Get form input values
  $activity = $_GET['activity'];
  $category = $_GET['category'];
  $item = strtolower($_GET['item']);

  $amount = str_replace(',', '', $_GET['amount']);
  $fees = str_replace(',', '', $_GET['fees']);
  $paidby = $_GET['feesPaidBy'];
  $deliveryCharges = $_GET['deliveryCharges'];
  $termsAndConditions = $_GET['termsAndConditions'];
  $dueDate = $_GET['dueDate'];
  $sellerName = strtolower($_GET['sellerName']);

  $sellerPhoneNumber = $_GET['sellerPhoneNumber'];
  $sellerEmail = $_GET['sellerEmail'];
  $sellerCountry = $_GET['sellerCountry'];
  $totalamount = (int)$fees + (int)$amount;
  $accepted = "no";
  $completed = "no";


  $currentDate = date("Y-m-d h:i:sa");
//   echo "<script>alert('" .  $currentDate. "');</script>";


  // Establish database connection (replace with your database credentials)


  $buyerPhone = $_SESSION["buyer_phone"];
    // $sql = "SELECT id FROM transactions WHERE buyerPhoneNumber = ? AND block = 'yes'";
    // $stmt = $conn->prepare($sql);
    // $stmt->bind_param("s", $buyerPhone);
    // $stmt->execute();
    // $result = $stmt->get_result();

    // if ($result->num_rows > 0) {

    //       echo "<script>
    //           alert('Please complete your previous transaction before proceeding with a new one!');
    //           window.location.href = 'summary.php'; // Redirect using JavaScript
    //       </script>";

    // }
    // else{

if (!empty($sellerName) && !empty($sellerPhoneNumber) && !empty($termsAndConditions) && !empty($item) && !empty($amount)){
  // Insert data into the database using prepared statement
$stmt = $conn->prepare("INSERT INTO transactions (dateoftransaction,activity, category, item, amount, fees, paidby,  deliveryCharges, termsAndConditions, dueDate, sellerName, sellerPhoneNumber, sellerCountry, totalcharges, accepted,completed) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssssssssss", $currentDate, $activity, $category, $item, $amount, $fees, $paidby, $deliveryCharges, $termsAndConditions, $dueDate, $sellerName, $sellerPhoneNumber, $sellerCountry, $totalamount, $accepted, $completed);

if ($stmt->execute()) {
// Data inserted successfully
$buyerPhone = "0" . $_SESSION["buyer_phone"];
$insertedId = $conn->insert_id;
$sql = "UPDATE transactions SET buyerPhoneNumber = '$buyerPhone' WHERE id = $insertedId";
$conn->query($sql);

// Send SMS to seller
$message1 = "Hello $sellerName, buyer ($paidby: $buyerPhone) wants to buy item: ($item) from you through EscrowPayAfrica. Kindly accept the transaction by logging in or signing up using your contact:  ($sellerPhoneNumber) and navigating to 'My Invitations'. Click the following link to view the details https://www.escrowpayafrica.com/invitation.php";
sendSMS($sellerPhoneNumber, $message1);

// send email starts
// SQL query
$sql = "SELECT email FROM users WHERE phone = '$sellerPhoneNumber'";
$result = $conn->query($sql);

// Check if a result was found
if ($result) {
$row = $result->fetch_assoc();

if ($row) {

    $email1 = $row['email'];

    if($email1 == $sellerEmail){
         // echo '<script>alert("' . $email1 . '");</script>';
    $reset_link = "https://www.escrowpayafrica.com/otp.php";
    $email_subject = "Transaction Notice";
    $email_body = $message1;

    // mail($email, $email_subject, $email_body);

    include 'handle-email-sms.php';

    sendemailsms($email1, $email_subject, $email_body);
    }else if($sellerEmail == ""){
         // echo '<script>alert("' . $email1 . '");</script>';
    $reset_link = "https://www.escrowpayafrica.com/otp.php";
    $email_subject = "Transaction Notice";
    $email_body = $message1;

    // mail($email, $email_subject, $email_body);

    include 'handle-email-sms.php';

    sendemailsms($email1, $email_subject, $email_body);
    }

    else{
         // echo '<script>alert("' . $email1 . '");</script>';
    $reset_link = "https://escrowpayafrica.com/otp.php";
    $email_subject = "Transaction Notice";
    $email_body = $message1;

    // mail($email, $email_subject, $email_body);

    include 'handle-email-sms.php';

    sendemailsms($sellerEmail, $email_subject, $email_body);
    }

}
}
// send email end

// Send SMS to buyer
// get phone from session (buyer_phone)
$buyerName = $_SESSION["user_name"];

$message2 = "Hello $buyerName, you have successfully initiated a transaction on EscrowPayAfrica. The details of your transaction have been sent to seller: ($sellerName).";
sendSMS($buyerPhone, $message2);

// send email starts
// SQL query
$sql = "SELECT email FROM users WHERE phone = '$buyerPhone'";
$result = $conn->query($sql);

// Check if a result was found
if ($result) {
$row = $result->fetch_assoc();

if ($row) {
    $email1 = $row['email'];
    // echo '<script>alert("' . $email1 . '");</script>';
    $reset_link = "https://www.escrowpayafrica.com/otp.php";
    $email_subject = "Transaction Notice";
    $email_body = $message2;

    // mail($email, $email_subject, $email_body);



    sendemailsms($email1, $email_subject, $email_body);
}
}

// send email end
echo "<script>

alert('Invitation sent. Please check your SMS or email, including the spam folder, for details.');
localStorage.clear();
 window.location.href = 'summary.php';



</script>";

} else {
// Error inserting data
echo "Error: " . $stmt->error;
}

}else{
  echo "<script>alert('Please fill all the fields!');

   window.location.href = 'transact.php';



  </script>";
}
  // Close the statement and connection
  $stmt->close();
  $conn->close();
  header("Location: summary.php"); // Redirect to home page

    // }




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



<body>
     <div class="preloader">
        <div class="loader"></div>
    </div>
    <div class="preloader2" id="loader2">
         <div class="loader2">Processing...</div>
     </div>


  <!--==========================
  Header
  ============================-->
  <header id="header" class="fixed-top">
    <div class="container">

      <div class="logo float-left">
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <h1 class="text-light"><a href="#header"><span>NewBiz</span></a></h1> -->
        <a href="index.php#intro" class="scrollto" id="log" onclick="localStorage.clear();">Escrow<a href="index.php#intro" style="color:#405394;" id="log" onclick="localStorage.clear();">PayAfrica</a> </a>
      </div>

      <nav class="main-nav float-right d-none d-lg-block">
        <ul>
          <li><a href="index.php#intro">Home</a></li>
          <li class="active"><a href="transact.php">Start Transaction</a></li>
          <li><a href="acceptdelivery.php">Finish Transaction</a></li>
          <li><a href="index.php#about">About</a></li>
          <li><a href="index.php#services">Services</a></li>
          <li><a href="index.php#contact">Contact</a></li>
          <?php
                           // Check if the user's full name is set in the session
                           if (isset($_SESSION['user_name'])) {

                               echo '<li class="drop-down" style="background-color:#007bff;border-radius:0 10px;color:white;"><a><i class="uil uil-users-alt" style="color:#405394;"></i>' . $_SESSION["user_name"] . '</a>';

                               echo '<ul>
                                 <li><a href="summary.php">My transactions</a></li>
                                 <li><a href="invitation.php">My invitations</a></li>
                                 <li><a href="admin/adminhome.php">Admin</a></li>
                                 <li><a href="logout.php">Log Out</a></li>


                               </ul></li>';
                           } else {
                            echo '<li><a style="background-color:#007bff;border-radius:0 10px;color:white;" href="login.php">Login</a></li>';
                           }
                           ?>



        </ul>
      </nav><!-- .main-nav -->

    </div>
  </header><!-- #header -->
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8NS91EV93N"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-8NS91EV93N');
</script>
  <div class="notice">
    <p>!!Notice!! Website under maintenance.</p>
  </div>
  <!--==========================
    Intro Section
  ============================-->
  <section id="intro" class="clearfix">
    <div class="container">

      <div class="intro-img">
        <img src="img/intro-img.svg" alt="" class="img-fluid">
      </div>

      <div class="intro-info">

        <h2>Let's start transacting.</h2>
        <div>
          <!-- <a href="#about" class="btn-get-started scrollto">Get Started</a>
          <a href="#services" class="btn-services scrollto">Our Services</a> -->

          <form id="form1" action="transact.php" method="GET">
            <div>
              <label for="activity">I am</label>
              <select id="activity" name="activity">
                <option value="buying">Buying</option>
                <option value="brokering">Brokering</option>
              </select>
              <select id="category" name="category" placeholder="choose here">
                <option value="general-goods">General Goods</option>
                <option value="motor-vehicles">Motor Vehicles</option>
                <option value="general-service">General Service</option>
                <option value="electronics">Electronics</option>
                <option value="freelancing-accounts">Freelancing Accounts</option>
              </select>
            </div>
            <br>
            <div>
              <input type="text" id="item" name="item" placeholder="item e.g Mazda">
              <select id="price" name="price">
                <option value="ksh">KSH</option>
              </select>
              <input type="text" id="amount" name="amount" placeholder="Amount" oninput="this.value = this.value.replace(/[^0-9,]/g, '').replace(/,/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',');">
            </div>
            <br>
            <div>
              <input type="submit" class="btn-get-started" id="getstarted" value="Initiate Transaction">
            </div>

            <div id="transactionForm" style="display: none;">
              <div id="transactionDetails">
                <label for="fees" style="width:50%;background-color:#00bfff;">Escrow Fees</label>
                <input type="text" id="fees" name="fees" readonly>
                <br>
                <label for="feesPaidBy" style="width:50%;background-color:#00bfff;">Fees will be paid by</label>
                <select id="feesPaidBy" name="feesPaidBy">
                     <?php
                        // Check if the user's full name is set in the session
                        if (isset($_SESSION['user_name'])) {
                            echo "<option value='" . $_SESSION["user_name"] . "'>" . $_SESSION["user_name"] . "</option>";
                        } else {
                            echo "<option value='Buyer'>Buyer</option>";
                        }
                        ?>


                </select>
                <br>
                <label for="deliveryCharges" style="width:50%;background-color:#00bfff;">Delivery Charges</label>

                <select id="deliveryCharges" name="deliveryCharges">
                  <option value="as agreed on">As agreed on</option>
                  <!-- Add more country options here -->
                </select>
                <br>
                <label for="termsAndConditions" style="width:50%;background-color:#00bfff;">Terms and Conditions</label>
                <textarea id="termsAndConditions" name="termsAndConditions" placeholder="E.g Deliver original Samsung Tv in good condition."></textarea>
                <br>
                <label for="dueDate" style="width:50%;background-color:#00bfff;">Due Date</label>
                <input type="date" id="dueDate" name="dueDate">
                <br><br>
                <label for="sellerName" style="width:50%;background-color:#00bfff;">Seller Details</label>
                <input type="text" id="sellerName" name="sellerName" placeholder="Name" >
                <input type="text" id="sellerPhoneNumber" name="sellerPhoneNumber" placeholder="Seller Phone" >
                <input type="text" id="sellerEmail" name="sellerEmail" placeholder="Seller Email">
                <select id="sellerCountry" name="sellerCountry">
                  <option value="kenya">Kenya</option>
                  <!-- Add more country options here -->
                </select>
                <br>
                <label style="background-color:whitesmoke; color:black;">
                  <input type="checkbox" id="acceptTerms" name="acceptTerms" checked disabled style="display:none">By clicking Finish, your
                  accept Escrow Pay Africa <a href="terms.php" style="color:brown;">terms & conditions</a>
                </label>
                <br>
                <input type="submit" class="btn-finish" id="finish" value="Finish" onclick="showsubmit()">
                <br><br>

              </div>
              <div class="summary-container" id="summaryContainer">
                <div class="summarytitle">
                  <h4>Confirm the details before your invitation is sent to seller</h4>
                </div>

                <div id="summaryContent"></div>

              </div>
              <div class="subbuttons" id="subbuttons">
              <?php
                               // Check if the user's full name is set in the session
                               if (isset($_SESSION['user_name'])) {
                                 echo '<a><button class="btn-finish" onclick="showPreloader()">Confirm and Send</button></a>';
                               }else{
                                 echo '<a href="login.php" style="background-color:#007bff;border-radius:0 10px;color:white;padding:10px">Confirm and Send</a>';

                               }
                ?>
                  </div>
            </div>
          </form>




        </div>
      </div>

    </div>
  </section><!-- #intro -->



  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">
        <div class="row">

          <div class="col-lg-4 col-md-6 footer-info">

            <h2>EscrowPayAfrica</h2>


            <p>EscrowPay Africa is a leading provider of secure and efficient escrow services, dedicated to
              revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction,
              we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards
              and ensure that every transaction is marked by trust, reliability, and convenience.</p>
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

<script type="text/javascript">
  initializeForm();
</script>
