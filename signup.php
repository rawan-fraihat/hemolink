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

$err = isset($_GET['error']) ? (string) $_GET['error'] : '';
$errorMsg = '';
if ($err === 'taken') {
    $errorMsg = $lang['signup_error_taken'];
} elseif ($err === 'mismatch') {
    $errorMsg = $lang['signup_error_mismatch'];
} elseif ($err === 'invalid') {
    $errorMsg = $lang['signup_error_invalid'];
} elseif ($err === 'db') {
    $errorMsg = $lang['signup_error_db'];
}

$preserve = [];
if ($err !== '') {
    $preserve['error'] = $err;
}
$linkEn = 'signup.php?' . http_build_query(array_merge($preserve, ['lang' => 'en']));
$linkAr = 'signup.php?' . http_build_query(array_merge($preserve, ['lang' => 'ar']));
$linkSelf = $isAr
    ? 'signup.php?' . http_build_query(array_merge($preserve, ['lang' => 'ar']))
    : (count($preserve) ? 'signup.php?' . http_build_query($preserve) : 'signup.php');
$linkLogin = $isAr ? 'login.php?lang=ar' : 'login.php';

$bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>" dir="<?php echo htmlspecialchars($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['signup_title']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-login page-signup">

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
                    <a href="<?php echo htmlspecialchars($linkEn); ?>" class="login-lang__link<?php echo $isAr ? '' : ' is-active'; ?>">English</a>
                    <span class="login-lang__sep" aria-hidden="true">|</span>
                    <a href="<?php echo htmlspecialchars($linkAr); ?>" class="login-lang__link<?php echo $isAr ? ' is-active' : ''; ?>">العربية</a>
                </div>
                <a href="<?php echo htmlspecialchars($linkLogin); ?>" class="login-link-create"><?php echo htmlspecialchars($lang['sign_in']); ?></a>
            </div>
        </header>

        <main class="login-main login-main--signup">
            <h1 class="login-title"><?php echo htmlspecialchars($lang['signup_heading']); ?></h1>
            <p class="login-lead"><?php echo htmlspecialchars($lang['signup_subtitle']); ?></p>

            <?php if ($errorMsg !== '') : ?>
                <p class="login-error" role="alert"><?php echo htmlspecialchars($errorMsg); ?></p>
            <?php endif; ?>

            <form action="process_signup.php" method="post" class="login-form">
                <input type="hidden" name="lang" value="<?php echo $isAr ? 'ar' : 'en'; ?>">

                <div class="login-field">
                    <label class="login-label" for="name"><?php echo htmlspecialchars($lang['full_name']); ?></label>
                    <input class="login-input" type="text" id="name" name="name" autocomplete="name" required maxlength="120" autofocus>
                </div>
                <div class="login-field">

<label class="login-label">
Email
</label>

<input
class="login-input"
type="email"
name="email"
id="email"
required>

</div>
                <div id="donorFields">
                    <div class="login-field">

<label class="login-label">
National ID
</label>

<input
class="login-input"
type="text"
name="donor_id"
maxlength="10">

</div>

<div class="login-field">

<label class="login-label">

Phone Number

</label>

<input
class="login-input"
type="text"
name="phone"
id="phone"
maxlength="10">

</div>

<div class="login-field">

<label class="login-label">

Gender

</label>

<select
class="login-input login-select"
name="gender"
id="gender">
<option value="" selected disabled>
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

</select>

</div>

</div>
                <div class="login-field">
                    <label class="login-label" for="username"><?php echo htmlspecialchars($lang['username']); ?></label>
                    <input class="login-input" type="text" id="username" name="username" autocomplete="username" required maxlength="64">
                </div>

                <div class="login-field" id="bloodTypeField">
                    <label class="login-label" for="blood_type"><?php echo htmlspecialchars($lang['blood_type']); ?></label>
                    <select class="login-input login-select" id="blood_type" name="blood_type">
                        <option value="" selected disabled><?php echo htmlspecialchars($lang['select_blood_type']); ?></option>
                        <?php foreach ($bloodTypes as $bt) : ?>
                            <option value="<?php echo htmlspecialchars($bt); ?>"><?php echo htmlspecialchars($bt); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="login-field">

<label class="login-label" for="role">

Account Type

</label>

<select
class="login-input login-select"
id="role"
name="role"
required>

<option value="Donor">

Donor

</option>

<option value="HospitalStaff">

Hospital Staff

</option>

<option value="BloodBankStaff">

Blood Bank Staff

</option>

</select>

</div>
<div id="organizationField" style="display:none;">

<div class="login-field">

<label class="login-label">
Organization Name
</label>

<input
class="login-input"
type="text"
id="organization_name"
name="organization_name">

</div>

<div class="login-field">

<label class="login-label">
Phone Number
</label>

<input
class="login-input"
type="text"
id="org_phone"
name="org_phone">

</div>

<div class="login-field">

<label class="login-label">
Address
</label>

<input
class="login-input"
type="text"
id="address"
name="address">

</div>

</div>

                <div class="login-field">
                    <label class="login-label" for="password"><?php echo htmlspecialchars($lang['password']); ?></label>
                    <input class="login-input" type="password" id="password" name="password" autocomplete="new-password" required minlength="3" maxlength="128">
                </div>

                <div class="login-field">
                    <label class="login-label" for="confirm_password"><?php echo htmlspecialchars($lang['confirm_password']); ?></label>
                    <input class="login-input" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required minlength="3" maxlength="128">
                </div>

                <button type="submit" class="btn-signin"><?php echo htmlspecialchars($lang['create_account']); ?></button>
            </form>

            <p class="login-help">
                <a href="<?php echo htmlspecialchars($linkLogin); ?>" class="login-link-help"><?php echo htmlspecialchars($lang['sign_in']); ?></a>
            </p>
        </main>
    </div>

    <div class="login-panel login-panel--visual" aria-hidden="true">
        <div class="login-visual">
            <div class="login-visual__mesh"></div>
            <img class="login-visual__illustration" src="./imgs/login-blood-bank.svg" alt="" width="520" height="640" decoding="async">
        </div>
    </div>
</div>
<script>

function toggleFields(){

    let role =
    document.getElementById("role").value;

    let bloodField =
    document.getElementById("bloodTypeField");

    let donorFields =
    document.getElementById("donorFields");

    let organizationField =
    document.getElementById("organizationField");

    if(role === "Donor"){

        bloodField.style.display = "block";

        donorFields.style.display = "block";

        organizationField.style.display = "none";

    }else{

        bloodField.style.display = "none";

        donorFields.style.display = "none";

        organizationField.style.display = "block";

    }

}

document
.getElementById("role")
.addEventListener(
"change",
toggleFields
);

toggleFields();

</script>
</body>
</html>
