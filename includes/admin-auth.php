<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION["user_id"])) { // if logged in 
    header("Location: ../login.php"); // Notice the rel link
    exit();
}

$stmt = $conn->prepare("
    SELECT role
    FROM users
    WHERE user_id = ?
");

$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// store latest role in session (safety sync)
$_SESSION["role"] = $user["role"];


// ONLY super_admin OR admin allowed here
if (!in_array($user["role"], ["admin", "super_admin"])) {
    die("Access denied.");
}

?>