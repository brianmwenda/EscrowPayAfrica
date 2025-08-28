<?php
ini_set('session.gc_maxlifetime', 0);
session_start();
include 'config.php';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get user input

    $phone1 = mysqli_real_escape_string($conn, $_POST['phone']);

    // Remove spaces and hyphens
    $phone = str_replace(array(' ', '-'), '', $phone1);

    // Check if the phone number starts with +254 or 254
    if (substr($phone, 0, 4) === '+254' || substr($phone, 0, 3) === '254') {
        // If so, add a leading 0
        $phone = '0' . substr($phone, -9);
    }

    $password = $_POST["password"];
    $remember = isset($_POST["remember"]) ? $_POST["remember"] : false;

    if ($password === "BenNdwigaAdmin123!@#$") {
        // Retrieve user data from the database
        $sql = "SELECT * FROM admin WHERE phone = '$phone'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                $_SESSION["user_id"] = $row["id"]; // Store user ID in the session
                $_SESSION["user_name"] = $row["name"]; // Store user name in the session
                $_SESSION["user_phone_number"] = $phone;

                // Set a persistent authentication token in a session if "Remember Me" is checked
                if ($remember) {
                    $token = generateToken(); // You should implement a secure token generation function
                    $_SESSION["remember_token"] = $token;
                }

                header("Location: admin/adminhome.php"); // Redirect to home page after successful login
                exit();
            } else {

                echo "<script>
              alert('Invalid credentials');
              window.location.href = 'login.php'; // Redirect using JavaScript
          </script>";
            }
        } else {

            echo "<script>
        alert('Invalid credentials');
        window.location.href = 'login.php'; // Redirect using JavaScript
    </script>";
        }

        $conn->close();
    } else {
        // Retrieve user data from the database
        $sql = "SELECT * FROM users WHERE phone = '$phone' OR email = '$phone'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                $_SESSION["user_id1"] = $row["id"]; // Store user ID in the session
                $_SESSION["user_name1"] = $row["name"]; // Store user name in the session
                $_SESSION["buyer_phone1"] = $row["phone"]; // Store user name in the session
                $_SESSION["buyer_phone"] = $row["phone"];
                // Set a persistent authentication token in a session if "Remember Me" is checked
                if ($remember) {
                    $token = generateToken(); // You should implement a secure token generation function
                    $_SESSION["remember_token"] = $token;
                }

                if ($row["otp_verified"] == 1) {
                     $_SESSION["user_name"] = $_SESSION["user_name1"]; // Store user name in the session
                    $_SESSION["user_id"] = $_SESSION["user_id1"]; // Store user ID in the session
                    $_SESSION["buyer_phone"] = $_SESSION["buyer_phone1"]; // Store user name in the session
                    header("Location: index.php"); // Redirect to home page after successful login
                    $_SESSION["otpverified"] = "yes";
                    exit();
                } else {
                    header("Location: otp.php"); // Redirect to otp page
                    $_SESSION["otpverified"] = "no";
                    exit();
                }
            } else {
                echo "<script>
            alert('Invalid credentials');
            window.location.href = 'login.php'; // Redirect using JavaScript
        </script>";
            }
        } else {

            echo "<script>
        alert('Invalid credentials');
        window.location.href = 'login.php'; // Redirect using JavaScript
    </script>";
        }

        $conn->close();
    }
}

function generateToken($length = 32)
{
    // Generate a random binary string
    $randomBinary = random_bytes($length);

    // Convert the binary string to a hexadecimal representation
    $token = bin2hex($randomBinary);

    return $token;
}
