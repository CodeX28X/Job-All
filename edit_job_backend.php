<?php

session_start();
include "db.php";

ini_set('display_errors', 0);

if (!isset($_POST['job_id'])) {
    die("No job ID received.");
}

$job_id = $_POST['job_id'];

// Collect all fields safely
$job_title       = $_POST['job_title'];
$job_description = $_POST['job_description'];
$city            = $_POST['city'];
$barangay        = $_POST['barangay'];
$province        = $_POST['province'];
$postal_code     = $_POST['postal_code'];
$salary          = $_POST['salary'];
$salary_type     = $_POST['salary_type'];
$employment_type = $_POST['employment_type'];
$urgent          = isset($_POST['urgent']) ? 1 : 0;  // checkbox
$date_type       = $_POST['date_type'];

$single_date  = ($date_type == "single") ? $_POST['single_date'] : NULL;
$range_start  = ($date_type == "range") ? $_POST['range_start'] : NULL;
$range_end    = ($date_type == "range") ? $_POST['range_end'] : NULL;
$multiple_dates = ($date_type == "multiple") ? $_POST['multiple_dates'] : NULL;

$start_time   = $_POST['start_time'];
$end_time     = $_POST['end_time'];

$date_posted = date("Y-m-d"); // update date posted
$employer_id = $_SESSION["user_id"];

// SQL update
$sql = "
UPDATE job_posts SET
    job_title = ?,
    job_description = ?,
    city = ?,
    barangay = ?,
    province = ?,
    postal_code = ?,
    salary = ?,
    salary_type = ?,
    employment_type = ?,
    urgent = ?,
    date_type = ?,
    single_date = ?,
    range_start = ?,
    range_end = ?,
    multiple_dates = ?,
    start_time = ?,
    end_time = ?,
    date_posted = ?,
    employer_id = ?
WHERE id = ?
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL error: " . $conn->error);
}

/* 
19 VALUES + job_id = 20 VARS
TYPE STRING = 
s = string
i = integer
d = double
*/

$stmt->bind_param(
    "ssssssississssssssii",
    $job_title,
    $job_description,
    $city,
    $barangay,
    $province,
    $postal_code,
    $salary,
    $salary_type,
    $employment_type,
    $urgent,
    $date_type,
    $single_date,
    $range_start,
    $range_end,
    $multiple_dates,
    $start_time,
    $end_time,
    $date_posted,
    $employer_id,
    $job_id
);

echo "
<!DOCTYPE html>
<html>
<head>
<title>Success</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
<style>
    body {
        background: rgba(0,0,0,0.6);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Arial, sans-serif;
    }
    .popup-card {
        background: #fff;
        width: 420px;
        padding: 30px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        animation: pop 0.3s ease-out;
    }
    @keyframes pop {
        0% { transform: scale(0.8); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .popup-icon {
        font-size: 70px;
        color: #6b46c1;
    }
    .btn-purple {
        background: linear-gradient(135deg, #8a6de9, #6b46c1);
        color: white;
        border: none;
        padding: 12px 10px;
        width: 100%;
        border-radius: 10px;
        font-size: 18px;
    }
    .btn-purple:hover {
        background: linear-gradient(135deg, #7a5ad4, #5a38a8);
    }
</style>
</head>
<body>

<div class='popup-card'>
    <div class='popup-icon'>✔️</div>
    <h3 class='mt-3 fw-bold'>Job Updated Successfully!</h3>
    <p class='text-muted'>Your job post has been updated.</p>

    <button class='btn-purple mt-3' onclick=\"window.location.href='my_job_posts.php'\">Continue</button>
</div>

</body>
</html>
";
exit;


?>
