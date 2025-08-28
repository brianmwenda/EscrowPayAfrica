<?php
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
    echo "Access Token: " . $responseData['access_token'];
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

    // Output the response for debugging
    echo "Response: " . $response;
//     if ($response) {
//     echo '<script>window.history.back();</script>';
    
// }
} 
}
?>
