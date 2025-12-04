<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) die("Not logged in");

$applicant_id = $_GET["id"];
$employer_id  = $_SESSION["user_id"];

$message = "You have been hired by Employer ID: $employer_id! Congratulations!";

// Insert notification
$stmt = $conn->prepare("
    INSERT INTO notifications (user_id, message, is_read, created_at)
    VALUES (?, ?, 0, NOW())
");
$stmt->bind_param("is", $applicant_id, $message);
$stmt->execute();

echo "success";
?>
