<?php
session_start();

include("language.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$message = "";

if(isset($_POST['verify'])){

$code = $_POST['code'];

if($code == $_SESSION['reset_code']){

header(
"Location: reset_password.php"
.($isAr ? "?lang=ar" : "")
);

exit();

}else{

$message = $isAr
? "رمز التحقق غير صحيح"
: "Invalid verification code";

}

}
?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<title>
<?php echo $isAr ? 'التحقق' : 'Verification'; ?>
</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">

<div class="login-page">

<div class="login-panel login-panel--form">

<main class="login-main">

<h1 class="login-title">

<?php echo $isAr
? 'التحقق من البريد'
: 'Email Verification'; ?>

</h1>

<p class="login-lead">

<?php echo $isAr
? 'أدخل رمز التحقق الذي تم إرساله إلى بريدك الإلكتروني.'
: 'Enter the verification code sent to your email.'; ?>

</p>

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