<?php
ob_start();
session_start();
// Check if user is logged in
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
  <link  rel="icon" href="logo-color.png" type="image/png" />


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

.notification-container {
    position: fixed;
   align-items:right;
    top:15%;
    right:10px;
    z-index:200;


}

.bell-icon {
    position: relative;
    display: inline-block;

}
.bell-icon img{
    width:50px;
    animation: shake 0.5s infinite;
}

@keyframes shake {
    0%, 100% {
        transform: translateX(0);
    }
    25%, 75% {
        transform: translateX(-5px);
    }
    50% {
        transform: translateX(5px);
    }
}


.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 10px;
    display: none;
    border-radius: 3px 0 0 3px;
    transition: display 1s ease-in; /* Added transition property for ease-in effect */
}

.notification-dropdown a {
    display: block;
    color: #333;
    text-decoration: none;
    padding: 8px 10px;
    font-family: serif;
}

.notification-dropdown a:hover {
    background-color: #f0f0f0;
}

.bell-icon:hover .notification-dropdown {
    display: block;
}



</style>

<body>
     <div class="preloader">
        <div class="loader"></div>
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
          <li class="active"><a href="#intro">Home</a></li>
          <li><a href="transact.php">Start Transaction</a></li>
            <li><a href="acceptdelivery.php">Finish Transaction</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#contact">Contact</a></li>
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
  <div class="notice">
    <p>!!Notice!! Website under maintenance.</p>
  </div>
  <!-- notification start -->
  <?php
  if (isset($_SESSION['user_name'])) {

      // Assuming you've started the session already

      function getUserContact($conn, $userName)
      {
          $contact = "";

          $sql = "SELECT phone FROM users WHERE name = '$userName'";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $contact = $row['phone'];
              }
          }

          return $contact;
      }

      function displayNotifications($notifications)
      {
          echo '<div class="notification-container">
                  <div class="bell-icon">
                      <img src="img/notification.png" alt="Bell Icon">
                      <div class="notification-dropdown">';

          foreach ($notifications as $notification) {
              echo '<a href="' . $notification['link'] . '">' . $notification['text'] . '</a>';
          }

          echo '</div>
              </div>
          </div>';
      }

      // Seller notifications
      $sellerName = $_SESSION["user_name"];
      $rowsPerPage = 10;

      // Get the current page number from the URL query string
      $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;

      // Calculate the offset for the SQL query
      $offset = ($currentPage - 1) * $rowsPerPage;

      // Retrieve seller contact information
      $sellerContact = getUserContact($conn, $sellerName);

      // Query to retrieve seller transactions from the database
      $sqlSeller = "SELECT * FROM transactions WHERE sellerPhoneNumber = '$sellerContact' ORDER BY id DESC LIMIT $offset, $rowsPerPage";
      $resultSeller = $conn->query($sqlSeller);

      // Accumulate seller notifications
      $sellerNotifications = array();

      // Check if any seller transactions are found
      if ($resultSeller->num_rows > 0) {
          while ($rowSeller = $resultSeller->fetch_assoc()) {
              if ($rowSeller['accepted'] !== 'yes') {
                  // Check if the notification already exists
                  $exists = false;
                  foreach ($sellerNotifications as $notification) {
                      if ($notification['text'] === 'Accept Invite') {
                          $exists = true;
                          break;
                      }
                  }

                  // Add the notification only if it doesn't exist
                  if (!$exists) {
                      $sellerNotifications[] = array(
                          'text' => 'Accept Invite',
                          'link' => 'invitation.php',
                      );
                  }
              }
          }
      }

      // Buyer notifications
      $buyerName = $_SESSION["user_name"];

      // Retrieve buyer contact information
      $buyerContact = getUserContact($conn, $buyerName);

      // Query to retrieve buyer transactions from the database
      $sqlBuyer = "SELECT * FROM transactions WHERE paidby = '$buyerName' ORDER BY id DESC LIMIT $offset, $rowsPerPage";
      $resultBuyer = $conn->query($sqlBuyer);

      // Accumulate buyer notifications
      $buyerNotifications = array();

      // Check if any buyer transactions are found
      if ($resultBuyer->num_rows > 0) {
          while ($rowBuyer = $resultBuyer->fetch_assoc()) {
              if ($rowBuyer['accepted'] === 'yes' && $rowBuyer['goodpaid'] !== 'yes') {
                  // Check if the notification already exists
                  $exists = false;
                  foreach ($buyerNotifications as $notification) {
                      if ($notification['text'] === 'Pay Goods') {
                          $exists = true;
                          break;
                      }
                  }

                  // Add the notification only if it doesn't exist
                  if (!$exists) {
                      $buyerNotifications[] = array(
                          'text' => 'Pay Goods',
                          'link' => 'summary.php',
                      );
                  }
              }
          }
      }

      // Display notifications
      if (!empty($sellerNotifications) || !empty($buyerNotifications)) {
          $allNotifications = array_merge($sellerNotifications, $buyerNotifications);
          displayNotifications($allNotifications);
      }

      $conn->close();
  }
  ?>





            <!-- notification end -->

  <!--==========================
    Intro Section
  ============================-->
  <section id="intro" class="clearfix">
    <div class="container">

      <div class="intro-img">
        <img src="img/intro-img.svg" alt="" class="img-fluid">
      </div>

      <div class="intro-info">

        <h2>Experience tranquility while making online purchases or sales.</h2>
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
              <input type="text" id="item" name="item" placeholder="item e.g Mazda" required>
              <select id="price" name="price">
                <option value="ksh">KSH</option>
              </select>
              <input type="text" id="amount" name="amount" placeholder="Amount" required oninput="this.value = this.value.replace(/[^0-9,]/g, '').replace(/,/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',');">
            </div>
            <br>
            <div>
              <?php
                               // Check if the user's full name is set in the session
                               if (isset($_SESSION['user_name'])) {
                                 echo '<input type="submit" class="btn-get-started" value="Get Started Now">
                                 <a href="acceptdelivery.php" class="btn-get-started">Delivery Pin</a>';
                               }else{
                                 echo '<input type="submit" class="btn-get-started" value="Get Started Now">
                                 <a href="login.php" class="btn-get-started">Delivery Pin</a>';
                               }
                ?>

            </div>
          </form>


        </div>
      </div>

    </div>
  </section><!-- #intro -->

  <main id="main">



    <!--==========================
      About Us Section
    ============================-->
    <section id="about">

        <header class="section-header">
        <h3>Explainer Video</h3>
           </header>

       <div id="videoContainer">

    <div id="videoPlayer">

          <iframe width="100%" height="315" src="https://www.youtube.com/embed/tgJp6nclwrE?si=ZHwEfHPLWuWlIg65" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; web-share" allowfullscreen></iframe>
    </div>
</div>





            <br>
      <div class="container">

        <header class="section-header">
          <h3>About Us</h3>

        </header>

        <div class="row about-container">

          <div class="col-lg-6 content order-lg-1 order-2">
            <p>Welcome to <strong>EscrowPay Africa</strong>, we keep your online transactions safe so you are never short-changed or disappointed again when transacting online.
            </p>

            <div class="icon-box wow fadeInUp">
              <div class="icon"><i class="fa fa-shield"></i></div>

              <h4 class="title"><a href="">Advanced Security Measures</a></h4>
              <p class="description">We have partnered with <strong>SasaPay</strong>, a leading payment processing company to ensure all your payments and details are handled with the highest level of security</p>
            </div>

            <div class="icon-box wow fadeInUp" data-wow-delay="0.2s">
              <div class="icon"><i class="fa fa-exchange"></i></div>
              <h4 class="title"><a href="">Diverse Transaction Solutions</a></h4>
              <p class="description">Our platform caters to a diverse array of transactions, from electronics, to fashion apparel, household products, real estate, vehicle purchases, domain purchases and more.</p>
            </div>

            <div class="icon-box wow fadeInUp" data-wow-delay="0.4s">
              <div class="icon"><i class="fa fa-support"></i></div>
              <h4 class="title"><a href="">Experienced Professionals</a></h4>
              <p class="description">Our team of experts is on standby at all times to provide support at any point of the transaction journey. We aim to ensure a seamless transaction process for all parties involved.</p>
            </div>

          </div>

          <div class="col-lg-6 background order-lg-2 order-1 wow fadeInUp">
            <img src="img/about-img.svg" class="img-fluid" alt="">
          </div>
        </div>



        <div class="row about-extra">
          <div class="col-lg-6 wow fadeInUp">
            <img src="img/about-extra-1.svg" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 wow fadeInUp pt-5 pt-lg-0">
            <h4>Our Mission</h4>
            <p>
             To ensure that you are fully protected when transacting online from fraudsters, scammers or mischievous individuals. We give you peace of mind knowing that your funds are fully protected until you are fully satisfied with your online purchase.


            </p>

          </div>
        </div>

        <div class="row about-extra">
          <div class="col-lg-6 wow fadeInUp order-1 order-lg-2">
            <img src="img/transaction.jpg" class="img-fluid" alt="">
          </div>

          <div class="col-lg-6 wow fadeInUp pt-4 pt-lg-0 order-2 order-lg-1">
            <h4>Our transaction process</h4>
             <p><strong>Step 1:Initiate transaction</strong><br>
                Initiate the transaction on EscrowPayAfrica by entering the name of the product you are purchasing, its price, and the phone number of the seller.
            </p>
                  <p><strong>Step 2:SMS notification</strong><br>
              An SMS message will be sent to the seller to accept your invitation to transact.
            </p>

            <p><strong>Step 3:Seller accepts invite</strong><br>
              Once the seller accepts, a message will be sent to you to deposit funds to EscrowPay Africa’s secure third party account.
            </p>
            <p><strong>Step 4:Deliver product</strong><br>
                Seller will be informed to begin delivery of your item. A secret Delivery Pin will be sent to you.
            </p>
            <p><strong>Step 5:Accept delivery</strong><br>
               Once you receive the item, you inspect it and are FULLY SATISFIED, share the secret Delivery Pin with the seller. The seller will enter the Delivery Pin to the website and this will release payment to their account.
            </p>
            <p><strong>Step 6:Decline delivery</strong><br>
                If you are not satisfied with the items delivered, DO NOT share the delivery pin with the seller. Contact us on 0702396416 and we will work to resolve the dispute to the satisfaction of both parties.
            </p>


          </div>




        </div>

        <div class="row about-extra">
          <div class="col-lg-6 wow fadeInUp">
            <img src="img/dispute3.jpg" class="img-fluid" alt="">
            <br>
            <br>

            <p>
              At <strong>EscrowPay Africa</strong>, we aim to ensure smooth and conflict-free transactions.
              However, we understand that disputes can sometimes arise. That's why we have a
              well-defined dispute resolution process in place, designed to provide a fair and balanced resolution for all parties involved.
            </p>
          </div>
          <div class="col-lg-6 wow fadeInUp pt-5 pt-lg-0">
            <h4>Dispute Resolution Process</h4>
            <p>
              <strong>Step 1: Communication and Documentation</strong> <br>
             Should a dispute occur, either of the parties can reach out to us for mediation. We shall request for relevant documentation such as messages, emails or receipts to shed light on the situation.<br><br>

              <strong>Step 2: Mediation and Negotiation</strong> <br>
            Our mediators will work with both parties to find a mutually agreeable solution through a fair and impartial process. <br><br>
              <strong>Step 3: Fair Resolution</strong> <br>
             Once a decision is arrived at, we facilitate the execution. We assure a firm commitment to fairness and impartiality for both parties.


            </p>

          </div>
        </div>

      </div>
    </section><!-- #about -->

    <!--==========================
      Services Section
    ============================-->
    <section id="services" class="section-bg">
      <div class="container">

        <header class="section-header">
          <h3>Services</h3>
          <p>In various scenarios, our <strong>EscrowPay Africa</strong> services serve as a dependable intermediary that effectively mitigates risks for
            all parties, fostering unwavering trust.</p>
        </header>

        <div class="row">

          <div class="col-md-6 col-lg-5 offset-lg-1 wow bounceInUp" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-home" style="color: #ff689b;"></i></div>
              <h4 class="title"><a href="">Real Estate Transactions</a></h4>
              <p class="description">Escrow services are frequently used in real estate transactions. Buyers deposit funds into an escrow
                account, which the seller receives once all agreed-upon conditions, such as property inspections
                and title searches, are met. This process provides security for both parties during the complex process
                of buying or selling property.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-5 wow bounceInUp" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-pricetags" style="color: #e9bf06;"></i></div>
              <h4 class="title"><a href="">Online Business Sales</a></h4>
              <p class="description">Escrow services play a crucial role in online business transactions. When selling a website,
                domain, or digital asset, an escrow service holds the payment until the buyer confirms the transfer of
                all assets and associated rights. This safeguards both the buyer's payment and the seller's assets.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-5 offset-lg-1 wow bounceInUp" data-wow-delay="0.1s" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-paper-outline" style="color: #3fcdc7;"></i></div>
              <h4 class="title"><a href="">Freelance Services</a></h4>
              <p class="description">Freelancers and clients often use escrow services to ensure a fair exchange. The client deposits
                funds into escrow before the project begins, providing the freelancer with the confidence that payment is
                available upon completion. The funds are released once the client approves the work.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-5 wow bounceInUp" data-wow-delay="0.1s" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-speedometer" style="color:#41cf2e;"></i></div>
              <h4 class="title"><a href="">Vehicle Purchases</a></h4>
              <p class="description">Escrow is commonly used for high-value transactions like vehicle sales. The buyer deposits the purchase
                amount into escrow, and the seller hands over the vehicle. The buyer has the opportunity to inspect the vehicle before
                finalizing the payment, ensuring both parties are satisfied.</p>
            </div>
          </div>

          <div class="col-md-6 col-lg-5 offset-lg-1 wow bounceInUp" data-wow-delay="0.2s" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-copy" style="color: #d6ff22;"></i></div>
              <h4 class="title"><a href="">Intellectual Property Transfers</a></h4>
              <p class="description">When transferring intellectual property rights, such as patents, trademarks, or copyrights,
                escrow services can be utilized. The payment is held in escrow until all necessary legal documentation is transferred,
                providing a secure and verifiable way to handle these valuable assets.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-5 wow bounceInUp" data-wow-delay="0.2s" data-wow-duration="1.4s">
            <div class="box">
              <div class="icon"><i class="ion-ios-cloud" style="color: #4680ff;"></i></div>
              <h4 class="title"><a href="">Domain Name Transactions</a></h4>
              <p class="description">Buying and selling domain names involves transferring ownership and ensuring that the domain is as described.
                Escrow services verify domain ownership and facilitate the transfer process. The seller is assured of payment, while
                the buyer knows they will receive the domain once payment is made.</p>
            </div>
          </div>

        </div>

      </div>
    </section><!-- #services -->

    <!--==========================
      Why Us Section
    ============================-->
    <section id="why-us" class="wow fadeIn">
      <div class="container">
        <header class="section-header">
          <h3>Why choose us?</h3>
          <p>When it comes to crucial transactions, you need a partner you can trust.
            Escrow Pay Africa offers a comprehensive solution that ensures peace of mind
            throughout the entire process. Our team of experienced professionals understands
            the intricacies of various transactions, from real estate and automotive to intellectual property and online marketplaces.
            <br><br>
            EscrowPayAfrica is a registered trademark. Escrow Pay Africa is incorporated under the Companies Act, 2015.
            </p>
        </header>

        <div class="row row-eq-height justify-content-center">

          <div class="col-lg-4 mb-4">
            <div class="card wow bounceInUp">
              <i class="fa fa-diamond"></i>
              <div class="card-body">
                <h5 class="card-title">Security First</h5>
                <p class="card-text">Your transactions are our top priority, and we leave no stone unturned to ensure they are protected from start to finish.</p>
                <!-- <a href="#" class="readmore">Read more </a> -->
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="card wow bounceInUp">
              <i class="fa fa-language"></i>
              <div class="card-body">
                <h5 class="card-title">Transparent Process</h5>
                <p class="card-text">At EscrowPayAfrica, transparency is key. We keep you informed at every step through SMS alerts. Our platform makes it easy to track your transactions until the very end. </p>
                <!-- <a href="#" class="readmore">Read more </a> -->
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="card wow bounceInUp">
              <i class="fa fa-object-group"></i>
              <div class="card-body">
                <h5 class="card-title">Expert Guidance</h5>
                <p class="card-text">Our expert team is ready to help whether you have a question or need assistance. We understand that every transaction is unique and we are only a message or call away at your service.</p>
                <!-- <a href="#" class="readmore">Read more </a> -->
              </div>
            </div>
          </div>

        </div>

        <!-- <div class="row counters">

          <div class="col-lg-3 col-6 text-center">
            <span data-toggle="counter-up">274</span>
            <p>Clients</p>
          </div>

          <div class="col-lg-3 col-6 text-center">
            <span data-toggle="counter-up">421</span>
            <p>Projects</p>
          </div>

          <div class="col-lg-3 col-6 text-center">
            <span data-toggle="counter-up">1,364</span>
            <p>Hours Of Support</p>
          </div>

          <div class="col-lg-3 col-6 text-center">
            <span data-toggle="counter-up">18</span>
            <p>Hard Workers</p>
          </div>

        </div> -->

      </div>
    </section>


    <!--==========================
      Clients Section
    ============================-->
    <section id="testimonials" class="section-bg">
      <div class="container">

        <header class="section-header">
          <h3>Testimonials</h3>
        </header>

        <div class="row justify-content-center">
          <div class="col-lg-8">

            <div class="owl-carousel testimonials-carousel wow fadeInUp">

              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Brian</h3>
                  <h4>Buyer</h4>

                  <p>
                      Using EscrowPay Africa service was seamless and reassuring, providing a secure and trustworthy platform for my transaction. The transparency and efficiency of the process made it a stress-free experience, ensuring both parties' peace of mind.

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>

              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Stephnie</h3>
                  <h4>Buyer</h4>

                  <p>
                      Easy to use with simplified instructions that can be quickly understood by anyone.

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>



              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Mark</h3>
                  <h4>Seller</h4>

                  <p>
                      Glad we finally have a quality escrow service that can work in the Kenyan market!!

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>

              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>James</h3>
                  <h4>Seller</h4>

                  <p>
                      easy, secure, dynamic way of making payments

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>


              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Catherine </h3>
                  <h4>Buyer</h4>

                  <p>
                      This app is easy to understand and use. Service delivery is on point. 10/10 recommend

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star" style="color:gray;">&#9733;</span>
                  </div>
                  </p>
              </div>

              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Allan </h3>
                  <h4>Buyer</h4>

                  <p>
                      Experience the effortless convenience of Escrow PayAfrica, where user interactivity meets efficiency seamlessly. Enjoy timely deliveries and a commitment to quality goods that elevate your online shopping experience.

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>

              <div class="testimonial-item">
                  <img src="img/testimonial-1.jpg" class="testimonial-img" alt="">
                  <h3>Ben </h3>
                  <h4>Buyer</h4>

                  <p>
                    The transaction process is smoother and easier than all other escrow providers out there. The communication is top notch too. It’s a great platform.

                  <div class="star-rating" style="text-align:center;">Rating:
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                      <span class="star">&#9733;</span>
                  </div>
                  </p>
              </div>



            </div>

          </div>
        </div>


      </div>
    </section><!-- #testimonials -->



    <!--==========================
      Clients Section
    ============================-->
    <section id="clients" class="section-bg">

      <div class="container">

        <div class="section-header">
          <h3>Our Clients</h3>
          <p>Our valued clients are at the heart of everything we do. We cater to individuals and businesses alike seeking secure and reliable transaction solutions to safeguard their interests.</p>
        </div>

        <div class="row no-gutters clients-wrap clearfix wow fadeInUp">

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-1.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-2.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-3.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-4.png" class="img-fluid" alt="">
            </div>
          </div>

          <!-- <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-5.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-6.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-7.png" class="img-fluid" alt="">
            </div>
          </div>

          <div class="col-lg-3 col-md-4 col-xs-6">
            <div class="client-logo">
              <img src="img/clients/client-8.png" class="img-fluid" alt="">
            </div>
          </div> -->

        </div>

      </div>

    </section>

    <!--==========================
      Contact Section
    ============================-->
    <section id="contact">
      <div class="container-fluid">

        <div class="section-header">
          <h3>Contact Us</h3>
        </div>

        <div class="row wow fadeInUp">

          <div class="col-lg-6">
            <div class="map mb-4 mb-lg-0">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d37949.01937663985!2d36.822115735154426!3d-1.2297965282119492!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f164234d1e47f%3A0xc581fe3c78b94fac!2sMilestone%20Plaza!5e0!3m2!1sen!2ske!4v1704706093109!5m2!1sen!2ske" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="row">
              <!-- <div class="col-md-5 info">
                <i class="ion-ios-location-outline"></i>
                <p>Thika road, Ruaraka</p>
              </div> -->
              <div class="col-md-4 info">
                <i class="ion-ios-email-outline"></i>
                <p>info@escrowpayafrica.com</p>
              </div>
              <div class="col-md-5 info">
                <i class="ion-ios-telephone-outline"></i>
                <p>+254702396416</p>
              </div>
            </div>

            <div class="form">
              <div id="sendmessage">Your message has been sent. Thank you!</div>
              <div id="errormessage"></div>
              <form action="handle-contact-form.php" method="POST" id="myForm">
                <div class="form-row">
                  <div class="form-group col-lg-6">
                    <!-- Name -->
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" data-rule="minlen:4" data-msg="Please enter at least 4 chars" required />
                    <div class="validation"></div>
                  </div>

                  <!-- Email -->
                  <div class="form-group col-lg-6">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" data-rule="email" data-msg="Please enter a valid email" required />
                    <div class="validation"></div>
                  </div>
                </div>

                <!-- Subject -->
                <div class="form-group">
                  <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" required/>
                  <div class="validation"></div>
                </div>

                <!-- Message -->
                <div class="form-group">
                  <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Please write something for us" placeholder="Message" required></textarea>
                  <div class="validation"></div>
                </div>

                <!-- Submit Button -->
                <?php
                                 // Check if the user's full name is set in the session
                                 if (isset($_SESSION['user_name'])) {
                                   echo '<div class="text-center"><button type="submit" title="Send Message" style="border: none;">Send Message</button></div>';
                                 }else{
                                   echo '<div class="text-center"><a style="border: none;" href="login.php">Login to send message</a></div>';
                                 }
                ?>

              </form>
            </div>
          </div>

        </div>

      </div>
    </section><!-- #contact -->

  </main>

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
EscrowPay Africa is a leading provider of secure and efficient escrow services, dedicated to revolutionizing online transactions. With a focus on transparency, security, and customer satisfaction, we empower individuals and businesses to trade with confidence. Our mission is to set new industry standards and ensure that every transaction is marked by trust, reliability, and convenience.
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

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("form1");


    form.addEventListener("submit", function(event) {
      event.preventDefault();

      // Get form values
      const activity = form.activity.value;
      const category = form.category.value;
      const item = form.item.value;
      const price = form.price.value;
      const amount = form.amount.value;

      // Store form values in local storage
      const formData = {
        activity,
        category,
        item,
        price,
        amount
      };
      localStorage.setItem("formDatatostore1", JSON.stringify(formData));

      // Redirect to transact.php
      window.location.href = "transact.php";

    });
    // Retrieve stored form data from local storage
    const storedData = localStorage.getItem("formDatatostore1");
    if (storedData) {
      const formData = JSON.parse(storedData);
      form.activity.value = formData.activity;
      form.category.value = formData.category;
      form.item.value = formData.item;
      form.amount.value = formData.amount;
    }

  });

  // JavaScript code to display session message
  var message = '<?php echo isset($_SESSION["message"]) ? $_SESSION["message"] : "" ?>';
  if (message !== '') {
    alert(message);
    <?php unset($_SESSION["message"]); ?>
  }
</script>
