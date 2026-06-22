<?php
session_start();

include("db.php");
include("language.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$message = "";

if(isset($_POST['reset'])){

$password = $_POST['password'];

$confirm = $_POST['confirm'];

if($password != $confirm){

$message = $isAr
? "كلمات المرور غير متطابقة"
: "Passwords do not match";

}else{

$email = $_SESSION['reset_email'];

$stmt = $conn->prepare(
"UPDATE Users SET Password=? WHERE Email=?"
);

$stmt->bind_param("ss",$password,$email);

$stmt->execute();

session_destroy();

header(
"Location: login.php"
.($isAr ? "?lang=ar" : "")
);

exit();

}

}
?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<title>
<?php echo $isAr ? 'تغيير كلمة المرور' : 'Reset Password'; ?>
</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">

<div class="login-page">

<div class="login-panel login-panel--form">

<main class="login-main">

<h1 class="login-title">

<?php echo $isAr
? 'تغيير كلمة المرور'
: 'Reset Password'; ?>

</h1>

<p class="login-error">
<?php echo $message; ?>
</p>

<form method="POST" class="login-form">

<div class="login-field">

<label class="login-label">

<?php echo $isAr
? 'كلمة المرور الجديدة'
: 'New Password'; ?>

</label>

<input
class="login-input"
type="password"
name="password"
required>

</div>

<div class="login-field">

<label class="login-label">

<?php echo $isAr
? 'تأكيد كلمة المرور'
: 'Confirm Password'; ?>

</label>

<input
class="login-input"
type="password"
name="confirm"
required>

</div>

<button
type="submit"
name="reset"
class="btn-signin">

<?php echo $isAr
? 'تغيير كلمة المرور'
: 'Reset Password'; ?>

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