<?php
include("language.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';
?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>HemoLink</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/home.css">

</head>

<body class="home-page">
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

<a href="#about"
class="login-link-create">

<?php echo $isAr ? 'حول النظام' : 'About'; ?>

</a>

<a href="#features"
class="login-link-create">

<?php echo $isAr ? 'المميزات' : 'Features'; ?>

</a>

<a href="#volunteers"
class="login-link-create">

<?php echo $isAr ? 'المتطوعون' : 'Volunteers'; ?>

</a>

<a href="login.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-create">

<?php echo $lang['login']; ?>

</a>

<a href="signup.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="login-link-create">

<?php echo $lang['signup']; ?>

</a>

<div class="login-lang">

<a href="?lang=en"
class="login-lang__link<?php echo !$isAr ? ' is-active' : ''; ?>">

English

</a>

<span>|</span>

<a href="?lang=ar"
class="login-lang__link<?php echo $isAr ? ' is-active' : ''; ?>">

العربية

</a>

</div>

</div>

</div>

</header>



<!-- HERO SECTION -->

<section class="hero">

<div class="hero-content">

<h1>

<?php echo $isAr
? 'تبرع بالدم... وأنقذ حياة'
: 'Donate Blood. Save Lives.'; ?>

</h1>

<p>

<?php echo $isAr
? 'منصة ذكية تربط المتبرعين وبنوك الدم والمستشفيات في نظام واحد.'
: 'A smart platform connecting donors, hospitals, and blood banks in one system.'; ?>

</p>

<div class="hero-buttons">

<a href="signup.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="hero-btn">

<?php echo $isAr
? 'ابدأ الآن'
: 'Get Started'; ?>

</a>

<a href="login.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="hero-btn-outline">

<?php echo $lang['login']; ?>

</a>

</div>

</div>

<div class="hero-image">

<img src="./imgs/login-blood-bank.svg">

</div>

</section>

<!-- FEATURES -->

<section class="features" id="features">

<h2>

<?php echo $isAr
? 'مميزات النظام'
: 'System Features'; ?>

</h2>

<div class="features-grid">

<div class="feature-card">

<h3>
🩸
<?php echo $isAr
? 'مطابقة فصائل الدم'
: 'Blood Matching'; ?>
</h3>

<p>

<?php echo $isAr
? 'إيجاد وحدات الدم المتوافقة بسرعة.'
: 'Find compatible blood units instantly.'; ?>

</p>

</div>

<div class="feature-card">

<h3>
🚨
<?php echo $isAr
? 'حالات الطوارئ'
: 'Emergency Alerts'; ?>
</h3>

<p>

<?php echo $isAr
? 'إرسال تنبيهات فورية للمتبرعين المتطوعين.'
: 'Send emergency alerts to volunteer donors.'; ?>

</p>

</div>

<div class="feature-card">

<h3>
❤️
<?php echo $isAr
? 'المتبرعون المتطوعون'
: 'Volunteers'; ?>
</h3>

<p>

<?php echo $isAr
? 'المتبرع يمكنه اختيار أن يكون متطوعاً دائماً للحالات الطارئة.'
: 'Donors can volunteer for emergency blood donation requests.'; ?>

</p>

</div>

<div class="feature-card">

<h3>
🏥
<?php echo $isAr
? 'طلبات المستشفيات'
: 'Hospital Requests'; ?>
</h3>

<p>

<?php echo $isAr
? 'إدارة طلبات الدم من المستشفيات بسهولة.'
: 'Manage blood requests from hospitals efficiently.'; ?>

</p>

</div>

</div>

</section>


<!-- ABOUT -->

<section class="about" id="about">

<h2>

<?php echo $isAr
? 'حول HemoLink'
: 'About HemoLink'; ?>

</h2>

<p>

<?php echo $isAr
? 'HemoLink هو نظام لإدارة التبرع بالدم يساعد في تسهيل التواصل بين المتبرعين والمستشفيات وبنوك الدم من خلال منصة موحدة وحديثة.'
: 'HemoLink is a blood donation management system that improves communication between donors, hospitals, and blood banks through one modern platform.'; ?>

</p>

</section>
<!--volunteers-->
<section class="volunteer-section" id="volunteers">

<div class="volunteer-content">

<h2>

<?php echo $isAr
? 'هل تود أن تصبح متطوع دم دائم؟'
: 'Do You Want To Become A Blood Volunteer?'; ?>

</h2>

<p>

<?php echo $isAr
? 'انضم إلى المتبرعين المتطوعين للمساعدة في حالات الطوارئ. سيتم التواصل معك عند الحاجة حسب فصيلة دمك وإمكانية التبرع لديك.'
: 'Join our volunteer donors network and help save lives during emergencies.'; ?>

</p>

<a href="volunteer_signup.php<?php echo $isAr ? '?lang=ar' : ''; ?>"
class="volunteer-btn">

<?php echo $isAr
? 'أريد أن أصبح متطوعاً'
: 'I Want To Be A Volunteer'; ?>

</a>

</div>

</section>

<!-- FOOTER -->

<footer class="footer">

<p>
© 2026 HemoLink
</p>

</footer>

</body>

</html>