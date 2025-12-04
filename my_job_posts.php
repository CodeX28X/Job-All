<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

// FETCH JOB POSTS
$stmt = $conn->prepare("SELECT * FROM job_posts WHERE employer_id = ? ORDER BY date_posted DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$jobs = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Job Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;500;600&family=Bowlby+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/site.css">
    <link rel="stylesheet" href="assets/profile.css">
    <style>
        body {
            background: #f5f5f5;
            font-family: "Archivo", sans-serif;
        }
        .job-card {
            border-radius: 15px;
            transition: 0.2s;
        }
        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }
        .btn-purple {
            display: flex;  
            width: 100px;
            height: 50px;
            align-items: center;
            justify-content: center;
            background: #6b46c1;
            color: white;
            border-radius: 5px;

        }
        .MT-btn-purple {
            padding: 15px 10px;
            align-items: center;
            justify-content: center;
            background: #6b46c1;
            color: white;
            border-radius: 5px;

        }
        .btn-purple:hover {
            background: #5832a8;
            color: white;
        }
        .empty-box {
            border: 2px dashed #bbb;
            border-radius: 14px;
            padding: 40px;
            text-align: center;
            color: #777;
        }
        .d-flex{
            min-height: auto;
            justify-content: space-around;
        }

        a{
            text-decoration: none;
        }

 
    </style>
</head>

<body>
<?php include "navbar.php"; ?>
<div class="container py-5">

    <h2 class="mb-4 fw-bold">My Job Posts</h2>

    <?php if ($jobs->num_rows === 0): ?>
        <div class="empty-box">
            <h4>No job posts yet</h4>
            <p>You can start hiring by creating your first job post!</p>
            <a href="postajob.php" class="MT-btn-purple">Create Job Post</a>
        </div>
    <?php else: ?>

        <div class="row g-4">

            <?php while ($job = $jobs->fetch_assoc()): ?>
                <div class="col-md-4">

                    <div class="card job-card p-3 shadow-sm">

                        <h5 class="fw-bold"><?= htmlspecialchars($job['job_title']) ?></h5>

                        <p class="text-muted mb-1">
                            <strong>City:</strong> <?= htmlspecialchars($job['city']) ?>
                        </p>

                        <p class="text-muted mb-1">
                            <strong>Salary:</strong> <?= number_format($job['salary']) ?>/<?= $job['salary_type'] ?>
                        </p>

                        <p class="text-muted small">
                            <strong>Posted:</strong> <?= date("M d, Y", strtotime($job['date_posted'])) ?>
                        </p>

                        <div class="d-flex">

                            <a href="edit_job.php?id=<?= $job['id'] ?>" 
                               class="btn-purple">Edit</a>

                            <a href="delete_job.php?id=<?= $job['id'] ?>" 
                               class="btn-purple"
                               onclick="return confirm('Are you sure you want to delete this job post?');">
                                Delete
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
