<?php
include "config/db.php";
session_start();

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM claims c
    JOIN found_items f ON c.found_id = f.found_id
    WHERE f.user_id = ?
    AND c.status = 'pending'
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result()->fetch_assoc();

echo $result["total"];
?>