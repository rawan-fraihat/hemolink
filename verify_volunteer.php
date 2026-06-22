<?php

session_start();

include("db.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$message = "";

if(isset($_POST['verify'])){

$code = $_POST['code'];

$email = $_SESSION['volunteer_email'];

$stmt = $conn->prepare(

"SELECT * FROM Volunteers

WHERE Email=? AND VerificationCode=?"

);

$stmt->bind_param("si",$email,$code);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

/* activate volunteer */

$update = $conn->prepare(

"UPDATE Volunteers
SET IsVerified=1
WHERE Email=?"

);

$update->bind_param("s",$email);

$update->execute();

/* get volunteer data */

$get = $conn->prepare(

"SELECT * FROM Volunteers
WHERE Email=?"

);

$get->bind_param("s",$email);

$get->execute();

$data = $get->get_result()->fetch_assoc();

$name = $data['FullName'];

$blood = $data['BloodType'];

$phone = $data['PhoneNumber'];

/* check donor exists */

$check = $conn->prepare(

"SELECT * FROM Donors
WHERE PhoneNumber=?"

);

$check->bind_param("s",$phone);

$check->execute();

$exists = $check->get_result();


/* insert donor automatically */

if($exists->num_rows == 0){

$donorId = rand(100000,999999);

$eligible = 1;

$insert = $conn->prepare(

"INSERT INTO donors

(DonorID,
Name,
PhoneNumber,
BloodType,
EligibilityStatus)

VALUES
(?,?,?,?,?)"

);

$insert->bind_param(

"ssssi",

$donorId,
$name,
$phone,
$blood,
$eligible

);

$insert->execute();

}

header(
"Location: volunteer_success.php"
.($isAr ? "?lang=ar" : "")
);

exit();

}else{

$message =
$isAr
? "الكود غير صحيح"
: "Invalid code";

}

}
?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<title>Verification</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">
<div class="login-page">

<div class="login-panel login-panel--form">
<?php include("navbar.php"); ?>
<main class="login-main">

<h1 class="login-title">

<?php echo $isAr
? 'التحقق'
: 'Verification'; ?>

</h1>

<p class="login-error">

<?php echo $message; ?>

</p>

<form method="POST" class="login-form">

<div class="login-field">

<label class="login-label">

<?php echo $isAr
? 'رمز التحقق'
: 'Verification Code'; ?>

</label>

<input
class="login-input"
type="text"
name="code"
required>

</div>

<button
type="submit"
name="verify"
class="btn-signin">

<?php echo $isAr
? 'تحقق'
: 'Verify'; ?>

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