<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    die("You must log in first.");
}

$employer_id = $_SESSION["user_id"];

// Fetch applications
$query = "
    SELECT a.*, 
           jp.job_title,
           p.fname, p.lname, p.classification, p.subclassification, 
           p.home_address, p.profile_photo
    FROM applications a
    JOIN job_posts jp ON a.job_id = jp.id
    JOIN profiles p ON a.applicant_id = p.id
    WHERE a.employer_id = ?
    ORDER BY a.date_applied DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $employer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Worker Applications</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;500;600&family=Bowlby+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/site.css">
    <link rel="stylesheet" href="assets/profile.css">

    <style>
        body {
            font-family: "Archivo", sans-serif;
            background: #f8f9fa;
        }

        .app-card {
            border-radius: 12px;
            transition: 0.2s;
        }

        .app-card:hover {
            transform: scale(1.01);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .profile-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #6b46c1;
        }

        .btn-purple {
            background: #6b46c1;
            color: white;
        }

        .btn-purple:hover {
            background: #5832a3;
        }

        .d-flex{
            min-height: auto;

        }
    </style>
</head>

<body>

    <?php include "navbar.php"; ?>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Worker Applications</h2>
            <a href="dashboard.php" class="btn btn-secondary">← Back</a>
        </div>

        <?php if ($result->num_rows == 0): ?>
            <div class="alert alert-info text-center p-4 fs-5">
                No worker applications yet.
            </div>
        <?php else: ?>

            <div class="row g-4">

                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card app-card p-3 shadow-sm">

                            <div class="text-center mb-3">
                                <img src="uploads/<?= $row['profile_photo'] ?: 'default.png' ?>"
                                    class="profile-img" alt="Profile">
                            </div>

                            <h5 class="text-center fw-bold">
                                <?= $row['fname'] . " " . $row['lname'] ?>
                            </h5>

                            <p class="text-center text-muted mb-2">
                                <?= $row['classification'] ?> - <?= $row['subclassification'] ?>
                            </p>

                            <hr>

                            <p><strong>Applied For:</strong><br><?= $row['job_title'] ?></p>
                            <p><strong>Address:</strong><br><?= $row['home_address'] ?></p>
                            <p><strong>Date Applied:</strong><br><?= date("F j, Y, g:i A", strtotime($row['date_applied'])) ?></p>

                            <div class="mt-3 d-flex justify-content-between">
                                <a href="view_applicant_profile.php?id=<?= $row['applicant_id'] ?>" class="btn btn-outline-primary btn-sm w-100 me-2">
                                    View Profile
                                </a>
                                <a href="hire_worker_applicant.php?applicant=<?= $row['applicant_id'] ?>&job=<?= $row['job_id'] ?>"
                                    class="btn btn-purple btn-sm w-100">
                                    Hire Worker
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endwhile; ?>

            </div>

        <?php endif; ?>

    </div>

</body>

</html>