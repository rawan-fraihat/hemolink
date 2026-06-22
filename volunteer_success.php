<?php

include("language.php");

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

?>

<!DOCTYPE html>

<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

<?php echo $isAr
? 'تم التسجيل بنجاح'
: 'Volunteer Registration Successful'; ?>

</title>

<link rel="stylesheet" href="css/style.css">

<style>

body{

margin:0;
padding:0;
font-family:Arial;
background:#f5f9ff;

}

.success-page{

min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:30px;

}

.success-card{

background:white;
width:700px;
max-width:100%;
border-radius:25px;
padding:50px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
text-align:center;

}

.success-card img{

width:250px;
max-width:100%;
margin-bottom:20px;

}

.success-card h1{

color:#c1121f;
font-size:38px;
margin-bottom:15px;

}

.success-card p{

font-size:18px;
line-height:1.9;
color:#444;
margin-bottom:20px;

}

.quote{

background:#fff5f5;
padding:20px;
border-radius:15px;
color:#c1121f;
font-weight:bold;
margin:25px 0;

}

.btn-home{

display:inline-block;
padding:14px 30px;
background:#c1121f;
color:white;
text-decoration:none;
border-radius:12px;
font-size:18px;
transition:0.3s;

}

.btn-home:hover{

background:#8f0e18;

}

</style>

</head>

<body>

<div class="success-page">

<div class="success-card">

<img src="./imgs/login-blood-bank.svg">

<h1>

<?php echo $isAr
? 'شكراً لانضمامك ❤️'
: 'Thank You For Joining ❤️'; ?>

</h1>

<p>

<?php echo $isAr

? 'لقد أصبحت الآن متطوع دم دائم ضمن نظام HemoLink. سيتم التواصل معك عبر البريد الإلكتروني عند وجود حالات طارئة تحتاج إلى فصيلة دمك.'

: 'You are now an official blood volunteer in the HemoLink system. We will contact you by email whenever there is an emergency requiring your blood type.';

?>

</p>

<div class="quote">

<?php echo $isAr

? 'كل تبرع بالدم قد ينقذ حياة إنسان. شكراً لأنك اخترت أن تكون سبباً في منح الأمل للآخرين.'

: 'Every blood donation can save a life. Thank you for choosing to become a source of hope for others.';

?>

</div>

<p>

<?php echo $isAr

? 'وجودك معنا يصنع فرقاً حقيقياً في المجتمع ❤️'

: 'Having you with us truly makes a difference ❤️';

?>

</p>

<a
class="btn-home"
href="home-page.php<?php echo $isAr ? '?lang=ar' : ''; ?>">

<?php echo $isAr
? 'العودة للرئيسية'
: 'Back To Home'; ?>

</a>

</div>

</div>

</body>

</html>