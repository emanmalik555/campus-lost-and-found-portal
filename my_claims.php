<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];

$sql = "SELECT claims.*, reports.item_name, reports.category,
               reports.location
        FROM claims
        JOIN reports ON claims.report_id = reports.id
        WHERE claims.claimant_id = ?
        ORDER BY claims.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Claims | Campus Lost & Found</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef4f0;
    color: #102d40;
    margin: 0;
    padding: 30px 15px;
}
.container {
    max-width: 900px;
    margin: auto;
}
h1 { color: #07545a; }
.claim-card {
    background: white;
    padding: 22px;
    margin: 18px 0;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
}
.status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    background: #fff1cc;
    color: #8a5a00;
    font-weight: bold;
}
.status.Approved {
    background: #d9f5e5;
    color: #176b3a;
}
.status.Rejected {
    background: #ffe1e1;
    color: #a32323;
}
a {
    color: #07545a;
    font-weight: bold;
}
</style>
</head>

<body>
<div class="container">

<h1>My Claim Requests</h1>
<p>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</p>

<a href="index.php">← Back to Homepage</a>
<br><br>

<?php if (isset($_GET["success"])): ?>
    <p style="color:green;">Your claim was submitted successfully!</p>
<?php endif; ?>

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($claim = mysqli_fetch_assoc($result)): ?>

        <div class="claim-card">
            <h2><?php echo htmlspecialchars($claim["item_name"]); ?></h2>

            <p><strong>Category:</strong>
            <?php echo htmlspecialchars($claim["category"]); ?></p>

            <p><strong>Location:</strong>
            <?php echo htmlspecialchars($claim["location"]); ?></p>

            <p><strong>Your ownership details:</strong>
            <?php echo nl2br(htmlspecialchars($claim["ownership_details"])); ?></p>

            <p><strong>Contact:</strong>
            <?php echo htmlspecialchars($claim["contact_info"]); ?></p>

            <p><strong>Submitted:</strong>
            <?php echo htmlspecialchars($claim["created_at"]); ?></p>

            <p><strong>Status:</strong>
            <span class="status <?php echo htmlspecialchars($claim["status"]); ?>">
                <?php echo htmlspecialchars($claim["status"]); ?>
            </span>
            </p>

            <?php if (!empty($claim["admin_note"])): ?>
                <p><strong>Admin Note:</strong>
                <?php echo htmlspecialchars($claim["admin_note"]); ?></p>
            <?php endif; ?>
        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="claim-card">
        <p>You have not submitted any claim requests yet.</p>
    </div>

<?php endif; ?>

</div>
</body>
</html>