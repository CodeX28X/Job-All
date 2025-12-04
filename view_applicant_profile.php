<?php
include "db.php";

$applicant_id = $_GET["id"];

$stmt = $conn->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->bind_param("i", $applicant_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

?>

<div class="container-fluid">
    <div class="text-center mb-3">
        <img src="uploads/<?= $user['profile_photo'] ?>" 
             class="rounded-circle shadow" 
             width="120" height="120">
    </div>

    <h4 class="fw-bold text-center"><?= $user["fname"] . " " . $user["lname"] ?></h4>
    <p class="text-center text-muted"><?= $user["job_title"] ?></p>

    <hr>

    <p><strong>Email:</strong> <?= $user["email"] ?></p>
    <p><strong>Address:</strong> <?= $user["home_address"] ?></p>
    <p><strong>Experience:</strong> <?= $user["has_experience"] ?></p>
    <p><strong>Classification:</strong> <?= $user["classification"] ?></p>
    <p><strong>Sub Classification:</strong> <?= $user["subclassification"] ?></p>

    <h6 class="fw-bold mt-4">Work History</h6>
    <p><strong><?= $user["company_name"] ?></strong></p>
    <p><?= $user["start_month"] ?> <?= $user["start_year"] ?> → 
       <?= $user["still_in_role"] ? "Present" : $user["end_month"] . " " . $user["end_year"] ?></p>
</div>
