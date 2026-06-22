<?php

session_start();

include("db.php");

$username = $_POST['username'];
$password = $_POST['password'];

$lang = isset($_POST['lang']) && $_POST['lang'] === 'ar'
    ? 'ar'
    : 'en';

$sql = "SELECT * FROM Users
WHERE Username='$username'
AND Password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $row['Username'];
    $_SESSION['role'] = $row['Role'];

    if($row['Role']=="Admin"){

        header("Location: admin_dashboard.php?lang=$lang");
        exit();
    }

    elseif($row['Role']=="BloodBankStaff"){

        header("Location: staff_dashboard.php?lang=$lang");
        exit();
    }

    elseif($row['Role']=="Donor"){

        header("Location: donor_dashboard.php?lang=$lang");
        exit();
    }

    elseif($row['Role']=="HospitalStaff"){

        header("Location: hospital_dashboard.php?lang=$lang");
        exit();
    }

}else{

    header("Location: login.php?error=1&lang=$lang");
    exit();
}

?>