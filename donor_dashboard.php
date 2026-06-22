<?php
session_start();
include("db.php");
include("language.php");

if (!isset($_SESSION['username'])) {
header("Location: login.php");
exit();
}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$username = $_SESSION['username'];

$stmt = $conn->prepare("SELECT * FROM Users WHERE Username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$userid = $row['UserID'];

$stmt = $conn->prepare("SELECT * FROM Donors WHERE UserID=?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$donorResult = $stmt->get_result();
$d = $donorResult->fetch_assoc();

$donorid = $d['DonorID'];

/* donation history */

$history = mysqli_query(

$conn,

"SELECT * FROM BloodUnits
WHERE DonorID='$donorid'
ORDER BY DonationDate DESC"

);

/* volunteer */

$volunteer = mysqli_query(

$conn,

"SELECT * FROM Volunteers
WHERE PhoneNumber='".$d['PhoneNumber']."'
AND IsVerified=1"

);

$isVolunteer = mysqli_num_rows($volunteer) > 0;
?>

<!DOCTYPE html>
<html lang="<?php echo $isAr ? 'ar' : 'en'; ?>"
dir="<?php echo $isAr ? 'rtl' : 'ltr'; ?>">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo $lang['donor_dashboard']; ?>
</title>

<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet" href="css/home.css">

</head>

<body class="staff-page">

<div class="dashboard-wrapper">
<div class="dashboard-card staff-dashboard">

<div class="dashboard-hero" aria-hidden="true">

<img
src="./imgs/dashboard-medical-art.svg"
class="dashboard-hero__img"
width="720"
height="280">

</div>

<div class="staff-header">

<div>

<h1>
<?php echo $lang['donor_dashboard']; ?>
</h1>

<p>

<?php

echo $isAr
? 'شكراً لك على مساهمتك في إنقاذ الأرواح.'
: 'Thank you for helping save lives.';

?>

</p>

</div>

<div class="staff-lang-switch">

<a href="donor_dashboard.php?lang=en">
English
</a>

<a href="donor_dashboard.php?lang=ar">
العربية
</a>

</div>

</div>

<div class="staff-grid">

<section class="staff-panel">

<h2>

<?php echo $isAr ? 'معلومات المتبرع' : 'Donor Information'; ?>

</h2>

<p>
<strong>
<?php echo $isAr ? 'الاسم:' : 'Name:'; ?>
</strong>

<?php echo $d['Name']; ?>
</p>

<p>
<strong>
<?php echo $isAr ? 'زمرة الدم:' : 'Blood Type:'; ?>
</strong>

<?php echo $d['BloodType']; ?>
</p>

<p>
<strong>
<?php echo $isAr ? 'آخر تبرع:' : 'Last Donation:'; ?>
</strong>

<?php

if($d['LastDonationDate'] != NULL){
echo $d['LastDonationDate'];
}else{
echo '-';
}

?>
</p>

<p>
<strong>
<?php echo $isAr ? 'الأهلية:' : 'Eligibility:'; ?>
</strong>

<?php

if($d['EligibilityStatus']==1){

    echo $isAr
    ? 'مؤهل للتبرع'
    : 'Eligible To Donate';

}else{

    echo $isAr
    ? 'غير مؤهل حالياً'
    : 'Not Eligible Currently';

}

?>
</p>

<?php if($isVolunteer): ?>

<div class="staff-status is-success">

<?php

echo $isAr
? 'متطوع طوارئ معتمد ❤️'
: 'Verified Emergency Volunteer ❤️';

?>

</div>

<?php endif; ?>

</section>

</div>

<section class="staff-panel">

<h2>
<?php echo $isAr ? 'سجل التبرعات' : 'Donation History'; ?>
</h2>

<div class="table-wrap">

<table>

<thead>
<tr>
<th>
<?php echo $isAr ? 'زمرة الدم' : 'Blood Type'; ?>
</th>
<th>
<?php echo $isAr ? 'التاريخ' : 'Date'; ?>
</th>
<th>
<?php echo $isAr ? 'لمن تم التبرع' : 'Donated For'; ?>
</th>
</tr>
</thead>

<tbody>

<?php while($h = mysqli_fetch_assoc($history)): ?>

<tr>

<td>
<?php echo $h['BloodType']; ?>
</td>

<td>
<?php echo $h['DonationDate']; ?>
</td>

<td>

<?php

if($h['PatientID'] != NULL){

$p = mysqli_query(
$conn,
"SELECT Name FROM patients
WHERE PatientID='".$h['PatientID']."'"
);

$patient = mysqli_fetch_assoc($p);

echo $patient['Name'];

}else{

 echo $isAr
 ? 'تبرع عام'
 : 'General Donation';

}

?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</section>
<?php if(!$isVolunteer): ?>

<section class="staff-panel">

<h2>

<?php

echo $isAr
? 'هل ترغب بأن تصبح متطوع طوارئ؟'
: 'Become An Emergency Volunteer';

?>

</h2>

<p>

<?php

echo $isAr
? 'انضم إلى شبكة المتبرعين المتطوعين للمساعدة في حالات الطوارئ وإنقاذ المزيد من الأرواح.'
: 'Join our volunteer network and help save more lives during emergencies.';

?>

</p>

<a

href="volunteer_signup.php<?php echo $isAr ? '?lang=ar' : ''; ?>"

class="hero-btn"

>

<?php

echo $isAr
? 'أصبح متطوعاً'
: 'Become A Volunteer';

?>

</a>

</section>

<?php endif; ?>
<form method="POST" action="logout.php" class="staff-logout-form">
<button type="submit">
<?php echo $lang['logout']; ?>
</button>
</form>

</div>
</div>

</body>
</html>
