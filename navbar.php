<?php

include("language.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$linkEn = '?lang=en';
$linkAr = '?lang=ar';

?>

<header class="login-topbar">

<a class="login-brand"
href="home-page.php<?php echo $isAr ? '?lang=ar' : ''; ?>">

<img src="./imgs/software project logo.png"
class="login-brand__logo">

<span class="login-brand__text">
HemoLink
</span>

</a>

<div class="login-topbar__actions">

<a href="home-page.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-create">

<?php echo $isAr ? 'Home' : 'الرئيسية'; ?>

</a>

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

<?php if(isset($_SESSION['username'])): ?>

<a href="logout.php"
class="login-link-create">

<?php echo $lang['logout']; ?>

</a>

<?php else: ?>

<a href="login.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-create">

<?php echo $lang['login']; ?>

</a>

<a href="signup.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-create">

<?php echo $lang['signup']; ?>

</a>

<?php endif; ?>

</div>

</header>