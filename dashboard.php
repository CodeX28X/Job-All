<?php
session_start();
include "db.php";

$userId = $_SESSION["user_id"] ?? 0;

// Fetch user info
$stmt = $conn->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Notifications count
$notif = $conn->query("SELECT COUNT(*) AS total FROM notifications WHERE user_id=$userId AND is_read=0")
              ->fetch_assoc()['total'];

// Profile photo
$photo = (!empty($user['profile_photo'])) ? "uploads/" . $user['profile_photo'] : "assets/default.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;500;600&family=Bowlby+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/site.css">
    <link rel="stylesheet" href="assets/profile.css">


    <style>
        body {
            font-family: "Archivo", sans-serif;
            background:#f5f5f5;
        }
        .card-icon {
            font-size: 38px;
            color:#6b46c1;
        }
        .profile-img {
            width: 120px;
            height:120px;
            object-fit:cover;
            border-radius: 50%;
            border:3px solid #6b46c1;
        }
        .card {
            border-radius: 15px;
        }
        .section-title {
            font-weight:700;
            margin-top:35px;
            margin-bottom:15px;
            color:#4a2e9e;
        }
    </style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container py-4">

    <!-- PROFILE HEADER -->
    <div class="row align-items-center bg-white p-4 rounded shadow-sm">
        <div class="col-md-2 text-center">
            <img src="<?= $photo ?>" class="profile-img" alt="Profile">
        </div>

        <div class="col-md-8">
            <h3 class="fw-bold mb-0"><?= $user["fname"]." ".$user["lname"] ?></h3>
            <div class="text-muted"><?= $user["email"] ?></div>
        </div>

        <div class="col-md-2 text-end">
            <a href="profilenew.php" class="btn btn-primary">Edit Profile</a>
        </div>
    </div>

    <!-- EMPLOYER ACTIONS -->
    <h4 class="section-title">Employer Tools</h4>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-megaphone"></i></div>
                <h5 class="mt-2 fw-bold">Post a Job</h5>
                <a href="postajob.php" class="btn btn-outline-primary mt-2">Create Job</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-file-earmark-medical"></i></div>
                <h5 class="mt-2 fw-bold">My Job Posts</h5>
                <a href="my_job_posts.php" class="btn btn-outline-primary mt-2">View Jobs</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-person-check"></i></div>
                <h5 class="mt-2 fw-bold">Worker Applications</h5>
                <a href="worker_applications.php" class="btn btn-outline-primary mt-2">View Applicants</a>
            </div>
        </div>

    </div>

    <!-- WORKER ACTIONS -->
    <h4 class="section-title">Worker Tools</h4>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-search"></i></div>
                <h5 class="mt-2 fw-bold">Find Work</h5>
                <a href="joblisting.php" class="btn btn-outline-success mt-2">Browse Jobs</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-envelope-paper"></i></div>
                <h5 class="mt-2 fw-bold">My Applications</h5>
                <a href="my_applications.php" class="btn btn-outline-success mt-2">View Applications</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4 text-center">
                <div class="card-icon"><i class="bi bi-hammer"></i></div>
                <h5 class="mt-2 fw-bold">Hired Jobs</h5>
                <a href="recommended.php" class="btn btn-outline-success mt-2">See Jobs</a>
            </div>
        </div>

    </div>

    <!-- ROW FOR RECENT ITEMS -->
    <div class="row mt-5">

        <!-- Left: Recent Job Posts -->
        <div class="col-md-6">
            <h4 class="section-title">Recent Job Posts</h4>

            <?php
            $jobs = $conn->query("SELECT job_title, city, province FROM job_posts ORDER BY date_posted DESC LIMIT 5");
            while ($row = $jobs->fetch_assoc()):
            ?>
            <div class="p-3 mb-2 bg-white rounded shadow-sm">
                <strong><?= $row["job_title"] ?></strong><br>
                <small class="text-muted"><?= $row["city"] ?>, <?= $row["province"] ?></small>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Right: Recent Applications -->
        <div class="col-md-6">
            <h4 class="section-title">Recent Worker Applications</h4>

            <?php
            $apps = $conn->query("
                SELECT a.*, p.fname, p.lname
                FROM applications a
                JOIN profiles p ON a.applicant_id = p.id
                ORDER BY a.date_applied DESC LIMIT 5
            ");
            while ($app = $apps->fetch_assoc()):
            ?>
            <div class="p-3 mb-2 bg-white rounded shadow-sm">
                <strong><?= $app["fname"]." ".$app["lname"] ?></strong><br>
                <small class="text-muted">Applied on <?= $app["date_applied"] ?></small>
            </div>
            <?php endwhile; ?>
        </div>

    </div>

</div>

</body>
</html>
