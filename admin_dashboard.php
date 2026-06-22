<?php
session_start();
include 'db.php';
include 'language.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {

    header('Location: login.php');
    exit();

}

if(isset($_GET['approve'])){

    $id = (int)$_GET['approve'];

    $q = mysqli_query(

    $conn,

    "SELECT *

    FROM AccountRequests

    WHERE RequestID='$id'"

    );

    $r = mysqli_fetch_assoc($q);

    if($r){

        mysqli_query(

        $conn,

        "INSERT INTO Users

        (Username, Password, Role)

        VALUES

        (

        '".$r['Username']."',

        '".$r['Password']."',

        '".$r['RequestedRole']."'

        )"

        );
        $userId = mysqli_insert_id($conn);
        if($r['RequestedRole'] == 'HospitalStaff'){

   mysqli_query(

$conn,

"INSERT INTO Hospitals
(
HospitalName,
PhoneNumber,
Address,
Email,
UserID
)

VALUES
(
'".$r['OrganizationName']."',
'".$r['PhoneNumber']."',
'".$r['Address']."',
'".$r['Email']."',
'$userId'
)"

);

}

        mysqli_query(

        $conn,

        "UPDATE AccountRequests

        SET Status='Approved'

        WHERE RequestID='$id'"

        );

    }

    header("Location: admin_dashboard.php");
    exit();

}

if(isset($_GET['reject'])){

    $id = (int)$_GET['reject'];

    mysqli_query(

    $conn,

    "UPDATE AccountRequests

    SET Status='Rejected'

    WHERE RequestID='$id'"

    );

    header("Location: admin_dashboard.php");
    exit();

}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';
$htmlLang = $isAr ? 'ar' : 'en';
$dir = $isAr ? 'rtl' : 'ltr';

$users = [];
$usersResult = mysqli_query($conn, 'SELECT UserID, Username, Role FROM Users ORDER BY UserID DESC');
if ($usersResult) {
    while ($row = mysqli_fetch_assoc($usersResult)) {
        $users[] = $row;
    }
}

$totalUsers = count($users);
$donorsCount = 0;
$unitsCount = 0;
$requestsCount = 0;
$volunteerQuery = mysqli_query(

$conn,

"SELECT COUNT(*) AS total
FROM volunteers
WHERE IsVerified=1"

);

$volunteerData =
mysqli_fetch_assoc($volunteerQuery);

$volunteersCount =
$volunteerData['total'];

$countDonors = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM Donors');
if ($countDonors && ($row = mysqli_fetch_assoc($countDonors))) {
    $donorsCount = (int) $row['total'];
}

$countUnits = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM BloodUnits');
if ($countUnits && ($row = mysqli_fetch_assoc($countUnits))) {
    $unitsCount = (int) $row['total'];
}
$countRequests = mysqli_query(

$conn,

"SELECT COUNT(*) AS total

FROM patients

WHERE ReceivedUnits < NeededUnits

AND Status='Active'"

);

if ($countRequests && ($row = mysqli_fetch_assoc($countRequests))) {

    $requestsCount = (int) $row['total'];

}
$requests = [];

$requestsResult = mysqli_query(

$conn,

"SELECT *

FROM AccountRequests

WHERE Status='Pending'

ORDER BY RequestDate DESC"

);

if($requestsResult){

    while($row = mysqli_fetch_assoc($requestsResult)){

        $requests[] = $row;

    }

}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>" dir="<?php echo htmlspecialchars($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['admin_dashboard']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body class="staff-page">
<div class="dashboard-wrapper">
    <div class="dashboard-card admin-dashboard">
        <div class="dashboard-hero" aria-hidden="true">
            <img src="./imgs/dashboard-medical-art.svg" alt="" class="dashboard-hero__img" width="720" height="280" decoding="async" dir="ltr">
        </div>

        <div class="staff-header">
            <div>
                <h1><?php echo htmlspecialchars($lang['admin_dashboard']); ?></h1>
                <p><?php echo htmlspecialchars($lang['admin_subtitle']); ?></p>
            </div>
            <div class="staff-lang-switch">
                <span><?php echo htmlspecialchars($lang['language_label']); ?>:</span>
                <a href="admin_dashboard.php?lang=en">English</a>
                <a href="admin_dashboard.php?lang=ar">&#1575;&#1604;&#1593;&#1585;&#1576;&#1610;&#1577;</a>
            </div>
        </div>

        <section class="staff-panel">
            <h2><?php echo htmlspecialchars($lang['system_statistics']); ?></h2>
            <div class="admin-stats-grid">
                <div class="admin-stat-item">
                    <span class="admin-stat-label"><?php echo htmlspecialchars($lang['admin_total_users']); ?></span>
                    <strong class="admin-stat-value"><?php echo htmlspecialchars((string) $totalUsers); ?></strong>
                </div>
                <div class="admin-stat-item">
                    <span class="admin-stat-label"><?php echo htmlspecialchars($lang['total_donors']); ?></span>
                    <strong class="admin-stat-value"><?php echo htmlspecialchars((string) $donorsCount); ?></strong>
                </div>
                <div class="admin-stat-item">
                    <span class="admin-stat-label"><?php echo htmlspecialchars($lang['total_units']); ?></span>
                    <strong class="admin-stat-value"><?php echo htmlspecialchars((string) $unitsCount); ?></strong>
                </div>
                <div class="admin-stat-item">
                    <span class="admin-stat-label"><?php echo htmlspecialchars($lang['total_requests']); ?></span>
                    <strong class="admin-stat-value"><?php echo htmlspecialchars((string) $requestsCount); ?></strong>
                </div>
                <div class="admin-stat-item">

<span class="admin-stat-label"><?php echo $isAr? 'المتطوعون': 'Volunteers'; ?></span>
<strong class="admin-stat-value"><?php echo htmlspecialchars((string) $volunteersCount); ?></strong>
</div>
            </div>
        </section>

        <section class="staff-panel">
            <h2><?php echo htmlspecialchars($lang['all_users']); ?></h2>
            <p><?php echo htmlspecialchars($lang['users_overview_desc']); ?></p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><?php echo htmlspecialchars($lang['id']); ?></th>
                            <th><?php echo htmlspecialchars($lang['username']); ?></th>
                            <th><?php echo htmlspecialchars($lang['role']); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($users) === 0) : ?>
                        <tr>
                            <td colspan="3"><?php echo htmlspecialchars($lang['none_found']); ?></td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($users as $user) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars((string) $user['UserID']); ?></td>
                                <td><?php echo htmlspecialchars((string) $user['Username']); ?></td>
                                <td><?php echo htmlspecialchars((string) $user['Role']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <section class="staff-panel">

<h2>

<?php

echo $isAr
? 'طلبات الحسابات الجديدة'
: 'Pending Account Requests';

?>

</h2>

<div class="table-wrap">

<table>

<thead>

<tr>

<th>Name</th>

<th>Username</th>

<th>Role</th>

<th>Organization</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php foreach($requests as $req): ?>

<tr>

<td><?php echo $req['Name']; ?></td>

<td><?php echo $req['Username']; ?></td>

<td><?php echo $req['RequestedRole']; ?></td>

<td><?php echo $req['OrganizationName']; ?></td>

<td>

<a href="admin_dashboard.php?approve=<?php echo $req['RequestID']; ?>">

Approve

</a>

|

<a href="admin_dashboard.php?reject=<?php echo $req['RequestID']; ?>">

Reject

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</section>
        <form method="POST" action="logout.php" class="staff-logout-form">
            <button type="submit"><?php echo htmlspecialchars($lang['logout']); ?></button>
        </form>
    </div>
</div>
</body>
</html>