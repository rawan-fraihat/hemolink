<?php
session_start();
include("db.php");

$username = $_SESSION['username'];

// جلب UserID
$stmt = $conn->prepare("SELECT * FROM Users WHERE Username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$userid = $row['UserID'];

// جلب DonorID
$stmt = $conn->prepare("SELECT * FROM Donors WHERE UserID=?");
$stmt->bind_param("i", $userid);
$stmt->execute();
$dResult = $stmt->get_result();
$d = $dResult->fetch_assoc();
$donorid = $d['DonorID'];

// جلب الإشعارات
$stmt = $conn->prepare("SELECT * FROM Notifications WHERE RecipientID=? ORDER BY CreatedDate DESC");
$stmt->bind_param("i", $donorid);
$stmt->execute();
$not = $stmt->get_result();

echo "<table border='1'>
<tr>
<th>Message</th>
<th>Type</th>
<th>Date</th>
</tr>";

while($n = $not->fetch_assoc()){
    echo "<tr>
    <td>".$n['Message']."</td>
    <td>".$n['Type']."</td>
    <td>".$n['CreatedDate']."</td>
    </tr>";
}

echo "</table>";
?>