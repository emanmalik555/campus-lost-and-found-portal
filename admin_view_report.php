<?php
session_start();
require_once "db.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit;
}

// Get report ID
$reportId = (int)($_GET["id"] ?? 0);

if ($reportId <= 0) {
    die("Invalid report ID.");
}

// Fetch complete report details
$stmt = mysqli_prepare($conn, "
    SELECT reports.*, users.full_name AS reporter_name
    FROM reports
    LEFT JOIN users ON reports.user_id = users.id
    WHERE reports.id = ?
");

mysqli_stmt_bind_param($stmt, "i", $reportId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$report = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$report) {
    die("Report not found.");
}

function safe($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report Details | Admin</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    font-family: Arial, sans-serif;
    background: #eef4f0;
    color: #102d40;
}

.container {
    max-width: 850px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

h1 {
    color: #07545a;
    margin-top: 0;
}

.subtitle {
    color: #647782;
    margin-bottom: 25px;
}

.details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.detail-box {
    padding: 15px;
    background: #f4f7f5;
    border-radius: 9px;
    overflow-wrap: anywhere;
}

.detail-box.full {
    grid-column: 1 / -1;
}

.detail-box strong {
    display: block;
    color: #07545a;
    margin-bottom: 8px;
}

.report-image {
    max-width: 100%;
    max-height: 350px;
    object-fit: contain;
    border-radius: 10px;
    display: block;
}

.back-button {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 20px;
    background: #07545a;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.back-button:hover {
    background: #063f49;
}

@media (max-width: 600px) {
    .details {
        grid-template-columns: 1fr;
    }

    .detail-box.full {
        grid-column: auto;
    }

    .container {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">

    <h1>Report Review Details</h1>
    <p class="subtitle">Complete information submitted by the user.</p>

    <div class="details">

        <div class="detail-box">
            <strong>Report ID</strong>
            <?= safe($report["id"]) ?>
        </div>

        <div class="detail-box">
            <strong>Report Type</strong>
            <?= safe($report["report_type"]) ?>
        </div>

        <div class="detail-box">
            <strong>Item Name</strong>
            <?= safe($report["item_name"]) ?>
        </div>

        <div class="detail-box">
            <strong>Category</strong>
            <?= safe($report["category"]) ?>
        </div>

        <div class="detail-box full">
            <strong>Description</strong>
            <?= nl2br(safe($report["description"])) ?>
        </div>

        <div class="detail-box">
            <strong>Location</strong>
            <?= safe($report["location"]) ?>
        </div>

        <div class="detail-box">
            <strong>Item Date</strong>
            <?= safe($report["item_date"]) ?>
        </div>

        <div class="detail-box">
            <strong>Reported By</strong>
            <?= safe($report["reporter_name"] ?: $report["contact_name"]) ?>
        </div>

        <div class="detail-box">
            <strong>Contact Name</strong>
            <?= safe($report["contact_name"]) ?>
        </div>

        <div class="detail-box">
            <strong>Contact Information</strong>
            <?= safe($report["contact_info"]) ?>
        </div>

        <div class="detail-box">
            <strong>Item Status</strong>
            <?= safe($report["status"]) ?>
        </div>

        <div class="detail-box">
            <strong>Moderation Status</strong>
            <?= safe($report["moderation_status"]) ?>
        </div>

        <div class="detail-box full">
            <strong>Uploaded Item Image</strong>

            <?php if (!empty($report["item_image"])): ?>
                <img
                    class="report-image"
                    src="<?= safe($report["item_image"]) ?>"
                    alt="Reported item image"
                >
            <?php else: ?>
                No image was uploaded for this report.
            <?php endif; ?>
        </div>

    </div>

    <a href="admin_dashboard.php" class="back-button">
        Back to Admin Dashboard
    </a>

</div>

</body>
</html>