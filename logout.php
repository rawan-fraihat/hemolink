<?php
session_start();

session_destroy();

/* DELETE COOKIES */

setcookie("remember_user2", "", time() - 3600, "/");
setcookie("remember_role2", "", time() - 3600, "/");

header("Location: login.php");
exit();
?>