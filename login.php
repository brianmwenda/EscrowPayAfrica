<?php
session_start();
// Database connection
include 'config.php';
include 'sms-services.php';

// Check if the remember_token session is set
if (isset($_SESSION["remember_token"]) && $_SESSION["otpverified"] == "yes"){
  header("Location: index.php"); // Redirect to home page
  exit();
}

// Check if the form is submitted
$nameerror = null;
$emailerror = null;
$phoneerror = null;
$passworderror = null;
$passwordmatcherror = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Get user input
  $name = $_POST["name"];
  $email = $_POST["email"];
  $phone1 = $_POST["phone"];

    // Remove spaces and hyphens
    $phone = str_replace(array(' ', '-'), '', $phone1);

    // Check if the phone number starts with +254 or 254
    if (substr($phone, 0, 4) === '+254' || substr($phone, 0, 3) === '254') {
        // If so, add a leading 0
        $phone = '0' . substr($phone, -9);
    }

  $password = $_POST["password"];
  $confirmpassword = $_POST["confirm-password"];

  // Check if the username or phone number already exists in the database

  $phoneExistsQuery = "SELECT * FROM users WHERE phone = '$phone'";
  $emailExistsQuery = "SELECT * FROM users WHERE email = '$email'";


  $phoneExistsResult = $conn->query($phoneExistsQuery);
  $emailExistsResult = $conn->query($emailExistsQuery);

  if ($emailExistsResult->num_rows > 0) {
    $emailerror = "Email already in use!";
    echo '<script>alert("Registration failed! The Email already exists!");</script>';
  }elseif ($phoneExistsResult->num_rows > 0) {
    $emailerror = "Email already in use!";
    echo '<script>alert("Registration failed! The Phone already exists!");</script>';
  }
  else {
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailerror = "Invalid email format!";
      echo '<script>alert("Registration failed! Invalid email format!");</script>';
    } else {
      // Validate phone number
      if (!is_numeric($phone) || strlen($phone) !== 10) {
        $phoneerror = "Invalid phone number format!";
        echo '<script>alert("Registration failed! Invalid phone number format!");</script>';
      } else {
        // Validate password
        if ($password !== $confirmpassword) {
          $passwordmatcherror = "Passwords do not match!";
          echo '<script>alert("Registration failed! Passwords do not match!");</script>';
        } elseif (
           strlen($password) < 6  )
         {
          $passworderror = "Password length is less than 6 characters.";
          echo '<script>alert("Registration failed! Password length is less than 6 characters.");</script>';
        } else {
          $hashedPassword = password_hash($password, PASSWORD_BCRYPT); // Hash the password

          $otp = rand(100000, 999999);

          // Make sure the otp is unique
          $otpExistsQuery = "SELECT * FROM users WHERE otp = '$otp'";
          $otpExistsResult = $conn->query($otpExistsQuery);

          while ($otpExistsResult->num_rows > 0) {
            $otp = rand(100000, 999999);
            $otpExistsQuery = "SELECT * FROM users WHERE otp = '$otp'";
            $otpExistsResult = $conn->query($otpExistsQuery);
          }

          // Insert data into the database
          $sql = "INSERT INTO users (email, name, phone, password, otp) VALUES ('$email', '$name', '$phone', '$hashedPassword', '$otp')";

          if ($conn->query($sql) === true) {
              $_SESSION["buyer_phone"] = $phone;
            // Send otp to user
            $message = "Use this OTP to verify your account: $otp \n\nRegards\nEscrow Pay Africa";
            sendSms($phone, $message);

            // send email starts
            // SQL query
            $sql = "SELECT email FROM users WHERE phone = '$phone'";
              $result = $conn->query($sql);

            // Check if a result was found
            if ($result) {
                $row = $result->fetch_assoc();

                if ($row) {
                    $email1 = $row['email'];
                    // echo '<script>alert("' . $email1 . '");</script>';
                    $reset_link = "https://www.escrowpayafrica.com/otp.php";
                    $email_subject = "Account Verification";
                    $email_body = "To verify your phone, please use the following OTP: $otp";

                    // mail($email, $email_subject, $email_body);

                    include 'handle-email-sms.php';

                    sendemailsms($email1, $email_subject, $email_body);
                }
            }
            // send email end
            $message = 'Registration was successful! We have sent you an OTP to your SMS & Email (' . htmlspecialchars($email1) . '). Please use it to verify your phone.';
            echo '<script>alert("' . $message . '");';
            echo 'window.location.href = "otp.php";</script>';
          } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
          }

          $conn->close();
        }
      }
    }
  }
}
?>



<!DOCTYPE html>
<!-- Coding by CodingLab || www.codinglabweb.com -->
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="apple-mobile-web-app-capable" content="yes">
  <title>EscrowPayAfrica</title>
  <link href="img/png/logo-color.png" rel="icon">
  <link rel="stylesheet" href="landing.css" />
  <!-- Unicons -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
  <link href="css/style.css" rel="stylesheet">

  <?php
  if ($phoneerror != null) {
  ?> <style>
      .phone-error {
        display: block
      }
    </style> <?php
            }
            if ($emailerror != null) {
              ?> <style>
      .email-error {
        display: block
      }
    </style> <?php
            }
            if ($passworderror != null) {
              ?> <style>
      .password-error {
        display: block
      }
    </style> <?php
            }
            if ($passwordmatcherror != null) {
              ?> <style>
      .confirm-error {
        display: block
      }
    </style> <?php
            }
              ?>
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

    <!-- <div class="countdown-container">-->
    <!--    <h1>Launch Countdown </h1>-->
    <!--    <div id="countdown"></div>-->
    <!--    <p id="remaining-time"></p>-->
    <!--</div>-->


  <!-- Header -->

  <header id="header" class="fixed-top">
    <div class="container">

      <div style="display:flex;justify-content:space-around;">
        <!-- Uncomment below if you prefer to use an image logo -->
        <div class="">
          <a href="index.php#intro" class="scrollto" id="log">Escrow<a href="index.php#intro" style="color:#405394;" id="log">PayAfrica</a> </a>
        </div>
        <div class="">
          <a href="index.php#intro" class="scrollto" id="log"  style="background-color:#007bff;border-radius:0 10px;color:white;padding:10px;font-size:15px">Home</a>
        </div>
        <!-- <h1 class="text-light"><a href="#header"><span>NewBiz</span></a></h1> -->


      </div>



    </div>
  </header><!-- #header -->

  <!-- Home -->
  <section class="home">


    <div class="information2">
      <!-- <img src="img/logo.png" alt=""> -->
      <br><br>



    </div>

    <div class="form_container">

        <div class="form form_switch" id="switchContainer">
        <div class="login_signup">
            <p>Don't have an account?</p> <br><br>
            <a href="#" id="signup" class="button">Sign Up</a>
        </div>
        <div class="login_signup">
            <p>Already have an account?</p> <br><br>
            <a href="#" id="login" class="button">Log In</a>
        </div>
    </div>
      <!-- <i class="uil uil-times form_close"></i> -->
      <!-- Login From -->

      <div class="form login_form" id="loginform">


        <form action="loginconfig.php" method="post" enctype="multipart/form-data">
          <h2 style="font-family:serif;">Login</h2>

          <div class="input_box">
            <input type="text" name="phone" placeholder="Enter your Phone/Email" required />
            <i class="uil uil-phone email"></i>
          </div>
          <div class="input_box">
            <input type="password" name="password" placeholder="Enter your password" required />
            <i class="uil uil-lock password"></i>
            <i class="uil uil-eye-slash pw_hide"></i>
          </div>

          <div class="option_field">
            <span class="checkbox">
              <input type="checkbox" id="check" name="remember" checked/>
              <label for="check">Remember me</label>
            </span>
            <a href="forgotpass.php" class="forgot_pw">Forgot password?</a>
          </div>

          <button type="submit" class="button">Login Now</button><br><br>

          <div class="login_signup">
                <a href="login.php" class="button" style="color:white;padding:10px">Go Back</a>
            <a href="tel:+254702396416" class="button" style="color:white;padding:10px">Call For Help</a>
          </div>

        </form>
      </div>

      <!-- Signup From -->
      <div class="form signup_form" id="signupform">
        <form action="login.php" method="post" enctype="multipart/form-data">
          <h2 style="font-family:serif;">Signup</h2>

          <div class="input_box">
            <input type="text" name="name" placeholder="Enter your name" required />
            <i class="uil uil-users-alt email"></i>
            <p class="error phone-error">
              <?php echo $nameerror; ?>
            </p>
          </div>
          <div class="input_box">
            <input type="tel" name="phone" placeholder="Enter your phone" required />
            <i class="uil uil-phone email"></i>
            <p class="error phone-error">
              <?php echo $phoneerror; ?>
            </p>

          </div>
          <div class="input_box">
            <input type="email" name="email" placeholder="Enter your email" required autocomplete="off"/>
            <i class="uil uil-fast-mail email"></i>
            <p class="error email-error">
              <?php echo $emailerror; ?>
            </p>

          </div>
          <div class="input_box">
            <input type="password" name="password" placeholder="Create 6 character password" required />
            <i class="uil uil-lock password"></i>
            <i class="uil uil-eye-slash pw_hide"></i>

            <p class="error password-error">

              <?php echo $passworderror; ?>
            </p>
          </div>
          <div class="input_box">
            <input type="password" name="confirm-password" placeholder="Confirm 6 character password" required />
            <i class="uil uil-lock password"></i>
            <i class="uil uil-eye-slash pw_hide"></i>
            <p class="error confirm-error">
              <?php echo $passwordmatcherror; ?>
            </p>
              <!--<p>-->
              <!--  <li style="font-size:10px">Password must be at least 8 characters long</li>-->
              <!--              </p>-->
          </div>


          <button class="button">Signup Now</button><br><br>


          <div class="login_signup">
              <a href="login.php" class="button" style="color:white;padding:10px">Go Back</a>
              <a href="tel:+254702396416" class="button" style="color:white;padding:10px">Call For Help</a>

            </div>
        </form>
      </div>
    </div>

  </section>



  <script src="script.js"></script>

</body>

</html>
