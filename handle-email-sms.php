<?php
session_start();

// require 'vendor/autoload.php';
// require 'config.php';

// function sendResetPasswordLink($email, $email_subject, $email_body) {
//     // Create a new PHPMailer instance
//     $mail = new PHPMailer\PHPMailer\PHPMailer();

//     global $emailUsername;
//     global $emailPassword;
//     $escrowpayafricaEmail = 'info@escrowpayafrica.com';

//     // Configure the mailer settings
//     $mail->isSMTP();
//     $mail->Host = 'mail.escrowpayafrica.com';
//     $mail->Port = 465;
//     $mail->SMTPSecure = 'ssl';
//     $mail->SMTPAuth = true;
//     $mail->Username = $emailUsername;
//     $mail->Password = $emailPassword;

//     // Set the sender and recipient information
//     $mail->setFrom($escrowpayafricaEmail, $name = 'EscrowPayAfrica');
//     $mail->addAddress($email);

//     // Set email subject and body
//     $mail->Subject = $email_subject;
//     $mail->Body = "You have requested to reset your password. $email_body";
//     $mail->AddReplyTo($escrowpayafricaEmail, $name = 'EscrowPayAfrica');

//     // Attempt to send the email
//     if ($mail->send()) {
//         return true;
//     } else {
//         return false;
//     }
// }






require 'vendor/autoload.php';
// require 'config.php';

function sendemailsms($email, $email_subject, $email_body) {
    // Create a new PHPMailer instance
    $mail = new PHPMailer\PHPMailer\PHPMailer();

    global $emailUsername;
    global $emailPassword;
    $escrowpayafricaEmail = 'info@escrowpayafrica.com';

    // Configure the mailer settings
    $mail->isSMTP();
    $mail->Host = 'mail.escrowpayafrica.com';
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';
    $mail->SMTPAuth = true;
    $mail->Username = $emailUsername;
    $mail->Password = $emailPassword;

    // Set the sender and recipient information
    $mail->setFrom($escrowpayafricaEmail, 'EscrowPayAfrica');
    $mail->addAddress($email);

    // Set email subject
    $mail->Subject = $email_subject;

    // Create the email body
    $email_body = $email_body;

    // Set email body as HTML
    $mail->isHTML(true);
    $mail->Body = $email_body;

    $mail->AddReplyTo($escrowpayafricaEmail, 'EscrowPayAfrica');

    // Attempt to send the email
    if ($mail->send()) {
        return true;
    } else {
        return false;
    }
}
