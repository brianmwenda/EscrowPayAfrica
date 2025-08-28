<?php

define("API_URL", "https://sms.textsms.co.ke/api/services/sendsms/");
define("API_KEY", 'fb6c47094053ad569054f5a374c8ae8f');
define("SENDER_NAME", "TextSMS");

function sendSMS($phoneNumber, $message){
    $curl = curl_init();

    $bodyRequest = array(
        "apikey" => API_KEY,
        "partnerID" => "9345",
        "mobile" => $phoneNumber,
        "message" => $message,
        "shortcode" => SENDER_NAME,
        "clientsmsid" => "1110",
        "pass_type" => "plain"
    );

    $payload = json_encode($bodyRequest);

    curl_setopt_array($curl, array(
        CURLOPT_URL => API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
    ));

    $response = curl_exec($curl);

    if (curl_errno($curl)) {
        echo 'Curl error: ' . curl_error($curl);
    }

    curl_close($curl);

    echo $response;
}

$phoneNumber = "0706911425";
$message = "This is a test message sent at {{currentDate}} from the API";
sendSMS($phoneNumber, $message);
