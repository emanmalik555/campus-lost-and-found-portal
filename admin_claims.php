<?php
session_start();
require_once "db.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit;
}

// Approve or reject a claim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $claimId = (int)($_POST["claim_id"] ?? 0);
    $status = $_POST["status"] ?? "";
    $note = trim($_POST["admin_note"] ?? "");

    if ($claimId > 0 && in_array($status, ["Approved", "Rejected"], true)) {

        // Get claimant information
        $getClaim = mysqli_prepare(
            $conn,
            "SELECT claimant_id, report_id
             FROM claims
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($getClaim, "i", $claimId);
        mysqli_stmt_execute($getClaim);

        $claimResult = mysqli_stmt_get_result($getClaim);
        $claimData = mysqli_fetch_assoc($claimResult);

        if ($claimData) {

            $userId = (int)$claimData["claimant_id"];
            $reportId = (int)$claimData["report_id"];

            // Get item name
            $itemStmt = mysqli_prepare(
                $conn,
                "SELECT item_name FROM reports WHERE id = ?"
            );

            mysqli_stmt_bind_param($itemStmt, "i", $reportId);
            mysqli_stmt_execute($itemStmt);

            $itemResult = mysqli_stmt_get_result($itemStmt);
            $itemData = mysqli_fetch_assoc($itemResult);

            $itemName = $itemData["item_name"] ?? "your claimed item";

            // Update claim status and admin note
            $update = mysqli_prepare(
                $conn,
                "UPDATE claims
                 SET status = ?, admin_note = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param($update, "ssi", $status, $note, $claimId);

            if (mysqli_stmt_execute($update)) {

                // Create notification message
                if ($status === "Approved") {
                    $message = "Good news! Your claim for '" . $itemName .
                               "' has been approved.";
                } else {
                    $message = "Your claim for '" . $itemName .
                               "' has been rejected.";
                }

                // Include admin note if provided
                if ($note !== "") {
                    $message .= " Admin note: " . $note;
                }

                // Save notification
                $notification = mysqli_prepare(
                    $conn,
                    "INSERT INTO notifications
                     (user_id, claim_id, message)
                     VALUES (?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $notification,
                    "iis",
                    $userId,
                    $claimId,
                    $message
                );

                mysqli_stmt_execute($notification);
            }
        }
    }

    header("Location: admin_claims.php");
    exit;
}

// Get all claims
$sql = "SELECT claims.*, reports.item_name, reports.category,
               reports.location, users.full_name, users.email
        FROM claims
        JOIN reports ON claims.report_id = reports.id
        JOIN users ON claims.claimant_id = users.id
        ORDER BY claims.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Claims | Campus Lost & Found</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef4f0;
    color: #102d40;
    margin: 0;
    padding: 25px 15px;
}

.container {
    max-width: 1000px;
    margin: auto;
}

h1 {
    color: #07545a;
}

.claim-card {
    background: white;
    padding: 22px;
    margin: 18px 0;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
}

textarea {
    width: 100%;
    min-height: 65px;
    padding: 10px;
    box-sizing: border-box;
    border: 1px solid #ccd5d5;
    border-radius: 7px;
}

button {
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    margin: 8px 5px 0 0;
}

.approve {
    background: #168b68;
}

.reject {
    background: #b42318;
}

.status {
    font-weight: bold;
}

a {
    color: #07545a;
}
</style>
</head>

<body>

<div class="container">

<h1>Admin Claims Dashboard</h1>

<p>Review and manage item ownership claims.</p>

<a href="index.php">← Back to Homepage</a>

<?php if ($result && mysqli_num_rows($result) > 0): ?>

    <?php while ($claim = mysqli_fetch_assoc($result)): ?>

        <div class="claim-card">

            <h2>
                <?php echo htmlspecialchars($claim["item_name"]); ?>
            </h2>

            <p>
                <strong>Category:</strong>
                <?php echo htmlspecialchars($claim["category"]); ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo htmlspecialchars($claim["location"]); ?>
            </p>

            <hr>

            <h3>Claimant Details</h3>

            <p>
                <strong>Name:</strong>
                <?php echo htmlspecialchars($claim["full_name"]); ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo htmlspecialchars($claim["email"]); ?>
            </p>

            <p>
                <strong>Contact:</strong>
                <?php echo htmlspecialchars($claim["contact_info"]); ?>
            </p>

            <p>
                <strong>Ownership Explanation:</strong><br>
                <?php echo nl2br(htmlspecialchars($claim["ownership_details"])); ?>
            </p>

            <p>
                <strong>Current Status:</strong>
                <span class="status">
                    <?php echo htmlspecialchars($claim["status"]); ?>
                </span>
            </p>

            <form method="POST">

                <input
                    type="hidden"
                    name="claim_id"
                    value="<?php echo (int)$claim["id"]; ?>"
                >

                <label><strong>Admin Note:</strong></label>

                <textarea
                    name="admin_note"
                    placeholder="Write a note for the claimant..."
                ><?php echo htmlspecialchars($claim["admin_note"] ?? ""); ?></textarea>

                <button
                    class="approve"
                    type="submit"
                    name="status"
                    value="Approved"
                >
                    Approve Claim
                </button>

                <button
                    class="reject"
                    type="submit"
                    name="status"
                    value="Rejected"
                >
                    Reject Claim
                </button>

            </form>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="claim-card">
        <p>No claim requests have been submitted yet.</p>
    </div>

<?php endif; ?>

</div>

</body>
</html>