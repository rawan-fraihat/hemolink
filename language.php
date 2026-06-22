<?php
$lang = [];

if (isset($_GET['lang']) && $_GET['lang'] === 'ar') {
    include 'lang/ar.php';
} else {
    include 'lang/en.php';
}
?>
