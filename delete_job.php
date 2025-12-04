<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    die("Unauthorized access.");
}

if (!isset($_GET["id"])) {
    die("Job ID missing.");
}

$job_id = $_GET["id"];
$user_id = $_SESSION["user_id"];

// Ensure job belongs to user
$check = $conn->prepare("SELECT id FROM job_posts WHERE id = ? AND employer_id = ?");
$check->bind_param("ii", $job_id, $user_id);
$check->execute();
$result = $check->get_result()->fetch_assoc();

if (!$result) {
    die("You are not allowed to delete this job.");
}

$delete = $conn->prepare("DELETE FROM job_posts WHERE id = ?");
$delete->bind_param("i", $job_id);
$delete->execute();

echo "<script>
        alert('Job post deleted successfully!');
        window.location.href='my_job_posts.php';
      </script>";
?>
