<?php

$lang = [];

if (isset($_GET['lang']) && $_GET['lang'] === 'ar') {
    include 'lang/ar.php';
} else {
    include 'lang/en.php';
}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$htmlLang = $isAr ? 'ar' : 'en';
$dir = $isAr ? 'rtl' : 'ltr';

$showError = isset($_GET['error']);
$showRegistered = isset($_GET['registered']);

$linkEn = 'login.php?lang=en';
$linkAr = 'login.php?lang=ar';

$linkSignup = $isAr
    ? 'signup.php?lang=ar'
    : 'signup.php';

?>

<!DOCTYPE html>

<html lang="<?php echo $htmlLang; ?>" dir="<?php echo $dir; ?>">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $lang['login_title']; ?></title>

<link rel="stylesheet" href="css/style.css">

</head>

<body class="page-login">

<div class="login-page">

<div class="login-panel login-panel--form">

<header class="login-topbar">

<a class="login-brand" href="home-page.php">

<img src="./imgs/software project logo.png"
class="login-brand__logo">

<span class="login-brand__text">
HemoLink
</span>

</a>

<div class="login-topbar__actions">

<div class="login-lang">

<a href="<?php echo $linkEn; ?>"
class="login-lang__link<?php echo !$isAr ? ' is-active' : ''; ?>">
English
</a>

<span>|</span>

<a href="<?php echo $linkAr; ?>"
class="login-lang__link<?php echo $isAr ? ' is-active' : ''; ?>">
العربية
</a>

</div>

<a href="<?php echo $linkSignup; ?>"
class="login-link-create">

<?php echo $lang['create new account']; ?>

</a>

</div>

</header>

<main class="login-main">

<h1 class="login-title">
<?php echo $lang['welcome_back']; ?>
</h1>

<p class="login-lead">
<?php echo $lang['login_subtitle']; ?>
</p>

<?php if($showRegistered): ?>

<p class="login-success">
<?php echo $lang['registration_success']; ?>
</p>

<?php endif; ?>

<?php if($showError): ?>

<p class="login-error">
<?php echo $lang['login_error']; ?>
</p>

<?php endif; ?>

<form action="process_login.php" method="POST" class="login-form">

<input type="hidden"
name="lang"
value="<?php echo $isAr ? 'ar' : 'en'; ?>">

<div class="login-field">

<label class="login-label">
<?php echo $lang['username']; ?>
</label>

<input class="login-input"
type="text"
name="username"
required>

</div>

<div class="login-field">

<label class="login-label">
<?php echo $lang['password']; ?>
</label>

<input class="login-input"
type="password"
name="password"
required>

</div>

<div class="login-utilities">

<label class="login-remember">

<input type="checkbox">

<span>
<?php echo $lang['keep_signed_in']; ?>
</span>

</label>

<a href="forgot_password.php" class="login-link-forgot">

<?php echo $lang['forgot_password']; ?>

</a>

</div>

<button type="submit" class="btn-signin">

<?php echo $lang['sign_in']; ?>

</button>

</form>

</main>

</div>

<div class="login-panel login-panel--visual">

<div class="login-visual">

<div class="login-visual__mesh"></div>

<img class="login-visual__illustration"
src="./imgs/login-blood-bank.svg">

</div>

</div>

</div>

</body>
</html>