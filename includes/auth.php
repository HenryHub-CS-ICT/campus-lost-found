<?php
//Use as so where applicable: include "auth.php";
session_start();
if (!isset($_SESSION["user_id"])) { //User cannot access page minus login
    header("Location: login.php");
    exit();
}
?>