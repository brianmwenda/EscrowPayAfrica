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
<div class="notice">
  <p>!!Notice!! Website under maintenance.</p>
</div>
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
              <li class="active"><a href="summary.php">My transactions</a></li>
              <li><a href="invitation.php">My invitations</a></li>
              <li><a href="admin/adminhome.php">Admin</a></li>
              <li><a href="logout.php">Log Out</a></li>


            </ul>
          </li>

        </ul>
      </nav><!-- .main-nav -->
    </div>
  </header>
  <br> <br> <br> <br>
<div class="titl">
  <p> Transaction history for <?php echo $_SESSION["user_name"];?></p>

</div>
  <div class="tablecontainer">
    <?php

    $buyername = $_SESSION["user_name"];
     $rowsPerPage = 10;

     // Get the current page number from the URL query string
    if (isset($_GET['page'])) {
        $currentPage = $_GET['page'];
    } else {
        $currentPage = 1;
    }
    // Calculate the offset for the SQL query
    $offset = ($currentPage - 1) * $rowsPerPage;
    // Query to retrieve transactions from the database
    $sql = "SELECT * FROM transactions where paidby = '$buyername' ORDER BY id DESC LIMIT $offset, $rowsPerPage";
    $result = $conn->query($sql);

    // Check if any transactions are found
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                    <th>Transaction Date</th>
                  <th>Category</th>
                  <th>Item</th>
                  <th>Amount</th>
                  <th>Fees</th>
                  <th>Paid By</th>
                  <th>Terms & Conditions</th>
                  <th>Due Date</th>
                  <th>Seller Name</th>
                  <th>Seller Phone</th>

                  <th>Total Charges</th>
                  <th>Invite Accepted</th>
                  <th>Transaction Completed</th>
                  <th>Action</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['dateoftransaction']."</td>";
            echo "<td>".$row['category']."</td>";
            echo "<td>".$row['item']."</td>";
            echo "<td>".number_format($row['amount'])."</td>";
            echo "<td>".number_format($row['fees'])."</td>";
            echo "<td>".$row['paidby']."</td>";
            // echo "<td>".$row['deliveryCharges']."</td>";
            echo "<td>".$row['termsAndConditions']."</td>";
            echo "<td>".$row['dueDate']."</td>";
            echo "<td>".$row['sellerName']."</td>";
            echo "<td>".$row['sellerPhoneNumber']."</td>";
            // echo "<td>".$row['sellerCountry']."</td>";
            echo "<td>".number_format($row['totalcharges'])."</td>";
            echo "<td style='color:blue;'>".$row['accepted']."</td>";
            echo "<td style='color:brown;'>".$row['completed']."</td>";
            // ... continue for other columns

            // Delete button with form
            if ($row['completed'] !== 'yes') {


            // echo "<td>
            //           <form action='delete_transaction.php' method='POST'>
            //               <input type='hidden' name='transaction_id' value='".$row['id']."'>
            //               <button type='submit'>Delete</button>
            //           </form>
            //       </td>";


}
            if ($row['accepted'] === 'yes' && $row['goodpaid'] !== 'yes') {
                       // Pay button with form
                       echo "<td>
                                 <form action='payment_page.php' method='POST'>
                                     <input type='hidden' name='transaction_id' value='".$row['id']."'>
                                     <button id='button2' type='submit' onclick='showPreloader()'>Pay</button>
                                 </form>
                             </td>";

                   } else {
                       // Empty cell if the transaction is not accepted
                       echo "<td></td>";
                   }
                     echo "</tr>";
        }

        echo "</table>";

        // Pagination controls
    $sqlTotalRows = "SELECT COUNT(*) as total FROM transactions where paidby = '$buyername'";
    $totalResult = $conn->query($sqlTotalRows);
    $totalRows = $totalResult->fetch_assoc()['total'];
    $totalPages = ceil($totalRows / $rowsPerPage);



    } else {
        echo "No transactions found.";
    }

    $conn->close();
    ?>
    <br>

  </div>

  <div>
      <?php
       echo "<div class='pagination'>";
   if ($currentPage > 1) {
    echo "<a href='summary.php?page=" . ($currentPage - 1) . "'>Previous</a>";
}

echo "<span> Page $currentPage of $totalPages </span>";

if ($currentPage < $totalPages) {
    echo "<a href='summary.php?page=" . ($currentPage + 1) . "'>Next</a>";
}
    echo '<button id="scroll-right-button">Scroll >></button>';
    echo "</div>";
      ?>
  </div>
<br>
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
              <strong>Phone:</strong> +254 702 396 416  <br>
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
    // Function to scroll to 100% width
    function scrollTo100PercentWidth() {
        const scrollContainer = document.querySelector(".tablecontainer");
        const scrollWidth = scrollContainer.scrollWidth;
        scrollContainer.scrollLeft = scrollWidth; // Scroll to the right-most position
    }

    // Add a click event listener to the button
    document.getElementById("scroll-right-button").addEventListener("click", scrollTo100PercentWidth);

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
