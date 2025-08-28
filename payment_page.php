<?php
ob_start();
session_start();
// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php"); // Redirect to login page if not logged in
  exit();
}

include 'config.php'; // Include your database configuration

// mpesa pay start



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (isset($_POST['paynow'])) {




    $phoneNumber = $_POST['phoneNumber'];
    $amount = $_POST['amount'];


  // get access token start
  $urlaccess = 'https://sandbox.sasapay.app/api/v1/auth/token/?grant_type=client_credentials';
  $requestBody = array(
      'client_id' => '0IHI5fqGefQUhAfIrRpXBpoHCxav6Xnvj3UKOhu7',
      'client_secret' => 'EXCgYe44xD3Pu6wLW6xN1oGnMBsysr1H7924RGuorQfTw6vVeMz1WeSJDk18vgCEUPJcXbvtvZKhm1sQDsUKCWKEVvCcgKwiNyCgcHtpDhNre7XuKVDk2UIslv1UatWb',
  );

  $headers = array(
      'Authorization: Basic ' . base64_encode($requestBody['client_id'] . ':' . $requestBody['client_secret']),
  );

  $curl = curl_init();
  curl_setopt_array($curl, array(
      CURLOPT_URL => $urlaccess,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => $headers
  ));

  $response = curl_exec($curl);
  curl_close($curl);

  // Decode JSON response
  $responseData = json_decode($response, true);

  // Check if decoding was successful
  if ($responseData && isset($responseData['access_token'])) {
      // Access token is present, print it
      // echo "Access Token: " . $responseData['access_token'];
  } else {
      // Handle error or unexpected response
      echo "Error: Unable to retrieve access token.";
  }
  // get access token end



      $url = 'https://sandbox.sasapay.app/api/v1/payments/request-payment/';

      // Create the payload data
      $curl_post_data = [
          "MerchantCode" => "57765",//"85431",
          "NetworkCode" => "63902",
          "PhoneNumber" => $phoneNumber,
          "TransactionDesc" => "Escrow Goods",
          "AccountReference" => "0702396416",
          "Currency" => "KES",
          "Amount" => $amount,
          "TransactionFee" => 0,
          "CallBackURL" => "https://www.escrowpayafrica.com/confirmation.php"
      ];

      // Print the payload for debugging
      // echo "Request Payload: " . json_encode($curl_post_data) . "<br>";

      // Initialize cURL session
      $curl = curl_init();

      // Set cURL options
      curl_setopt($curl, CURLOPT_URL, $url);
      curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json', 'Authorization:Bearer ' . $responseData['access_token']));
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($curl, CURLOPT_POST, true);
      curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));

      // Execute cURL session
      $response = curl_exec($curl);

      // Check for cURL errors
      if (curl_error($curl)) {
          $curl_response = curl_error($curl);
          curl_close($curl);
          return $curl_response;
      }

      // Close cURL session
      curl_close($curl);
      echo '<script>alert("Kindly check your phone to complete the payment process. Thank you!");
      window.location.href = "confirmation.php";
      </script>';

      // Output the response for debugging
      // echo "Response: " . $response;
  //     if ($response) {
  //     echo '<script>window.history.back();</script>';

  // }
   exit();

}
}


// mpesa pay end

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
    <p> Payment for <?php echo $_SESSION["user_name"]; ?></p>

  </div>
  <div class="tablecontainer">
    <?php
    $transactionId = $_POST['transaction_id'];
    $_SESSION["transaction_id"] = $transactionId;
    // Query to retrieve transaction details
    $sql = "SELECT * FROM transactions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $transactionId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if any transactions are found
    if ($result->num_rows === 1) {
      echo "<table>";
      echo "<tr>
                  <th>Category</th>
                  <th>Item</th>
                  <th>Amount</th>
                  <th>Fees</th>
                  <th>Paid By</th>
                  <th>Delivery Charges</th>
                  <th>Terms & Conditions</th>
                  <th>Due Date</th>
                  <th>Seller Name</th>
                  <th>Seller Phone</th>
                  <th>Seller Country</th>
                  <th>Total Charges</th>
                  <th>Accepted</th>
                  <th>Transaction Completed</th>
              </tr>";

      while ($row = $result->fetch_assoc()) {
        $_SESSION["item"] = $row['item'];
        echo "<tr>";
        echo "<td>" . $row['category'] . "</td>";
        echo "<td>" . $row['item'] . "</td>";
        echo "<td>" . number_format($row['amount']) . "</td>";
        echo "<td>" . number_format($row['fees']) . "</td>";
        echo "<td>" . $row['paidby'] . "</td>";
        echo "<td>" . $row['deliveryCharges'] . "</td>";
        echo "<td>" . $row['termsAndConditions'] . "</td>";
        echo "<td>" . $row['dueDate'] . "</td>";
        echo "<td>" . $row['sellerName'] . "</td>";
        echo "<td>" . $row['sellerPhoneNumber'] . "</td>";
        echo "<td>" . $row['sellerCountry'] . "</td>";
        echo "<td>" . number_format($row['totalcharges']) . "</td>";
        echo "<td style='color:blue;'>" . $row['accepted'] . "</td>";
        echo "<td style='color:brown;'>" . $row['completed'] . "</td>";
        // ... continue for other columns
        // finishpay button with form


        echo "</tr>";
      }

      echo "</table>";


    } else {
      echo "No transactions found.";
    }

    ?>
    <br>

  </div>



  <div class="titl">

<div class="transaction-buttons">
      <button onclick="showTransactionDetails('mpesa')" style="background-color:#4caf50;border-radius:0 10px" id="mpesa_btn">M-Pesa</button>
      <button onclick="showTransactionDetails('equity')" style="background-color:#59ABE3;border-radius:10px 10px 0 0;" id="bank_btn">PesaLink</button>
      <button onclick="showTransactionDetails('swift')" style="background-color:#59ABE3;border-radius:10px 0;" id="rtgs_btn">RTGS/SWIFT</button>
      <!--<button onclick="showTransactionDetails('cooperative')" style="background-color:#4B77BE">Co-operative</button>-->
    </div>


    <!-- M-Pesa Transaction Details -->
    <div class="transaction-details active" id="mpesa-details">
      <img src="img/mpesa.png" style="width:100%;">

        <!-- <img src="img/sasa.png" style="width:100%;"> -->
        <!-- <a>EscrowPay Africa has partnered with <strong>SasaPay</strong>, a leading payment processing company, to ensure all customer payments and details are handled with the highest level of security.</a> -->
<br><br>
      <!-- M-PESA prompt start -->

      <div class="prompt" id="prompt">
        <p style="text-decoration:underline;">M-Pesa Prompt</p>
       <form action="" method="post">
            <input type="text" name="phoneNumber" id="phoneNumber" placeholder="Enter phone number to pay by prompt" oninput="checkInput()">
           <input type="text" name="amount" id="amount"  placeholder ='
            <?php
    $transactionId = $_POST['transaction_id'];
    $_SESSION["transaction_id"] = $transactionId;
    $amounttopay = 1;
    // Query to retrieve transaction details
    $sql = "SELECT * FROM transactions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $transactionId);
    $stmt->execute();
    $result = $stmt->get_result();
    // Check if any transactions are found
    if ($result->num_rows === 1) {
      while ($row = $result->fetch_assoc()) {
        $_SESSION["item"] = $row['item'];
        echo "<td>" . $row['totalcharges'] . "</td>";
        $amounttopay = $row['totalcharges'];
      }

    }

    ?>

           ' value='<?php echo $amounttopay; ?>' readonly style="display:none">
           <p>You will pay Ksh: <?php echo number_format($amounttopay); ?></p>
          <button type="submit" name="paynow" id="payNowButton" style="display: none;" onclick="showPreloader()">Initiate Transaction</button>
        </form>
        </div>
       <!-- M-PESA prompt end -->
       <br>
     <p id="alertParagraph">Or <a href="#" id="toggleMpesaPrompt">Pay Manually</a></p>


    <div class="lipa-form" id="lipa-form">
       <ul >
         <h5>M-Pesa Transaction Details</h5>
        <li>Go to <strong>"Lipa na Mpesa"</strong> on your phone</li>
        <li>Select <strong>"Paybill"</strong></li>
        <li>Enter Paybill Number <strong>756 756</strong></li>
        <li>Enter Account Number <strong>577 65</strong></li>
        <li>Account Name <strong>Sasa Pay</strong></li>
        <li>Enter amount <strong>
            <?php

    $transactionId = $_POST['transaction_id'];
    $_SESSION["transaction_id"] = $transactionId;
    $amounttopay = 1;
    // Query to retrieve transaction details
    $sql = "SELECT * FROM transactions WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $transactionId);
    $stmt->execute();
    $result = $stmt->get_result();
    // Check if any transactions are found
    if ($result->num_rows === 1) {
      while ($row = $result->fetch_assoc()) {
        $_SESSION["item"] = $row['item'];
        echo "<td>" . number_format($row['totalcharges']) . "</td>";
        $amounttopay = $row['totalcharges'];
      }

    }


            ?>



        </strong>
        </li>
        <li>Enter your Mpesa Pin and confirm</li>
        <li>Insert <strong>Last 4 digits</strong> of M-Pesa transaction code when transaction is complete.</li>

      </ul>
    </div>




    </div>

    <!-- I$M bank Transaction Details -->
    <!-- HTML structure with dropdown selection -->


<!-- Display transaction details and instructions -->

<div class="transaction-details" id="equity-details">
  <img src="img/bank.png" style="width:100%;">
     <!-- <img src="img/sasa.png" style="width:100%;"> -->
        <!-- <a>EscrowPay Africa has partnered with <strong>SasaPay</strong>, a leading payment processing company, to ensure all customer payments and details are handled with the highest level of security.</a>
 -->


    <!-- Dropdown for selecting the bank -->
  <!-- <label for="bank-selection" style="font-weight: bold; margin-bottom: 10px;">Select Bank:</label>
    <select id="bank-selection" name="bank" style="padding: 5px; border: 1px solid #ccc; border-radius: 4px; width: 200px;">
        <option value="default">Select</option>
        <option value="charted">Standard Chartered Bank</option>
        <option value="i&m">I&M Bank</option>
        <option value="equity">Equity Bank</option>
        <option value="absa">Absa Bank</option>
        <option value="coop">Co-operative Bank</option>
        <option value="familyb">Family Bank</option>
        <option value="ncba">NCBA Loop Bank</option>
        <option value="dib">DIB Bank</option>

    </select> -->


    <!-- Display transaction details -->
    <ul>
        <div id="instructions"></div>

          <h5>Pesa Link Transaction Details</h5>

         <li>Account Number <strong>01903389726350</strong></li>
         <li>Account Name <strong>EPA ESCROW SERVICES</strong></li>
         <li>Enter amount <strong>
             <?php

       $transactionId = $_POST['transaction_id'];
       $_SESSION["transaction_id"] = $transactionId;
       $amounttopay = 1;
       // Query to retrieve transaction details
       $sql = "SELECT * FROM transactions WHERE id = ?";
       $stmt = $conn->prepare($sql);
       $stmt->bind_param("i", $transactionId);
       $stmt->execute();
       $result = $stmt->get_result();
       // Check if any transactions are found
       if ($result->num_rows === 1) {
       while ($row = $result->fetch_assoc()) {
         $_SESSION["item"] = $row['item'];
         echo "<td>" . number_format($row['totalcharges']) . "</td>";
         $amounttopay = $row['totalcharges'];
       }

       }


             ?>



         </strong>
         </li>
         <li>Address: Nairobi</li>
         <li>Insert <strong>Bank Account Name</strong> below when transaction is complete.</li>


    </ul>
</div>

<!-- Display transaction details and instructions -->
<script>
    // JavaScript code to update transaction details and display instructions based on the selected bank
    document.getElementById('bank-selection').addEventListener('change', function () {
        var selectedBank = this.value;

        // Update transaction details and display instructions based on the selected bank
        switch (selectedBank) {
            case 'equity':
                // Display instructions for Equity Bank
                var instructions = `

                        <ul>
                              <li>Login to the App.</li>
                              <li>Under Send Money, select Another Bank.</li>
                              <li>Select Equity account to debit from.</li>
                              <li>Under Send To, select to a phone-linked account.</li>
                              <li>Enter the phone number <strong>0742 555 000</strong>, click on Continue.</li>
                              <li>Under Select the Recipient, select <strong>SasaPay KCB</strong>.</li>
                              <li>Enter the amount.</li>
                              <li>Under Payment Reason, enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                              <li>Click Send Money, receive OTP to confirm payment, and click Submit.</li>
                              <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                            </ul>
                             for EPA Escrow Services.</li>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            // Add cases and instructions for other banks as needed
            case 'charted':
                // Update details for KCB Bank and provide instructions
                var instructions = `
                <ul>
                      <li>Login.</li>
                      <li>On dashboard, select local transfers.</li>
                      <li>Add beneficiary:
                        <ul>
                          <li>Beneficiary type: Select local other bank beneficiary.</li>
                          <li>Account type: Select mobile number.</li>
                          <li>Beneficiary name: SasaPay.</li>
                          <li>Beneficiary mobile number: <strong>0742 555 000</strong>.</li>
                          <li>Beneficiary address: Nairobi.</li>
                        </ul>
                      </li>
                      <li>Select Next, accept the terms and conditions.</li>
                      <li>Click on Confirm and confirm the OTP request.</li>
                      <li>Click on Make transfer.</li>
                      <li>Select beneficiary list.</li>
                      <li>Click on <strong>SasaPay</strong>.</li>
                      <li>Select beneficiary bank: KCB (only one on the list).</li>
                      <li>Enter amount.</li>
                      <li>Transfer reference reason: Enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                      <li>Click on Next.</li>
                      <li>Accept terms and conditions after confirming the details.</li>
                      <li>Click Accept.</li>
                      <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                    </ul>


                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'i&m':
                // Update details for Absa Bank and provide instructions
                var instructions = `
                <ul>
                      <li>Login to the app.</li>
                      <li>Click PesaLink.</li>
                      <li>PesaLink to Phone.</li>
                      <li>Input phone number: <strong>0742 555 000</strong>.</li>
                      <li>Fetch for it to pick <strong>Sasapay KCB 40401000</strong>.</li>
                      <li>Input transaction amount.</li>
                      <li>+ Add a payment description: Enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                      <li>Select payment info.</li>
                      <li>Click Next.</li>
                      <li>Click Send Money.</li>
                      <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                    </ul>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'absa':
                // Update details for Central Bank and provide instructions
                var instructions = `
                <ul>
                  <li>Login.</li>
                  <li>Click on Transact.</li>
                  <li>Select PesaLink.</li>
                  <li>Select Cellphone number and key in the number <strong>254 742 555 000</strong>, then click on Verify.</li>
                  <li>Select account to send from and input amount.</li>
                  <li>Reason for payment: Enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                  <li>Click on Continue.</li>
                  <li>Accept the transaction fee and click Make Payment.</li>
                  <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                </ul>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'coop':
                // Update details for Stanbic Bank and provide instructions
                var instructions = `
                <ul>
                  <li>Login to the App.</li>
                  <li>Click on PesaLink.</li>
                  <li>Select Mobile number.</li>
                  <li>Enter the mobile number: <strong>0742 555 000</strong>.</li>
                  <li>Click on Get destination bank, which is KCB.</li>
                  <li>Select the Co-operative account to debit from and enter amount.</li>
                  <li>Under payment reason, enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                  <li>Click Next and confirm the details.</li>
                  <li>Click Send and receive OTP to confirm payment, then click Submit.</li>
                  <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                </ul>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'familyb':
                // Update details for Stanbic Bank and provide instructions
                var instructions = `
                <ul>
                      <li>Log in.</li>
                      <li>Click on Send Money.</li>
                      <li>Select PesaLink.</li>
                      <li>Select PesaLink Transfer.</li>
                      <li>Fill in the details: Select the account you are debiting from.</li>
                      <li>Under Select Sender, select Mobile number and enter mobile number <strong>0742 555 000</strong>.</li>
                      <li>Enter the amount.</li>
                      <li>Under Enter Remark, enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                      <li>Click on Submit.</li>
                      <li>Confirm details, enter PIN.</li>
                      <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                    </ul>


                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'ncba':
                // Update details for Stanbic Bank and provide instructions
                var instructions = `
                <ul>
                  <li>Log in to your Loop App.</li>
                  <li>Select Send Money.</li>
                  <li>To Mobile Number, select PesaLink.</li>
                  <li>Enter mobile number <strong>0742 555 000</strong>, click Next.</li>
                  <li>Fill in the details for "Who do you want to pay":
                    <ol>
                      <li>Beneficiary Name: SASAPAY.</li>
                      <li>Beneficiary Bank: KCB.</li>
                    </ol>
                    Click Next.
                  </li>
                  <li>Enter the amount.</li>
                  <li>Transfer Reason: Enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                  <li>Click Next.</li>
                  <li>Confirm the account you want to credit from. Click Confirm.</li>
                  <li>Click Pay Now.</li>
                  <li>Enter PIN.</li>
                  <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                </ul>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            case 'dib':
                // Update details for Stanbic Bank and provide instructions
                var instructions = `
                <ul>
                  <li>Login to the App.</li>
                  <li>Click on Fund Transfer.</li>
                  <li>Click on PesaLink, send to phone.</li>
                  <li>Enter the mobile number <strong>0742 555 000</strong> and click Validate Phone.</li>
                  <li>Enter the amount.</li>
                  <li>Select the Co-operative account to debit from and enter the amount.</li>
                  <li>Under Reason for Payment, enter SasaPay account number for EPA Escrow Services, which is <strong>57765</strong>.</li>
                  <li>Click Proceed.</li>
                  <li>Confirm details, enter PIN, and click on Accept.</li>
                  <li>Funds transferred to SasaPay Account for EPA Escrow Services.</li>
                </ul>

                `;
                document.getElementById('instructions').innerHTML = instructions;
                break;
            default:
                // Handle the default case

                break;
        }
    });
</script>
<!-- Display transaction details and instructions -->



    <!-- Cooperative Bank Transaction Details -->
    <!--<div class="transaction-details" id="cooperative-details">-->
    <!--  <h5>Co-operative Bank Transaction Details</h5>-->
      <!-- Add Cooperative Bank transaction details here -->
    <!--  <ul>-->
    <!--    <li>Go to <strong>"Lipa na Mpesa"</strong> on your phone</li>-->
    <!--    <li>Select <strong>"Pay Bill"</strong></li>-->
    <!--    <li>Enter Paybill number as <strong>200400</strong></li>-->
    <!--    <li>Input Co-operative account <strong>01234567897</strong></li>-->
    <!--    <li>Input amount</li>-->
    <!--    <li>Input your Mpesa Pin and confirm</li>-->
    <!--    <li>Copy <strong>Ref. code</strong> sent to you when transaction is complete</li>-->
    <!--  </ul>-->
    <!--</div>-->
<!-- swift details -->
<div class="transaction-details" id="swift-details">
  <img src="img/rtgs.png" style="width:100%;padding:50px;">

    <!-- <img src="img/sasa.png" style="width:100%;"> -->
    <!-- <a>EscrowPay Africa has partnered with <strong>SasaPay</strong>, a leading payment processing company, to ensure all customer payments and details are handled with the highest level of security.</a> -->
    <ul >
      <h5>RTGS/SWIFT Transaction Details</h5>

     <li>Account Number <strong>01903389726350</strong></li>
     <li>Account Name <strong>EPA ESCROW SERVICES</strong></li>
     <li>Enter amount <strong>
         <?php

   $transactionId = $_POST['transaction_id'];
   $_SESSION["transaction_id"] = $transactionId;
   $amounttopay = 1;
   // Query to retrieve transaction details
   $sql = "SELECT * FROM transactions WHERE id = ?";
   $stmt = $conn->prepare($sql);
   $stmt->bind_param("i", $transactionId);
   $stmt->execute();
   $result = $stmt->get_result();
   // Check if any transactions are found
   if ($result->num_rows === 1) {
   while ($row = $result->fetch_assoc()) {
     $_SESSION["item"] = $row['item'];
     echo "<td>" . number_format($row['totalcharges']) . "</td>";
     $amounttopay = $row['totalcharges'];
   }

   }


         ?>



     </strong>
     </li>
     <li>Address: Nairobi</li>
     <li>Insert <strong>Bank Account Name</strong> below when transaction is complete.</li>

   </ul>
</div>
<!-- swift end -->

    <div class="code-input">
      <h3> Confirm Payment for <?php echo $_SESSION["user_name"]; ?></h3>
      <form action="finishpayment.php" method="POST" enctype="multipart/form-data" id="mpesaform">
        <label for="payment_method">Select Payment Method</label> <br>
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

      <form action="bankfinishpayment.php" method="POST" enctype="multipart/form-data" id="bankform">
        <label for="payment_method">Select Payment Method</label> <br>
        <select id="payment_method" name="payment_method" required>

          <option value="Bank">Bank Transfer</option>
        </select> <br>
          <label for="verification_code">Pay then enter Bank account Name </label> <br>
        <input type="text" id="verification_code" name="verification_code" placeholder="Bank Account Name" required> <br>
        <!-- <label for="verification_code">Pay then enter Bank Account Name</label> <br> -->
        <input type="text" id="accountname" name="accountname" placeholder="Bank Account Name ie.) KCB" style="display:none;"> <br>
        <!--<label for="payment_method">Delivery Pin</label> <br>-->
        <input type="text" id="delivery_code2" name="delivery_code" required readonly style="display:none;">
        <!-- <label for="paydate">Transaction date</label> <br> -->
    <input type="date" id="paydate2" name="paydate" required readonly style="display:none;">
        <button type="submit" name="completepay" onclick="showPreloader()">Complete payment</button>
      </form>

      <form action="bankfinishpayment.php" method="POST" enctype="multipart/form-data" id="swiftform">
        <label for="payment_method">Select Payment Method</label> <br>
        <select id="payment_method" name="payment_method" required>

          <option value="RTGS">RTGS Transfer</option>
        </select> <br>
          <label for="verification_code">Pay then enter Bank account Name </label> <br>
        <input type="text" id="verification_code" name="verification_code" placeholder="Bank Account Name" required> <br>
        <!-- <label for="verification_code">Pay then enter Bank Account Name</label> <br> -->
        <input type="text" id="accountname" name="accountname" placeholder="Bank Account Name ie.) KCB" style="display:none;"> <br>
        <!--<label for="payment_method">Delivery Pin</label> <br>-->
        <input type="text" id="delivery_code2" name="delivery_code" required readonly style="display:none;">
        <!-- <label for="paydate">Transaction date</label> <br> -->
    <input type="date" id="paydate2" name="paydate" required readonly style="display:none;">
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
     // Hide both forms initially
    // document.getElementById('mpesaform').style.display = 'none';
    document.getElementById('bankform').style.display = 'none';
    document.getElementById('swiftform').style.display = 'none';
    function showTransactionDetails(transactionType) {
      // Hide all transaction details divs
      var transactionDetailsDivs = document.querySelectorAll('.transaction-details');
      for (var i = 0; i < transactionDetailsDivs.length; i++) {
        transactionDetailsDivs[i].classList.remove('active');
      }

      // Show the selected transaction details div
      document.querySelector('#' + transactionType + '-details').classList.add('active');



    // Show the selected form based on the transactionType
    if (transactionType === 'mpesa') {
      document.getElementById('mpesaform').style.display = 'block';
      document.getElementById('bankform').style.display = 'none';
        document.getElementById('swiftform').style.display = 'none';
      document.getElementById('mpesa_btn').style.backgroundColor = '#4caf50';
      document.getElementById('bank_btn').style.backgroundColor = '#59ABE3';
      document.getElementById('rtgs_btn').style.backgroundColor = '#59ABE3';
    } else if (transactionType === 'equity') {

      document.getElementById('bankform').style.display = 'block';
      document.getElementById('mpesaform').style.display = 'none';
        document.getElementById('swiftform').style.display = 'none';
      document.getElementById('mpesa_btn').style.backgroundColor = '#59ABE3';
      document.getElementById('bank_btn').style.backgroundColor = '#2e9aab';
      document.getElementById('rtgs_btn').style.backgroundColor = '#59ABE3';

    }else if (transactionType === 'swift'){
      document.getElementById('swiftform').style.display = 'block';
      document.getElementById('mpesaform').style.display = 'none';
        document.getElementById('bankform').style.display = 'none';
      document.getElementById('mpesa_btn').style.backgroundColor = '#59ABE3';
      document.getElementById('bank_btn').style.backgroundColor = '#59ABE3';
      document.getElementById('rtgs_btn').style.backgroundColor = 'gray';
    }
    }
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
        document.addEventListener('DOMContentLoaded', function() {
            // Get the M-PESA prompt div
            var mpesaPrompt = document.querySelector('.lipa-form');
            var promptform = document.querySelector('.prompt');

            // Get the link to toggle the M-PESA prompt
            var toggleLink = document.getElementById('toggleMpesaPrompt');
            toggleLink.innerHTML = 'Pay Manually';

            // Add a click event listener to the link
            toggleLink.addEventListener('click', function(event) {
                // Prevent the default behavior of the link
                event.preventDefault();

                // Toggle the class to trigger the transition effect
                mpesaPrompt.classList.toggle('visible');
                promptform.classList.toggle('shownow');
                  toggleLink.innerHTML = toggleLink.innerHTML === 'Use Mpesa Prompt' ? 'Pay Manually' : 'Use Mpesa Prompt';
            });
        });
    </script>
    <script>
            document.getElementById("loader2").style.display = "none";
            function showPreloader() {
                document.getElementById("loader2").style.display = "";
                // You can perform form submission here
                // For example, you can use AJAX to submit the form data to the server
                // After the form submission is complete, hide the preloader



            }
            function checkInput() {
           var phoneNumberInput = document.getElementById('phoneNumber');
           var payNowButton = document.getElementById('payNowButton');

           // Check if the input value is not empty
           if (phoneNumberInput.value.trim() !== '') {
               payNowButton.style.display = 'inline-block'; // Show the button
           } else {
               payNowButton.style.display = 'none'; // Hide the button
           }
       }


        </script>
