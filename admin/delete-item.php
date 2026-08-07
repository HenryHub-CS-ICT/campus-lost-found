<?php
include "../includes/admin-auth.php";

if (!isset($_GET["type"]) || !isset($_GET["id"])) {
    die("Invalid request");
}

$type = $_GET["type"];
$id = (int) $_GET["id"];

if ($type === "lost") {

    // Delete lost item
    $stmt = $conn->prepare("
        DELETE FROM lost_items
        WHERE lost_id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();

} elseif ($type === "found") { // strict comparison using === compares both value & type.

    // Delete related claims first
    // owing to ref integrity in the SQL since claims.found_id references found_items.found_id,
    // & deletion would be objected...sys crash.
    $stmt0 = $conn->prepare("
        DELETE FROM claims
        WHERE found_id = ?
    ");

    $stmt0->bind_param("i", $id);
    $stmt0->execute();

    // Then delete found item
    $stmt = $conn->prepare("
        DELETE FROM found_items
        WHERE found_id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();
} else {
    die("Invalid type");
}

if (isset($_GET["ajax"])) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "success", "message" => "Item deleted successfully", "type" => $type, "id" => $id]);
    exit();
}

if ($type === "lost") {
    header("Location: manage-lost-items.php");
} else {
    header("Location: manage-found-items.php");
}

exit();

?>