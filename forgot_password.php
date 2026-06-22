<?php
session_start();

include("db.php");
include("language.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$message = "";

if(isset($_POST['send'])){

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT * FROM Users WHERE Email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();


if($result->num_rows > 0){

$code = rand(100000,999999);

$_SESSION['reset_code'] = $code;
$_SESSION['reset_email'] = $email;

$mail = new PHPMailer(true);

try{

$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;

$mail->Username = 'rawan.fraihat@students.alquds.edu';

$mail->Password = 'mcbf bxws nntx kevj';

$mail->SMTPSecure = 'tls';

$mail->Port = 587;

$mail->setFrom(
'rawan.fraihat@students.alquds.edu',
'HemoLink'
);

$mail->addAddress($email);

$mail->isHTML(true);

$mail->Subject = $isAr
? 'رمز استعادة كلمة المرور'
: 'Password Reset Verification';

$mail->Body = $isAr
? "
<h2>رمز التحقق الخاص بك</h2>
<p>استخدم هذا الرمز لإعادة تعيين كلمة المرور:</p>
<h1>$code</h1>
"
: "
<h2>Your Verification Code</h2>
<p>Use this code to reset your password:</p>
<h1>$code</h1>
";

$mail->send();

header(
"Location: verify_code.php"
.($isAr ? "?lang=ar" : "")
);

exit();

}catch(Exception $e){

$message = $isAr
? "فشل إرسال البريد الإلكتروني"
: "Email could not be sent.";

}

}else{

$message = $isAr
? "البريد الإلكتروني غير موجود"
: "Email not found";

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
? 'استرجاع كلمة المرور'
: 'Forgot Password'; ?>
</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">

<div class="login-page">

<div class="login-panel login-panel--form">
    <header class="login-topbar">

<a class="login-brand"
href="login.php<?php echo $isAr ? '?lang=ar' : ''; ?>">

<img src="./imgs/software project logo.png"
class="login-brand__logo">

<span class="login-brand__text">
HemoLink
</span>

</a>

<div class="login-topbar__actions">

<div class="login-lang">

<a href="forgot_password.php?lang=en"
class="login-lang__link<?php echo !$isAr ? ' is-active' : ''; ?>">

English

</a>

<span>|</span>

<a href="forgot_password.php?lang=ar"
class="login-lang__link<?php echo $isAr ? ' is-active' : ''; ?>">

العربية

</a>

</div>

</div>

</header>

<main class="login-main">

<h1 class="login-title">

<?php echo $isAr
? 'استرجاع كلمة المرور'
: 'Forgot Password'; ?>

</h1>

<p class="login-lead">

<?php echo $isAr
? 'أدخل بريدك الإلكتروني لإرسال رمز التحقق.'
: 'Enter your email to receive a verification code.'; ?>

</p>

<?php if($message != ""): ?>

<p class="login-error">
<?php echo $message; ?>
</p>

<?php endif; ?>

<form class="login-form" method="POST">

<div class="login-field">

<label class="login-label">

Email

</label>

<input
class="login-input"
type="email"
name="email"
required>

</div>

<button
type="submit"
name="send"
class="btn-signin">

<?php echo $isAr
? 'إرسال رمز التحقق'
: 'Send Verification Code'; ?>

</button>

</form>

<p class="login-help">

<a href="login.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-help">

<?php echo $isAr
? 'العودة لتسجيل الدخول'
: 'Back to login'; ?>

</a>

</p>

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