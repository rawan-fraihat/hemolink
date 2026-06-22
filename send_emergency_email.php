<?php

include("db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$blood = $_POST['blood_type'];

$message = $_POST['message'];
/* compatibility */

$compatible = [];

switch($blood){

case "O-":
$compatible = ["O-"];
break;

case "O+":
$compatible = ["O+","O-"];
break;

case "A-":
$compatible = ["A-","O-"];
break;

case "A+":
$compatible = ["A+","A-","O+","O-"];
break;

case "B-":
$compatible = ["B-","O-"];
break;

case "B+":
$compatible = ["B+","B-","O+","O-"];
break;

case "AB-":
$compatible = ["AB-","A-","B-","O-"];
break;

case "AB+":
$compatible =
["A+","A-","B+","B-","AB+","AB-","O+","O-"];
break;

}

/* placeholders */

$placeholders =
implode(',',array_fill(0,count($compatible),'?'));

$sql = "

SELECT * FROM Volunteers

WHERE BloodType IN ($placeholders)

AND Eligible=1

AND IsVerified=1

";

$query = $conn->prepare($sql);

$types = str_repeat('s',count($compatible));

$query->bind_param($types,...$compatible);
$query->execute();

$result = $query->get_result();

while($v = $result->fetch_assoc()){

$mail = new PHPMailer(true);

try{

$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;

$mail->Username =
'rawan.fraihat@students.alquds.edu';

$mail->Password =
'mcbf bxws nntx kevj';

$mail->SMTPSecure = 'tls';

$mail->Port = 587;

$mail->setFrom(
'rawan.fraihat@students.alquds.edu',
'HemoLink Emergency'
);

$mail->addAddress($v['Email']);

$mail->isHTML(true);

$mail->Subject =
'Emergency Blood Donation Request';

$mail->Body = "

<h2>Emergency Blood Donation</h2>

<p>$message</p>

<p>
Blood Type Needed:
<b>$blood</b>
</p>

";

$mail->send();
mysqli_query(

$conn,

"INSERT INTO Notifications

(RecipientID, Message, Type, CreatedDate)

VALUES

(

'{$v['VolunteerID']}',

'$message',

'Emergency',

NOW()

)"

);

}catch(Exception $e){

echo 'Error';

}

}

header("Location: staff_dashboard.php");

?>