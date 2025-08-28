<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "escrowpa_escrowpayafrica";


$emailUsername = 'info@escrowpayafrica.com';
$emailPassword = 'm4HR_K_wRYH47vU';
$recepient = 'info@escrowpayafrica.com';

//
// $servername = "localhost";
// $username = "escrowpa_ben";
// $password = "BenNdwiga123!@#";
// $dbname = "escrowpa_escrowpayafrica";

$conn = new mysqli($servername, $username, $password, $dbname);

// SMS API Details
define("API_URL", "https://sms.textsms.co.ke/api/services/sendsms/");
define("API_KEY", 'fb6c47094053ad569054f5a374c8ae8f');
define("SENDER_NAME", "Escrow");

// app Token DZ7BeOygOh3nPvse7SgmIMTO55v9AgFr
