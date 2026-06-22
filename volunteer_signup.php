<?php
session_start();

include("db.php");
$name = '';
$email = '';
$phone = '';
$bloodType = '';

if(isset($_SESSION['username'])){

    $username = $_SESSION['username'];

    $userQuery = mysqli_query(

        $conn,

        "SELECT * FROM Users
        WHERE Username='$username'"

    );

    $user = mysqli_fetch_assoc($userQuery);

    $userId = $user['UserID'];

    $donorQuery = mysqli_query(

        $conn,

        "SELECT * FROM Donors
        WHERE UserID='$userId'"

    );

    $donor = mysqli_fetch_assoc($donorQuery);

    if($donor){

        $name = $donor['Name'];

        $phone = $donor['PhoneNumber'];

        $bloodType = $donor['BloodType'];

    }

    $email = $user['Email'];

}
include("language.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$message = "";
if(isset($_POST['register'])){

$name = $_POST['name'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$idnumber = $_POST['idnumber'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$blood = $_POST['blood_type'];

$lastDonation = NULL;

if(!isset($_POST['unknown_date'])){

$lastDonation = $_POST['last_donation'];

}

/* age validation */

if($age < 18 || $age > 65){

$message =
$isAr
? 'العمر غير مناسب للتبرع'
: 'Age is not eligible for donation';

}else{

/* check email already exists */

$checkEmail = $conn->prepare(

"SELECT * FROM Volunteers
WHERE Email=?"

);

$checkEmail->bind_param("s",$email);

$checkEmail->execute();

$emailResult = $checkEmail->get_result();

if($emailResult->num_rows > 0){

$message =
$isAr
? 'أنت مسجل بالفعل كمتطوع.'
: 'You are already registered as a volunteer.';

}else{

/* eligibility */

$eligible = 1;

if($lastDonation != NULL){

$today = date("Y-m-d");

if($gender == "Male"){

$nextDate = date(
"Y-m-d",
strtotime($lastDonation . " +3 months")
);

}else{

$nextDate = date(
"Y-m-d",
strtotime($lastDonation . " +4 months")
);

}

if($today < $nextDate){

$eligible = 0;

}

}

/* verification code */

$code = rand(100000,999999);

/* insert volunteer */

$stmt = $conn->prepare(

"INSERT INTO Volunteers
(FullName,Gender,Age,IDNumber,
PhoneNumber,Email,BloodType,
LastDonationDate,
VerificationCode,
Eligible)

VALUES
(?,?,?,?,?,?,?,?,?,?)"

);

$stmt->bind_param(
"ssisssssii",
$name,
$gender,
$age,
$idnumber,
$phone,
$email,
$blood,
$lastDonation,
$code,
$eligible
);

if($stmt->execute()){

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
'HemoLink'
);

$mail->addAddress($email);

$mail->isHTML(true);

$mail->Subject =
$isAr
? 'رمز التحقق'
: 'Verification Code';

$mail->Body =
$isAr
? "<h2>رمز التحقق الخاص بك:</h2><h1>$code</h1>"
: "<h2>Your verification code:</h2><h1>$code</h1>";

$mail->send();

$_SESSION['volunteer_email'] = $email;

header(
"Location: verify_volunteer.php"
.($isAr ? "?lang=ar" : "")
);

exit();

}catch(Exception $e){

$message =
$isAr
? 'فشل إرسال البريد'
: 'Email could not be sent';

}

}else{

$message =
$isAr
? 'حدث خطأ'
: 'Something went wrong';

}

}

}

}
?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<title>

<?php echo $isAr
? 'التسجيل كمتطوع'
: 'Volunteer Registration'; ?>

</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">

<div class="login-page">

<div class="login-panel login-panel--form">
<?php include("navbar.php"); ?>
<main class="login-main">

<h1 class="login-title">

<?php echo $isAr
? 'التسجيل كمتطوع'
: 'Become A Volunteer'; ?>

</h1>

<p class="login-error">
<?php echo $message; ?>
</p>

<form method="POST" class="login-form">

<div class="login-field">
<label class="login-label">
<?php echo $isAr ? 'الاسم الكامل' : 'Full Name'; ?>
</label>
<input
class="login-input"
type="text"
name="name"
value="<?php echo $name; ?>"
required>
</div>

<div class="login-field">
<label class="login-label">
<?php echo $isAr ? 'الجنس' : 'Gender'; ?>
</label>

<select class="login-input" name="gender">

<option value="Male">
<?php echo $isAr ? 'ذكر' : 'Male'; ?>
</option>

<option value="Female">
<?php echo $isAr ? 'أنثى' : 'Female'; ?>
</option>

</select>

</div>

<div class="login-field">
<label class="login-label">
<?php echo $isAr ? 'العمر' : 'Age'; ?>
</label>
<input class="login-input" type="number" name="age" required>
</div>

<div class="login-field">
<label class="login-label">
<?php echo $isAr ? 'رقم الهوية' : 'ID Number'; ?>
</label>
<input class="login-input" type="text" name="idnumber" required>
</div>

<div class="login-field">
<label class="login-label">
<?php echo $isAr ? 'رقم الهاتف' : 'Phone Number'; ?>
</label>
<input
class="login-input"
type="text"
name="phone"
value="<?php echo $phone; ?>"
required>
</div>

<div class="login-field">
<label class="login-label">
Email
</label>
<input
class="login-input"
type="email"
name="email"
value="<?php echo $email; ?>"
required>
</div>

<div class="login-field">

<label class="login-label">

<?php echo $isAr ? 'فصيلة الدم' : 'Blood Type'; ?>

</label>

<select class="login-input" name="blood_type">

<option value="A+" <?php if($bloodType=='A+') echo 'selected'; ?>>A+</option>

<option value="A-" <?php if($bloodType=='A-') echo 'selected'; ?>>A-</option>

<option value="B+" <?php if($bloodType=='B+') echo 'selected'; ?>>B+</option>

<option value="B-" <?php if($bloodType=='B-') echo 'selected'; ?>>B-</option>

<option value="AB+" <?php if($bloodType=='AB+') echo 'selected'; ?>>AB+</option>

<option value="AB-" <?php if($bloodType=='AB-') echo 'selected'; ?>>AB-</option>

<option value="O+" <?php if($bloodType=='O+') echo 'selected'; ?>>O+</option>

<option value="O-" <?php if($bloodType=='O-') echo 'selected'; ?>>O-</option>

</select>

</div>

<div class="login-field">

<label class="login-label">

<?php echo $isAr
? 'آخر تاريخ تبرع'
: 'Last Donation Date'; ?>

</label>

<input
class="login-input"
type="date"
name="last_donation">

</div>

<label>

<input type="checkbox"
name="unknown_date">

<?php echo $isAr
? 'لا أعرف'
: 'I do not know'; ?>

</label>

<br><br>

<button
type="submit"
name="register"
class="btn-signin">

<?php echo $isAr
? 'تسجيل'
: 'Register'; ?>

</button>

</form>

</main>

</div>

<div class="login-panel login-panel--visual">

<div class="login-visual">

<div class="login-visual__mesh"></div>

<img
class="login-visual__illustration"
src="./imgs/login-blood-bank.svg">

</div>

</div>

</div>

</body>

</html>