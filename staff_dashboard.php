<?php
session_start();
date_default_timezone_set('Asia/Jerusalem');
include 'db.php';
include 'language.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'BloodBankStaff') {
    header('Location: login.php');
    exit();
}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';
$htmlLang = $isAr ? 'ar' : 'en';
$dir = $isAr ? 'rtl' : 'ltr';

$bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$baseParams = $isAr ? ['lang' => 'ar'] : [];

$buildUrl = static function (array $params = []) use ($baseParams): string {
    $all = array_merge($baseParams, $params);
    if (count($all) === 0) {
        return 'staff_dashboard.php';
    }
    return 'staff_dashboard.php?' . http_build_query($all);
};



/* update eligibility automatically */

$updateDonors = mysqli_query($conn, "SELECT * FROM Donors");

while($d = mysqli_fetch_assoc($updateDonors)){

    $lastDonation = $d['LastDonationDate'];

    $gender = trim(strtolower($d['Gender']));

    $donorId = $d['DonorID'];

    if($lastDonation != NULL){

        $lastTime = strtotime($lastDonation);

        if($gender == 'male'){

            $nextDate = strtotime('+3 months', $lastTime);

        }else{

            $nextDate = strtotime('+4 months', $lastTime);

        }

        if(time() >= $nextDate){
            mysqli_query(
                $conn,
                "UPDATE Donors
                SET EligibilityStatus='1'
                WHERE DonorID='$donorId'"
            );

        }else{
            mysqli_query(
                $conn,
                "UPDATE Donors
                SET EligibilityStatus='0'
                WHERE DonorID='$donorId'"
            );

        }

    }

}

$isAr = isset($_GET['lang']) && $_GET['lang'] === 'ar';

$htmlLang = $isAr ? 'ar' : 'en';

$dir = $isAr ? 'rtl' : 'ltr';

$bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

$baseParams = $isAr ? ['lang' => 'ar'] : [];

$buildUrl = static function (array $params = []) use ($baseParams): string {

    $all = array_merge($baseParams, $params);

    if (count($all) === 0) {
        return 'staff_dashboard.php';
    }

    return 'staff_dashboard.php?' . http_build_query($all);

};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = isset($_POST['action'])
    ? (string) $_POST['action']
    : '';

    /* =========================
    REGISTER NEW DONOR
    ========================= */

    if ($action === 'register_donor') {

        $donorId = trim($_POST['donor_id']);

        $name = $_POST['name'];

        $gender = $_POST['gender'];

        $bloodType = $_POST['blood_type'];

        $phone = $_POST['phone'];
        $takingMedication = isset($_POST['taking_medication']) ? 1 : 0;

$recentSurgery = isset($_POST['recent_surgery']) ? 1 : 0;

$hepatitis = isset($_POST['hepatitis']) ? 1 : 0;

$heartDisease = isset($_POST['heart_disease']) ? 1 : 0;

$bloodDisease = isset($_POST['blood_disease']) ? 1 : 0;

$diabetes = isset($_POST['diabetes']) ? 1 : 0;

$recentTattoo = isset($_POST['recent_tattoo']) ? 1 : 0;

$pregnant = isset($_POST['pregnant']) ? 1 : 0;

$breastfeeding = isset($_POST['breastfeeding']) ? 1 : 0;

        $patientName = $_POST['patient_name'];

        $today = date('Y-m-d H:i:s');

        /* eligibility logic */
        $eligible = 1;

$reasons = [];

if($takingMedication){

    $eligible = 0;
    $reasons[] = "Taking Medication";

}

if($recentSurgery){

    $eligible = 0;
    $reasons[] = "Recent Surgery";

}

if($hepatitis){

    $eligible = 0;
    $reasons[] = "Hepatitis";

}

if($heartDisease){

    $eligible = 0;
    $reasons[] = "Heart Disease";

}

if($bloodDisease){

    $eligible = 0;
    $reasons[] = "Blood Disease";

}
if($diabetes){

    $eligible = 0;

    $reasons[] = "Diabetes";

}

if($recentTattoo){

    $eligible = 0;
    $reasons[] = "Recent Tattoo";

}

if($pregnant){

    $eligible = 0;
    $reasons[] = "Pregnant";

}

if($breastfeeding){

    $eligible = 0;
    $reasons[] = "Breastfeeding";

}

if(empty($reasons)){

    $reason = "Eligible To Donate";

}else{

    $reason = implode(", ", $reasons);

}


        /* donor already exists */

        $check = mysqli_prepare(

            $conn,

            'SELECT * FROM Donors
            WHERE DonorID=?'

        );

        mysqli_stmt_bind_param(
            $check,
            's',
            $donorId
        );

        mysqli_stmt_execute($check);

        $exists = mysqli_stmt_get_result($check);

        if(mysqli_num_rows($exists) > 0){

            header(
                'Location: ' .
                $buildUrl(['status' => 'error'])
            );

            exit();

        }
$patientId = NULL;

if($patientName != ''){

    $patientQuery = mysqli_prepare(

        $conn,

        "SELECT PatientID
        FROM patients
        WHERE Name=?"

    );

    mysqli_stmt_bind_param(
        $patientQuery,
        's',
        $patientName
    );

    mysqli_stmt_execute($patientQuery);

    $patientResult =
    mysqli_stmt_get_result($patientQuery);

    if($patient =
    mysqli_fetch_assoc($patientResult)){

        $patientId = $patient['PatientID'];

    }
$patientBlood = '';

if($patientId != NULL){

    $patientData = mysqli_query(

        $conn,

        "SELECT BloodType
        FROM patients
        WHERE PatientID='$patientId'"

    );

    $patientRow =
    mysqli_fetch_assoc($patientData);

    $patientBlood =
    $patientRow['BloodType'];

}

$compatible = false;

$compatibility = [

    'O-' => ['O-'],

    'O+' => ['O-', 'O+'],

    'A-' => ['O-', 'A-'],

    'A+' => ['O-', 'O+', 'A-', 'A+'],

    'B-' => ['O-', 'B-'],

    'B+' => ['O-', 'O+', 'B-', 'B+'],

    'AB-' => ['O-', 'A-', 'B-', 'AB-'],

    'AB+' => ['O-', 'O+', 'A-', 'A+',
              'B-', 'B+', 'AB-', 'AB+']

];

if($patientId == NULL){

    $compatible = true;

}else{

    if(in_array(
        $bloodType,
        $compatibility[$patientBlood]
    )){

        $compatible = true;

    }

}

if(!$compatible){

    header(
        'Location: ' .
        $buildUrl(['status' => 'not_compatible'])
    );

    exit();

}

}
if($eligible == 0){

    header(
        'Location: ' .
        $buildUrl([
            'status' => 'not_eligible'
        ])
    );

    exit();

}
        /* insert donor */

       $stmt = mysqli_prepare(

    $conn,

    'INSERT INTO Donors
    (
    DonorID,
    Name,
    Gender,
    BloodType,
    LastDonationDate,
    PhoneNumber,
    EligibilityStatus,
    EligibilityReason
    )

    VALUES (?, ?, ?, ?, ?, ?, ?, ?)'

);

        mysqli_stmt_bind_param(

        $stmt,

        'ssssssis',

        $donorId,
        $name,
        $gender,
        $bloodType,
        $today,
        $phone,
        $eligible,
        $reason

);

        if(mysqli_stmt_execute($stmt)){

            /* add blood unit automatically */

            $unit = mysqli_prepare(

                $conn,
'INSERT INTO BloodUnits
(DonorID,BloodType,DonationDate,PatientID)

VALUES (?, ?, NOW(), ?)'

            );

            mysqli_stmt_bind_param(

                $unit,

                'ssi',

                $donorId,
                $bloodType,
                $patientId

            );

            mysqli_stmt_execute($unit);

            header(
                'Location: ' .
                $buildUrl(['status' => 'unit_added'])
            );

            exit();

        }else{

            header(
                'Location: ' .
                $buildUrl(['status' => 'error'])
            );

            exit();

        }

    }

    /* =========================
    ADD UNIT
    ========================= */

    if ($action === 'add_unit') {
        $patientName = $_POST['patient_name'];
        $donorId =
        isset($_POST['donor_id'])
        ? (string) $_POST['donor_id']
        : '';

$patientId = NULL;

if($patientName != ''){

    $patientQuery = mysqli_prepare(

        $conn,

        "SELECT PatientID, BloodType,
        NeededUnits,
        ReceivedUnits,
        Status

        FROM patients

        WHERE Name=?"

    );

    mysqli_stmt_bind_param(
        $patientQuery,
        's',
        $patientName
    );

    mysqli_stmt_execute($patientQuery);

    $patientResult =
    mysqli_stmt_get_result($patientQuery);

    if($patient =
    mysqli_fetch_assoc($patientResult)){

        $patientId =
        $patient['PatientID'];

        $patientBlood =
        $patient['BloodType'];

        $needed =
        $patient['NeededUnits'];

        $received =
        $patient['ReceivedUnits'];

        $patientStatus =
        $patient['Status'];

    }

}
if($patientId != NULL){

    if($patientStatus != 'Active'){

        header(
            'Location: ' .
            $buildUrl(['status' => 'case_closed'])
        );

        exit();

    }

    if($received >= $needed){

        header(
            'Location: ' .
            $buildUrl(['status' => 'enough_units'])
        );

        exit();

    }

}
$bloodType =
        isset($_POST['blood_type'])
        ? (string) $_POST['blood_type']
        : '';
        $takingMedication = isset($_POST['taking_medication']) ? 1 : 0;

$recentSurgery = isset($_POST['recent_surgery']) ? 1 : 0;

$hepatitis = isset($_POST['hepatitis']) ? 1 : 0;

$heartDisease = isset($_POST['heart_disease']) ? 1 : 0;

$bloodDisease = isset($_POST['blood_disease']) ? 1 : 0;

$diabetes = isset($_POST['diabetes']) ? 1 : 0;

$recentTattoo = isset($_POST['recent_tattoo']) ? 1 : 0;

$pregnant = isset($_POST['pregnant']) ? 1 : 0;

$breastfeeding = isset($_POST['breastfeeding']) ? 1 : 0;
$reasons = [];

if($takingMedication) $reasons[] = "Taking Medication";

if($recentSurgery) $reasons[] = "Recent Surgery";

if($hepatitis) $reasons[] = "Hepatitis";

if($heartDisease) $reasons[] = "Heart Disease";

if($bloodDisease) $reasons[] = "Blood Disease";

if($diabetes) $reasons[] = "Diabetes";

if($recentTattoo) $reasons[] = "Recent Tattoo";

if($pregnant) $reasons[] = "Pregnant";

if($breastfeeding) $reasons[] = "Breastfeeding";

if(!empty($reasons)){

    header(
        'Location: ' .
        $buildUrl([
            'status' => 'not_eligible'
        ])
    );

    exit();

}
        
        if (
           $donorId == '' ||
            !in_array($bloodType,$bloodTypes,true)
        ) {

            header(
                'Location: ' .
                $buildUrl(['status' => 'invalid_type'])
            );

            exit();}

$compatibility = [

    'O-' => ['O-'],

    'O+' => ['O-', 'O+'],

    'A-' => ['O-', 'A-'],

    'A+' => ['O-', 'O+', 'A-', 'A+'],

    'B-' => ['O-', 'B-'],

    'B+' => ['O-', 'O+', 'B-', 'B+'],

    'AB-' => ['O-', 'A-', 'B-', 'AB-'],

    'AB+' => ['O-', 'O+', 'A-', 'A+',
              'B-', 'B+', 'AB-', 'AB+']

];

if($patientId != NULL){

    if(
        !in_array(
            $bloodType,
            $compatibility[$patientBlood]
        )
    ){

        header(
            'Location: ' .
            $buildUrl(['status' => 'not_compatible'])
        );

        exit();

    }

}

        /* donor exists ? */

        $check = mysqli_prepare(

            $conn,

            'SELECT * FROM Donors
            WHERE DonorID=?'

        );

        mysqli_stmt_bind_param(
            $check,
            's',
            $donorId
        );

        mysqli_stmt_execute($check);

        $exists = mysqli_stmt_get_result($check);

        if(mysqli_num_rows($exists) == 0){

            header(
                'Location: ' .
                $buildUrl(['status' => 'new_donor'])
            );

            exit();

        }
        $donorData = mysqli_fetch_assoc($exists);
        
if($donorData['EligibilityStatus'] == 0){

    header(
        'Location: ' .
        $buildUrl(['status' => 'not_eligible'])
    );

    exit();

}
if($donorData['BloodType'] != $bloodType){

    header(
        'Location: ' .
        $buildUrl(['status' => 'blood_mismatch'])
    );

    exit();

}

        /* insert blood unit */

        $stmt = mysqli_prepare(

            $conn,
'INSERT INTO BloodUnits
(DonorID,
BloodType,
DonationDate,
PatientID)

VALUES (?, ?, NOW(), ?)'

        );

        if (

            $stmt &&
            mysqli_stmt_bind_param(
                $stmt,
                'ssi',
                $donorId,
                $bloodType,
                $patientId
            ) &&
            mysqli_stmt_execute($stmt)

        ) {

            mysqli_stmt_close($stmt);
if($patientId != NULL){

    mysqli_query(

        $conn,

        "UPDATE patients

        SET ReceivedUnits = ReceivedUnits + 1

        WHERE PatientID='$patientId'"

    );

    mysqli_query(

        $conn,

        "UPDATE patients

        SET Status='Completed'

        WHERE PatientID='$patientId'

        AND ReceivedUnits >= NeededUnits"

    );

}

$today = date('Y-m-d H:i:s');

mysqli_query(

    $conn,

    "UPDATE donors

    SET

    LastDonationDate='$today',

    EligibilityStatus='0'

    WHERE DonorID='$donorId'"

);

            header(
                'Location: ' .
                $buildUrl(['status' => 'unit_added'])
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

    if ($status === 'unit_added') {

        $statusKey = 'status_success_unit';

    } elseif ($status === 'emergency_sent') {

        $statusKey = 'status_success_emergency';

    } elseif ($status === 'invalid_type') {

        $statusKey = 'status_invalid_type';

    } elseif ($status === 'error') {

        $statusKey = 'status_error';

    } elseif ($status === 'new_donor') {

        $statusKey = 'status_new_donor';

    }
    elseif ($status === 'blood_mismatch') {

    $statusKey = 'status_blood_mismatch';

}
        elseif ($status === 'not_compatible') {

            $statusKey = 'status_not_compatible';

        }
        elseif ($status === 'not_eligible') {

    $statusKey = 'status_not_eligible';

}


}

$selectedType = '';

if (
    isset($_GET['type']) &&
    in_array($_GET['type'], $bloodTypes, true)
) {

    $selectedType = (string) $_GET['type'];

}

$units = [];
$unitsResult = mysqli_query(

    $conn,

    "SELECT BloodType, COUNT(*) AS TotalUnits
    FROM BloodUnits
    GROUP BY BloodType
    ORDER BY BloodType ASC"

);


if ($unitsResult) {

    while ($row = mysqli_fetch_assoc($unitsResult)) {

        $units[] = $row;

    }

}

$donors = [];


$searchId = '';

$searchedDonor = null;


if(isset($_GET['donor_search'])){

    $searchId = $_GET['donor_search'];

    $stmt = mysqli_prepare(

        $conn,

        "SELECT DonorID,
        Name,
        PhoneNumber,
        BloodType,
        LastDonationDate,
        EligibilityStatus,
        EligibilityReason

        FROM Donors

        WHERE DonorID=?"

    );

    mysqli_stmt_bind_param(
        $stmt,
        's',
        $searchId
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if($result && mysqli_num_rows($result) > 0){

        $searchedDonor = mysqli_fetch_assoc($result);


    }




   
if (
    isset($stmt) &&
    $stmt &&
    mysqli_stmt_bind_param($stmt, 's', $selectedType) &&
    mysqli_stmt_execute($stmt)
) {

        $result = mysqli_stmt_get_result($stmt);

        if ($result) {

            while ($row = mysqli_fetch_assoc($result)) {

                $donors[] = $row;

            }

        }

    }

    if (isset($stmt) && $stmt) {

        mysqli_stmt_close($stmt);

    }

}
$requests = [];

$requestQuery = mysqli_query(

$conn,

"SELECT p.*,
        h.HospitalName

FROM patients p

LEFT JOIN hospitals h

ON p.HospitalID = h.HospitalID

WHERE p.Status='Active'

ORDER BY p.PatientID DESC"

);

while($row = mysqli_fetch_assoc($requestQuery)){

    $requests[] = $row;

}


?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>" dir="<?php echo htmlspecialchars($dir); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lang['staff_dashboard']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body class="staff-page">
<div class="dashboard-wrapper">
    <div class="dashboard-card staff-dashboard">
        <div class="dashboard-hero" aria-hidden="true">
            <img src="./imgs/dashboard-medical-art.svg" alt="" class="dashboard-hero__img" width="720" height="280" decoding="async" dir="ltr">
        </div>
        <div class="staff-header">
            <div>
                <h1><?php echo htmlspecialchars($lang['staff_dashboard']); ?></h1>
                <p><?php echo htmlspecialchars($lang['staff_subtitle']); ?></p>
            </div>
            <div class="staff-lang-switch">
                <span><?php echo htmlspecialchars($lang['language_label']); ?>:</span>
                <a href="staff_dashboard.php?lang=en">English</a>
                <a href="staff_dashboard.php?lang=ar">&#1575;&#1604;&#1593;&#1585;&#1576;&#1610;&#1577;</a>
            </div>
        </div>

        <?php if ($statusKey !== '') : ?>
            <div class="staff-status <?php echo strpos($statusKey, 'status_success') === 0 ? 'is-success' : 'is-error'; ?>">
                <?php echo htmlspecialchars($lang[$statusKey]); ?>
            </div>
        <?php endif; ?>

        <div class="staff-grid">
            <section class="staff-panel">
                <h2><?php echo htmlspecialchars($lang['add_unit']); ?></h2>
                <p><?php echo htmlspecialchars($lang['add_unit_desc']); ?></p>
                <form method="POST" action="<?php echo htmlspecialchars($buildUrl()); ?>" class="staff-form">
                    <input type="hidden" name="action" value="add_unit">
                    <label for="donor_id"><?php echo htmlspecialchars($lang['donor_id']); ?></label>
                    <input id="donor_id" type="text" name="donor_id" required>

                    <label for="blood_type"><?php echo htmlspecialchars($lang['blood_type']); ?></label>
                    <select id="blood_type" name="blood_type" required>
                        <?php foreach ($bloodTypes as $group) : ?>
                            <option value="<?php echo htmlspecialchars($group); ?>"><?php echo htmlspecialchars($group); ?></option>
                        <?php endforeach; ?>
                    </select>
<label>

<?php echo $isAr ? 'التبرع لمريض' : 'Donate For Patient'; ?>

</label>

<input
type="text"
name="patient_name"
list="patients_list"
placeholder="<?php echo $isAr ? 'اكتب اسم المريض' : 'Type patient name'; ?>">

<datalist id="patients_list">

<?php

$patients = mysqli_query(
$conn,
"SELECT * FROM patients"
);

while($p = mysqli_fetch_assoc($patients)){

?>

<option value="<?php echo $p['Name']; ?>">

<?php } ?>

</datalist>
<h3>
<?php echo htmlspecialchars($lang['health_screening']); ?>
</h3>

<label>
<input type="checkbox" name="taking_medication">
<?php echo htmlspecialchars($lang['taking_medication']); ?>
</label><br>
<label>
<input type="checkbox" name="recent_surgery">
<?php echo htmlspecialchars($lang['recent_surgery']); ?>
</label><br>

<label>
<input type="checkbox" name="hepatitis">
<?php echo htmlspecialchars($lang['hepatitis']); ?>
</label><br>

<label>
<input type="checkbox" name="heart_disease">
<?php echo htmlspecialchars($lang['heart_disease']); ?>
</label><br>

<label>
<input type="checkbox" name="blood_disease">
<?php echo htmlspecialchars($lang['blood_disease']); ?>
</label><br>

<label>
<input type="checkbox" name="diabetes">
<?php echo htmlspecialchars($lang['diabetes']); ?>
</label><br>

<label>
<input type="checkbox" name="recent_tattoo">
<?php echo htmlspecialchars($lang['recent_tattoo']); ?>
</label><br>

<label>
<input type="checkbox" name="pregnant">
<?php echo htmlspecialchars($lang['pregnant']); ?>
</label><br>

<label>
<input type="checkbox" name="breastfeeding">
<?php echo htmlspecialchars($lang['breastfeeding']); ?>
</label><br><br>

                    <button type="submit"><?php echo htmlspecialchars($lang['add_unit']); ?></button>
                </form>
            </section>
            <section class="staff-panel">

<h2>

<?php echo $isAr
? 'تسجيل متبرع جديد'
: 'Register New Donor'; ?>

</h2>

<form
method="POST"
class="staff-form">

<input
type="hidden"
name="action"
value="register_donor">

<label>

<?php echo $lang['name']; ?>

</label>

<input
type="text"
name="name"
required>

<label>
    <label>

<?php echo $isAr
? 'رقم الهوية'
: 'Donor ID'; ?>

</label>

<input
type="text"
name="donor_id"
required>

<?php echo $isAr ? 'الجنس' : 'Gender'; ?>

</label>

<select name="gender">

<option value="Male">

<?php echo $isAr ? 'ذكر' : 'Male'; ?>

</option>

<option value="Female">

<?php echo $isAr ? 'أنثى' : 'Female'; ?>

</option>

</select>

<label>

<?php echo $lang['blood_type']; ?>

</label>

            <select name="blood_type">

            <?php foreach ($bloodTypes as $group) : ?>

            <option value="<?php echo $group; ?>">

            <?php echo $group; ?>

            </option>

            <?php endforeach; ?>

            </select>
<label>

<?php echo $isAr ? 'التبرع لمريض' : 'Donate For Patient'; ?>

</label>

<input
type="text"
name="patient_name"
list="patients_list"
placeholder="<?php echo $isAr ? 'اكتب اسم المريض' : 'Type patient name'; ?>">

<datalist id="patients_list">

<?php

$patients = mysqli_query(
$conn,
"SELECT * FROM patients"
);

while($p = mysqli_fetch_assoc($patients)){

?>

<option value="<?php echo $p['Name']; ?>">

<?php } ?>

</datalist>

<label>

<?php echo $lang['phone']; ?>

</label>

<input
type="text"
name="phone"
required>
<h3>
<?php echo htmlspecialchars($lang['health_screening']); ?>
</h3>

<label>
<input type="checkbox" name="taking_medication">
<?php echo htmlspecialchars($lang['taking_medication']); ?>
</label><br>
<label>
<input type="checkbox" name="recent_surgery">
<?php echo htmlspecialchars($lang['recent_surgery']); ?>
</label><br>

<label>
<input type="checkbox" name="hepatitis">
<?php echo htmlspecialchars($lang['hepatitis']); ?>
</label><br>

<label>
<input type="checkbox" name="heart_disease">
<?php echo htmlspecialchars($lang['heart_disease']); ?>
</label><br>

<label>
<input type="checkbox" name="blood_disease">
<?php echo htmlspecialchars($lang['blood_disease']); ?>
</label><br>

<label>
<input type="checkbox" name="diabetes">
<?php echo htmlspecialchars($lang['diabetes']); ?>
</label><br>

<label>
<input type="checkbox" name="recent_tattoo">
<?php echo htmlspecialchars($lang['recent_tattoo']); ?>
</label><br>

<label>
<input type="checkbox" name="pregnant">
<?php echo htmlspecialchars($lang['pregnant']); ?>
</label><br>

<label>
<input type="checkbox" name="breastfeeding">
<?php echo htmlspecialchars($lang['breastfeeding']); ?>
</label><br><br>

<button type="submit">

<?php echo $isAr
? 'تسجيل المتبرع'
: 'Register Donor'; ?>

</button>

</form>

</section> 

            <section class="staff-panel">

                <h2>

                <?php echo htmlspecialchars($lang['emergency']); ?>

                </h2>

                <p>

                <?php echo htmlspecialchars($lang['emergency_desc']); ?>

                </p>

                <form
                method="POST"
                action="send_emergency_email.php"
                class="staff-form">

                <label for="blood_type_emergency">

                <?php echo htmlspecialchars($lang['blood_type']); ?>

                </label>

                <select
                id="blood_type_emergency"
                name="blood_type"
                required>

                <?php foreach ($bloodTypes as $group) : ?>

                <option value="<?php echo htmlspecialchars($group); ?>">

                <?php echo htmlspecialchars($group); ?>

                </option>

                <?php endforeach; ?>

                </select>

                <label for="message">

                <?php echo htmlspecialchars($lang['message']); ?>

                </label>

                <input
                id="message"
                type="text"
                name="message"
                required
                maxlength="255">

                <button type="submit">

                <?php echo htmlspecialchars($lang['send_notification']); ?>

                </button>

                </form>

                </section>
        </div>

        <section class="staff-panel">
            <h2><?php echo htmlspecialchars($lang['available_units_table']); ?></h2>
            <div class="table-wrap">
                <table>
                
<thead>
    <tr>
        <th><?php echo htmlspecialchars($lang['blood_type']); ?></th>
        <th>Available Units</th>
    </tr>
</thead>

<tbody>

<?php if (count($units) === 0) : ?>

<tr>
    <td colspan="2">
        <?php echo htmlspecialchars($lang['none_found']); ?>
    </td>
</tr>

<?php else : ?>

<?php foreach ($units as $unit) : ?>

<tr>

<td>
<?php echo htmlspecialchars((string) $unit['BloodType']); ?>
</td>

<td>
<?php echo htmlspecialchars((string) $unit['TotalUnits']); ?>
</td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

                </table>
            </div>
        </section>
<section class="staff-panel">

<h2>Active Blood Requests</h2>

<div class="table-wrap">

<table>

<thead>

<tr>

<th>Hospital</th>
<th>Patient</th>
<th>Blood Type</th>
<th>Needed</th>
<th>Completion</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php foreach($requests as $r): ?>

<tr>

<td><?php echo $r['HospitalName']; ?></td>

<td>

<?php

if($r['Name'] != ''){

echo $r['Name'];

}else{

echo 'Unknown Patient';

}

?>

</td>

<td><?php echo $r['BloodType']; ?></td>
<td><?php echo $r['NeededUnits']; ?></td>
<td><?php echo $r['ReceivedUnits']; ?>/<?php echo $r['NeededUnits']; ?></td>
<td><?php echo $r['Status']; ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</section>

<section class="staff-panel">

<h2>
<?php echo htmlspecialchars($lang['search_donor']); ?>
</h2>

<p>
Search by Donor ID
</p>

<form
method="GET"
action="staff_dashboard.php"
class="staff-filter-form">

<?php if ($isAr) : ?>

<input type="hidden" name="lang" value="ar">

<?php endif; ?>

<label>
<?php echo $isAr ? 'رقم الهوية' : 'Donor ID'; ?>
</label>

<input
type="text"
name="donor_search"
value="<?php echo htmlspecialchars($searchId); ?>"
required>

<button type="submit">
<?php echo $isAr ? 'بحث' : 'Search'; ?></button>

</form>

<?php if($searchedDonor) : ?>

<div class="table-wrap">

<table>

<thead>

<tr>

<th>ID</th>

<th><?php echo htmlspecialchars($lang['name']); ?></th>

<th><?php echo htmlspecialchars($lang['phone']); ?></th>

<th><?php echo htmlspecialchars($lang['blood_type']); ?></th>

<th>Last Donation</th>

<th>Eligible</th>
<th>Reason</th>

</tr>

</thead>

<tbody>

<tr>

<td>
<?php echo htmlspecialchars($searchedDonor['DonorID']); ?>
</td>

<td>
<?php echo htmlspecialchars($searchedDonor['Name']); ?>
</td>

<td>
<?php echo htmlspecialchars($searchedDonor['PhoneNumber']); ?>
</td>

<td>
<?php echo htmlspecialchars($searchedDonor['BloodType']); ?>
</td>

<td>
<?php echo htmlspecialchars($searchedDonor['LastDonationDate']); ?>
</td>

<td>

<?php

if($searchedDonor['EligibilityStatus'] == 1){

    echo $isAr ? 'مؤهل' : 'Eligible';

}else{

    echo $isAr ? 'غير مؤهل' : 'Not Eligible';

}

?>

</td>
<td>
<?php echo htmlspecialchars($searchedDonor['EligibilityReason']); ?>
</td>

</tr>

</tbody>

</table>

</div>



</div>

<?php endif; ?>

</section>


        <form method="POST" action="logout.php" class="staff-logout-form">
            <button type="submit"><?php echo htmlspecialchars($lang['logout']); ?></button>
        </form>
    </div>
</div>
</body>
</html>
