<?php
include 'db.php';

$name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
$username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
$email = isset($_POST['email'])? trim((string)$_POST['email']): '';
$password = isset($_POST['password']) ? (string) $_POST['password'] : '';
$confirm = isset($_POST['confirm_password']) ? (string) $_POST['confirm_password'] : '';
$bloodType = isset($_POST['blood_type']) ? (string) $_POST['blood_type'] : '';
$phone = isset($_POST['phone'])
? trim((string)$_POST['phone'])
: '';
$donorId = isset($_POST['donor_id'])
? trim((string)$_POST['donor_id'])
: '';

$gender = isset($_POST['gender'])
? trim((string)$_POST['gender'])
: '';
$role = isset($_POST['role']) ? (string) $_POST['role'] : 'Donor';

$organizationName =
isset($_POST['organization_name'])
? trim((string)$_POST['organization_name'])
: '';
$orgPhone =
isset($_POST['org_phone'])
? trim((string)$_POST['org_phone'])
: '';

$address =
isset($_POST['address'])
? trim((string)$_POST['address'])
: '';
$langPost = (isset($_POST['lang']) && $_POST['lang'] === 'ar') ? 'ar' : 'en';

$allowedBlood = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

function redirect_signup_error(mysqli $conn, string $langPost, string $code): void
{
    $params = ['error' => $code];
    if ($langPost === 'ar') {
        $params['lang'] = 'ar';
    }
    mysqli_close($conn);
    header('Location: signup.php?' . http_build_query($params));
    exit();
}

if ($name === '' || $username === '' || $password === '' || $confirm === '') {

    redirect_signup_error(
        $conn,
        $langPost,
        'invalid'
    );

}
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){

    redirect_signup_error(
        $conn,
        $langPost,
        'invalid'
    );

}
if(strlen($username) < 4){

    redirect_signup_error(
        $conn,
        $langPost,
        'invalid'
    );

}

if(strlen($password) < 3){

    redirect_signup_error(
        $conn,
        $langPost,
        'invalid'
    );

}

if ($password !== $confirm) {
    redirect_signup_error($conn, $langPost, 'mismatch');
}
$check = mysqli_prepare(
    $conn,
    'SELECT UserID
     FROM Users
     WHERE Username=?'
);

mysqli_stmt_bind_param(
    $check,
    's',
    $username
);

mysqli_stmt_execute($check);

$dup = mysqli_stmt_get_result($check);

if(mysqli_num_rows($dup) > 0){

    redirect_signup_error(
        $conn,
        $langPost,
        'taken'
    );

}

mysqli_stmt_close($check);
$checkEmail = mysqli_prepare(
    $conn,
    'SELECT UserID
     FROM Users
     WHERE Email=?'
);

mysqli_stmt_bind_param(
    $checkEmail,
    's',
    $email
);

mysqli_stmt_execute($checkEmail);

$emailDup = mysqli_stmt_get_result($checkEmail);

if(mysqli_num_rows($emailDup) > 0){

    redirect_signup_error(
        $conn,
        $langPost,
        'taken'
    );

}

mysqli_stmt_close($checkEmail);
if($role == 'Donor'){

    if(!preg_match('/^[0-9]{9,10}$/', $donorId)){

        redirect_signup_error(
            $conn,
            $langPost,
            'invalid'
        );

    }

    $checkDonor = mysqli_prepare(
        $conn,
        "SELECT DonorID
         FROM Donors
         WHERE DonorID=?"
    );

    mysqli_stmt_bind_param(
        $checkDonor,
        's',
        $donorId
    );

    mysqli_stmt_execute($checkDonor);

    $res = mysqli_stmt_get_result($checkDonor);

    if(mysqli_num_rows($res) > 0){

        redirect_signup_error(
            $conn,
            $langPost,
            'taken'
        );

    }

    mysqli_stmt_close($checkDonor);

    if (!in_array($bloodType, $allowedBlood, true)) {

        redirect_signup_error(
            $conn,
            $langPost,
            'invalid'
        );

    }

    if(!preg_match('/^[0-9]{10}$/', $phone)){

        redirect_signup_error(
            $conn,
            $langPost,
            'invalid'
        );

    }

    if($gender == ''){

        redirect_signup_error(
            $conn,
            $langPost,
            'invalid'
        );

    }

}
if($role == 'Donor'){

    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare(
        $conn,
        'INSERT INTO Users
        (Username, Email, Password, Role)
        VALUES (?, ?, ?, ?)'
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ssss',
        $username,
        $email,
        $password,
        $role
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $userId = mysqli_insert_id($conn);

    $stmt2 = mysqli_prepare(
        $conn,
        'INSERT INTO Donors
        (
        DonorID,
        UserID,
        Name,
        PhoneNumber,
        Gender,
        BloodType
        )
        VALUES (?, ?, ?, ?, ?, ?)'
    );

    mysqli_stmt_bind_param(
        $stmt2,
        'sissss',
        $donorId,
        $userId,
        $name,
        $phone,
        $gender,
        $bloodType
    );

    mysqli_stmt_execute($stmt2);

    mysqli_stmt_close($stmt2);

    mysqli_commit($conn);

}
else{

    $request = mysqli_prepare(

    $conn,

    "INSERT INTO AccountRequests
(
Name,
Username,
Password,
Email,
RequestedRole,
OrganizationName,
PhoneNumber,
Address
)

    VALUES

    (?, ?, ?, ?, ?, ?, ?, ?)"

    );

    mysqli_stmt_bind_param(

$request,

'ssssssss',

$name,
$username,
$password,
$email,
$role,
$organizationName,
$orgPhone,
$address

);

    mysqli_stmt_execute($request);

    mysqli_stmt_close($request);

}

mysqli_close($conn);

$params = ['registered' => '1'];
if ($langPost === 'ar') {
    $params['lang'] = 'ar';
}
header('Location: login.php?' . http_build_query($params));
exit();
