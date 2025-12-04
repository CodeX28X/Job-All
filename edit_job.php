<?php
session_start();
include "db.php";
include "navbar.php"; // include your navbar

if (!isset($_GET['id'])) {
    die("Job ID missing.");
}

$job_id = $_GET['id'];

// Fetch job details
$stmt = $conn->prepare("SELECT * FROM job_posts WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();

if (!$job) {
    die("Job not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Job</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;500;600&family=Bowlby+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/site.css">
    <link rel="stylesheet" href="assets/profile.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <style>
        .page-title {
            font-family: "Archivo", sans-serif;
            background: linear-gradient(135deg, #8a6de9, #6b46c1);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .card-custom {
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-purple {
            display: flex;
            width: 120px;
            height: 60px;
            margin: 10px;
            margin-top: 20px;
            margin-bottom: -10px;
            align-items: center;
            justify-content: center;
            background: #6b46c1;
            color: white;
            border-radius: 5px;
            transition: 0.2s;

        }

        .btn-purple:hover {
            background: #5832a8;
            color: white;
            transform: translateY(-3px);
            
        }

        .d-flex {
            min-height: auto;
            justify-content: center;
        }
    </style>

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="page-title">Edit Job Post</div>

        <div class="card card-custom">

            <form action="edit_job_backend.php" method="POST">

                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">

                <!-- Row 1 -->
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Title</label>
                        <input type="text" name="job_title" class="form-control"
                            value="<?= htmlspecialchars($job['job_title']) ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employment Type</label>
                        <select name="employment_type" class="form-select">
                            <option <?= $job['employment_type'] == 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                            <option <?= $job['employment_type'] == 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                            <option <?= $job['employment_type'] == 'Freelance' ? 'selected' : '' ?>>Freelance</option>
                            <option <?= $job['employment_type'] == 'Contract' ? 'selected' : '' ?>>Contract</option>
                        </select>
                    </div>

                    <!-- Row 2 -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Job Description</label>
                        <textarea name="job_description" class="form-control" rows="4"><?= htmlspecialchars($job['job_description']) ?></textarea>
                    </div>

                    <!-- Row 3 -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Province</label>
                        <input type="text" name="province" class="form-control" value="<?= $job['province'] ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">City</label>
                        <input type="text" name="city" class="form-control" value="<?= $job['city'] ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Barangay</label>
                        <input type="text" name="barangay" class="form-control" value="<?= $job['barangay'] ?>">
                    </div>

                    <!-- Row 4 -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control" value="<?= $job['postal_code'] ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Urgent</label>
                        <select name="urgent" class="form-select">
                            <option value="1" <?= $job['urgent'] == 1 ? 'selected' : '' ?>>Yes</option>
                            <option value="0" <?= $job['urgent'] == 0 ? 'selected' : '' ?>>No</option>
                        </select>
                    </div>

                    <!-- Row 5 Salary -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salary</label>
                        <input type="text" name="salary" class="form-control" value="<?= $job['salary'] ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salary Type</label>
                        <select name="salary_type" class="form-select">
                            <option <?= $job['salary_type'] == 'Daily' ? 'selected' : '' ?>>Daily</option>
                            <option <?= $job['salary_type'] == 'Monthly' ? 'selected' : '' ?>>Monthly</option>
                            <option <?= $job['salary_type'] == 'Per Hour' ? 'selected' : '' ?>>Per Hour</option>
                        </select>
                    </div>

                    <!-- Date Type -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Date Type</label>
                        <select name="date_type" class="form-select">
                            <option value="single" <?= $job['date_type'] == 'single' ? 'selected' : '' ?>>Single Date</option>
                            <option value="range" <?= $job['date_type'] == 'range' ? 'selected' : '' ?>>Date Range</option>
                            <option value="multiple" <?= $job['date_type'] == 'multiple' ? 'selected' : '' ?>>Multiple Dates</option>
                        </select>
                    </div>

                    <!-- Single Date -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Single Date</label>
                        <input type="date" name="single_date" class="form-control" value="<?= $job['single_date'] ?>">
                    </div>

                    <!-- Date Range -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Range Start</label>
                        <input type="date" name="range_start" class="form-control" value="<?= $job['range_start'] ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Range End</label>
                        <input type="date" name="range_end" class="form-control" value="<?= $job['range_end'] ?>">
                    </div>

                    <!-- Multiple Dates -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Multiple Dates (comma separated)</label>
                        <input type="text" name="multiple_dates" class="form-control"
                            value="<?= $job['multiple_dates'] ?>">
                    </div>

                    <!-- Time -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Start Time</label>
                        <input type="time" name="start_time" class="form-control" value="<?= $job['start_time'] ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">End Time</label>
                        <input type="time" name="end_time" class="form-control" value="<?= $job['end_time'] ?>">
                    </div>

                </div>

                <div class="d-flex">
                    <a href="my_job_posts.php" class="btn-purple">Cancel</a>
                    <button type="submit" class="btn-purple">Save Changes</button>
                </div>

            </form>

        </div>
    </div>

<!-- Success Popup -->
<div id="successPopup" 
     style="
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 25px 35px;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.3);
        text-align: center;
        z-index: 9999;
        display: none;
     ">
    <h4 class="mb-2 text-success fw-bold">Success!</h4>
    <p class="mb-0">Job post updated successfully.</p>
</div>
 <!-- Success Popup -->
    <?php if (isset($_GET['updated'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Job Updated Successfully!',
                text: 'Your changes have been saved.',
                confirmButtonColor: '#6b46c1'
            });
        </script>
    <?php endif; ?>
   

</body>

</html>