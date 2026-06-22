<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';

    $mail->SMTPAuth = true;

    $mail->Username = 'rawan.fraihat@students.alquds.edu';

$mail->Password = 'mcbf bxws nntx kevj';

$mail->setFrom(
'rawan.fraihat@students.alquds.edu',
'HemoLink'
);

$mail->addAddress('rawan.fraihat@students.alquds.edu');

    $mail->SMTPSecure = 'tls';

    $mail->Port = 587;



    $mail->isHTML(true);

    $mail->Subject = 'Emergency Blood Donation';

    $mail->Body = '
    Emergency!

    Blood donation needed urgently.
    Please contact the blood bank immediately.
    ';

    $mail->send();

    echo "Email Sent Successfully!";

} catch (Exception $e) {

    echo "Error: {$mail->ErrorInfo}";
}
?>