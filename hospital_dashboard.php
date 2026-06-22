<?php
session_start();
include 'db.php';
include 'language.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'HospitalStaff') {
    header('Location: login.php');
    exit();
}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';
$username = $_SESSION['username'];

$qHospital = mysqli_query(

$conn,

"SELECT h.HospitalID,
       h.HospitalName

FROM Hospitals h

INNER JOIN Users u

ON h.UserID = u.UserID

WHERE u.Username='$username'"

);

$hospital = mysqli_fetch_assoc($qHospital);

$hospitalId = $hospital['HospitalID'];
$htmlLang = $isAr ? 'ar' : 'en';
$dir = $isAr ? 'rtl' : 'ltr';

$bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$baseParams = $isAr ? ['lang' => 'ar'] : [];

$buildUrl = static function (array $params = []) use ($baseParams): string {
    $all = array_merge($baseParams, $params);
    if (count($all) === 0) {
        return 'hospital_dashboard.php';
    }
    return 'hospital_dashboard.php?' . http_build_query($all);
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? (string) $_POST['action'] : '';
    if($action === 'update_patient'){

    $patientId = $_POST['patient_id'];

    $name = $_POST['name'];

    $nationalId = $_POST['national_id'];

    $bloodType = $_POST['blood_type'];

    $neededUnits = $_POST['needed_units'];

    $status = $_POST['status'];

    $stmt = mysqli_prepare(

        $conn,

        "UPDATE patients

        SET

        Name=?,
        NationalID=?,
        BloodType=?,
        NeededUnits=?,
        Status=?

        WHERE PatientID=?"

    );

    mysqli_stmt_bind_param(

        $stmt,

        'sssisi',

        $name,
        $nationalId,
        $bloodType,
        $neededUnits,
        $status,
        $patientId

    );

    mysqli_stmt_execute($stmt);
    mysqli_query(

    $conn,

    "UPDATE patients

    SET Status='Completed'

    WHERE PatientID='$patientId'

    AND ReceivedUnits >= NeededUnits"

);

    header(
        'Location: hospital_dashboard.php'
    );

    exit();

}
if ($action === 'create_patient_case') {

    $patientName =
    isset($_POST['patient_name'])
    ? trim($_POST['patient_name'])
    : '';

    $nationalId =
    isset($_POST['national_id'])
    ? trim($_POST['national_id'])
    : '';

    $bloodType =
    isset($_POST['blood_type'])
    ? trim($_POST['blood_type'])
    : '';

    $neededUnits =
    isset($_POST['needed_units'])
    ? (int) $_POST['needed_units']
    : 0;

    if (
        !in_array($bloodType, $bloodTypes, true)
        || $neededUnits <= 0
    ) {

        header(
            'Location: ' .
            $buildUrl(['status' => 'invalid'])
        );

        exit();

    }

    $hospitalId = (int)$hospitalId;

    $status = 'Active';

    $stmt = mysqli_prepare(

        $conn,

        "INSERT INTO Patients
(
Name,
NationalID,
BloodType,
NeededUnits,
ReceivedUnits,
Status,
HospitalID
)


        VALUES (?, ?, ?, ?, 0, ?, ?)"
        

    );
    $patientId = mysqli_insert_id($conn);
    mysqli_query(

$conn,

"INSERT INTO BloodRequests

(
PatientID,
PatientName,
HospitalName,
BloodType,
UnitsNeeded,
Status
)

VALUES

(

'$patientId',
'$patientName',
'".$hospital['HospitalName']."',
'$bloodType',
'$neededUnits',
'Active'

)"

);

    if (

        $stmt &&

        mysqli_stmt_bind_param(

            $stmt,

            'sssisi',

            $patientName,
            $nationalId,
            $bloodType,
            $neededUnits,
            $status,
            $hospitalId

        ) &&

        mysqli_stmt_execute($stmt)

    ) {

        mysqli_stmt_close($stmt);

        header(
            'Location: ' .
            $buildUrl(['status' => 'request_created'])
        );

        exit();

    }

    header(
        'Location: ' .
        $buildUrl(['status' => 'error'])
    );

    exit();

}
    }


$statusKey = '';
if (isset($_GET['status'])) {
    $status = (string) $_GET['status'];
    if ($status === 'request_created') {
        $statusKey = 'status_success_request';
    } elseif ($status === 'invalid') {
        $statusKey = 'status_invalid_request';
    } elseif ($status === 'error') {
        $statusKey = 'status_error';
    }
}

$filterType = '';
if (isset($_GET['type']) && in_array($_GET['type'], $bloodTypes, true)) {
    $filterType = (string) $_GET['type'];
}

$compatibleUnits = [];
$stmtUnits = null;
if ($filterType !== '') {
    $stmtUnits = mysqli_prepare(
        $conn,
        "SELECT UnitID, BloodType, DonorID, DonationDate FROM BloodUnits WHERE Status='Available' AND BloodType = ? ORDER BY DonationDate DESC"
    );
    if ($stmtUnits && mysqli_stmt_bind_param($stmtUnits, 's', $filterType) && mysqli_stmt_execute($stmtUnits)) {
        $resultUnits = mysqli_stmt_get_result($stmtUnits);
        if ($resultUnits) {
            while ($row = mysqli_fetch_assoc($resultUnits)) {
                $compatibleUnits[] = $row;
            }
        }
    }
} else {
    $resultUnits = mysqli_query(
        $conn,
        "SELECT UnitID, BloodType, DonorID, DonationDate FROM BloodUnits WHERE Status='Available' ORDER BY DonationDate DESC"
    );
    if ($resultUnits) {
        while ($row = mysqli_fetch_assoc($resultUnits)) {
            $compatibleUnits[] = $row;
        }
    }
}
if ($stmtUnits) {
    mysqli_stmt_close($stmtUnits);
}

$stock = [];
$stockQuery = mysqli_query(
    $conn,
    "SELECT BloodType, COUNT(*) AS total FROM BloodUnits WHERE Status='Available' GROUP BY BloodType"
);
$stockMap = [];
if ($stockQuery) {
    while ($row = mysqli_fetch_assoc($stockQuery)) {
        $stockMap[$row['BloodType']] = (int) $row['total'];
    }
}
foreach ($bloodTypes as $type) {
    $stock[] = ['BloodType' => $type, 'total' => isset($stockMap[$type]) ? $stockMap[$type] : 0];
}
$editPatient = null;

if(isset($_GET['edit'])){

    $editId = $_GET['edit'];

    $editQuery = mysqli_query(

        $conn,

        "SELECT * FROM patients
        WHERE PatientID='$editId'"

    );

    $editPatient =
    mysqli_fetch_assoc($editQuery);

}
?>

<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>" dir="<?php echo htmlspecialchars($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['hospital_dashboard']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="staff-page">
<div class="dashboard-wrapper">
    <div class="dashboard-card hospital-dashboard">
        <div class="dashboard-hero" aria-hidden="true">
            <img src="./imgs/dashboard-medical-art.svg" alt="" class="dashboard-hero__img" width="720" height="280" decoding="async" dir="ltr">
        </div>
        <div class="staff-header">
            <div>
                <h1><?php echo htmlspecialchars($lang['hospital_dashboard']); ?></h1>
                <p><?php echo htmlspecialchars($lang['hospital_subtitle']); ?></p>
            </div>
            <div class="staff-lang-switch">
                <span><?php echo htmlspecialchars($lang['language_label']); ?>:</span>
                <a href="hospital_dashboard.php?lang=en">English</a>
                <a href="hospital_dashboard.php?lang=ar">&#1575;&#1604;&#1593;&#1585;&#1576;&#1610;&#1577;</a>
            </div>
        </div>

        <?php if ($statusKey !== '') : ?>
            <div class="staff-status <?php echo strpos($statusKey, 'status_success') === 0 ? 'is-success' : 'is-error'; ?>">
                <?php echo htmlspecialchars($lang[$statusKey]); ?>
            </div>
        <?php endif; ?>

        <div class="staff-grid">
            <section class="staff-panel">
                <h2><?php echo htmlspecialchars($lang['create_request']); ?></h2>
                <p><?php echo htmlspecialchars($lang['create_request_desc']); ?></p>
                <form method="POST" action="<?php echo htmlspecialchars($buildUrl()); ?>" class="staff-form">
                    

                    
<input
type="hidden"
name="action"
value="create_patient_case">

<label>Patient Name</label>

<input
type="text"
name="patient_name">

<label>National ID</label>

<input
type="text"
name="national_id">

<label>Blood Type</label>

<select name="blood_type">

<?php foreach ($bloodTypes as $group) : ?>

<option value="<?php echo $group; ?>">

<?php echo $group; ?>

</option>

<?php endforeach; ?>

</select>

<label>Needed Units</label>

<input
type="number"
name="needed_units"
min="1"
required>
<button type="submit">

Create Blood Request

</button>     
                </form>
            </section>

                    </tbody>
                </table>
            </div>
        </section>

        <form method="POST" action="logout.php" class="staff-logout-form">
            <button type="submit"><?php echo htmlspecialchars($lang['logout']); ?></button>
        </form>
    </div>
</div>
<section class="staff-panel">

<h2>Patient Cases</h2>

<div class="table-wrap">

<table>

<thead>

<tr>

<th>Patient</th>

<th>National ID</th>

<th>Blood Type</th>

<th>Needed</th>

<th>Received</th>

<th>Status</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

$cases = mysqli_query(

$conn,

"SELECT *
FROM patients
WHERE HospitalID='$hospitalId'
ORDER BY PatientID DESC"

);

while($case = mysqli_fetch_assoc($cases)):

?>

<tr>

<td>

<?php

if($case['Name'] != ''){

echo $case['Name'];

}else{

echo 'Unknown Patient';

}

?>

</td>

<td>

<?php

if($case['NationalID'] != ''){

echo $case['NationalID'];

}else{

echo '-';

}

?>

</td>

<td><?php echo $case['BloodType']; ?></td>

<td><?php echo $case['NeededUnits']; ?></td>

<td><?php echo $case['ReceivedUnits']; ?></td>

<td><?php echo $case['Status']; ?></td>

<td>

<a href="hospital_dashboard.php?edit=<?php echo $case['PatientID']; ?>">

<?php echo $isAr ? 'تعديل' : 'Edit'; ?>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</section>
<?php if($editPatient): ?>

<section class="staff-panel">

<h2>

<?php echo $isAr ? 'تعديل معلومات المريض' : 'Edit Patient'; ?>

</h2>

<form method="POST" class="staff-form">

<input
type="hidden"
name="action"
value="update_patient">

<input
type="hidden"
name="patient_id"
value="<?php echo $editPatient['PatientID']; ?>">

<label>

<?php echo $isAr ? 'اسم المريض' : 'Patient Name'; ?>

</label>

<input
type="text"
name="name"
value="<?php echo $editPatient['Name']; ?>">

<label>

<?php echo $isAr ? 'رقم الهوية' : 'National ID'; ?>

</label>

<input
type="text"
name="national_id"
value="<?php echo $editPatient['NationalID']; ?>">

<label>

<?php echo $isAr ? 'زمرة الدم' : 'Blood Type'; ?>

</label>

<select name="blood_type">

<?php foreach($bloodTypes as $type): ?>

<option
value="<?php echo $type; ?>"

<?php
if($editPatient['BloodType']==$type)
echo 'selected';
?>

>

<?php echo $type; ?>

</option>

<?php endforeach; ?>

</select>

<label>

<?php echo $isAr ? 'الوحدات المطلوبة' : 'Needed Units'; ?>

</label>

<input
type="number"
name="needed_units"
value="<?php echo $editPatient['NeededUnits']; ?>"
required>

<label>

<?php echo $isAr ? 'الحالة' : 'Status'; ?>

</label>

<select name="status">

<option value="Active"
<?php if($editPatient['Status']=='Active') echo 'selected'; ?>>
Active
</option>

<option value="Completed"
<?php if($editPatient['Status']=='Completed') echo 'selected'; ?>>
Completed
</option>

<option value="Cancelled"
<?php if($editPatient['Status']=='Cancelled') echo 'selected'; ?>>
Cancelled
</option>

<option value="Dead"
<?php if($editPatient['Status']=='Dead') echo 'selected'; ?>>
Dead
</option>

</select>

<button type="submit">

<?php echo $isAr ? 'حفظ التعديلات' : 'Save Changes'; ?>

</button>

</form>

</section>

<?php endif; ?>
</body>
</html>