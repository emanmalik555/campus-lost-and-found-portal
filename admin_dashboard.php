<?php
session_start();
require_once "db.php";

// Only admins can access this page
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle admin actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // UPDATE REPORT STATUS
if (isset($_POST["update_status"])) {

    $reportId = (int)($_POST["report_id"] ?? 0);
    $newStatus = $_POST["status"] ?? "";

    $allowedStatuses = ["Pending", "Resolved", "Returned"];

    if ($reportId > 0 && in_array($newStatus, $allowedStatuses, true)) {

        // Get report owner and current details
        $stmt = mysqli_prepare(
            $conn,
            "SELECT user_id, item_name, status
             FROM reports
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $reportId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $report = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if ($report) {

            $oldStatus = $report["status"];
            $reportOwnerId = (int)($report["user_id"] ?? 0);
            $itemName = $report["item_name"];

            // Update only if status has changed
            if ($oldStatus !== $newStatus) {

                $updateStmt = mysqli_prepare(
                    $conn,
                    "UPDATE reports SET status = ? WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $updateStmt,
                    "si",
                    $newStatus,
                    $reportId
                );

                if (mysqli_stmt_execute($updateStmt)) {

                    $message = "Report status updated successfully!";

                    // Send notification to report owner
                    if ($reportOwnerId > 0) {

                        $notificationMessage =
                            "Your reported item '" . $itemName .
                            "' status has been changed from " .
                            $oldStatus . " to " . $newStatus . ".";

                        $notifyStmt = mysqli_prepare(
                            $conn,
                            "INSERT INTO notifications
                            (user_id, claim_id, message)
                            VALUES (?, NULL, ?)"
                        );

                        mysqli_stmt_bind_param(
                            $notifyStmt,
                            "is",
                            $reportOwnerId,
                            $notificationMessage
                        );

                        mysqli_stmt_execute($notifyStmt);
                        mysqli_stmt_close($notifyStmt);
                    }

                } else {
                    $message = "Unable to update report status.";
                }

                mysqli_stmt_close($updateStmt);

            } else {
                $message = "The report already has this status.";
            }

        } else {
            $message = "Report not found.";
        }
    }
}
// APPROVE OR REJECT REPORT
    if (isset($_POST["moderate_report"])) {

        $reportId = (int)($_POST["report_id"] ?? 0);
        $moderationStatus = $_POST["moderation_status"] ?? "";

        $allowedModeration = ["Approved", "Rejected"];

        if (
            $reportId > 0 &&
            in_array($moderationStatus, $allowedModeration, true)
        ) {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE reports SET moderation_status = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $moderationStatus,
                $reportId
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Report moderation status updated successfully!";
            } else {
                $message = "Unable to update moderation status.";
            }

            mysqli_stmt_close($stmt);
        }
    }
    // DELETE REPORT
if (
    isset($_POST["delete_report"]) &&
    isset($_SESSION["user_id"]) &&
    ($_SESSION["role"] ?? "") === "admin"
) {

    $reportId = (int)($_POST["report_id"] ?? 0);

    if ($reportId > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM reports WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $reportId);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Report deleted successfully!";
        } else {
            $message = "Unable to delete report.";
        }

        mysqli_stmt_close($stmt);
    }
}
    // DELETE NORMAL USER
    if (isset($_POST["delete_user"])) {

        $userId = (int)($_POST["user_id"] ?? 0);
        $adminId = (int)$_SESSION["user_id"];

        if ($userId <= 0) {

            $message = "Invalid user selected.";

        } elseif ($userId === $adminId) {

            $message = "You cannot delete your own admin account.";

        } else {

            // Check that the selected account is a normal user
            $check = mysqli_prepare(
                $conn,
                "SELECT role FROM users WHERE id = ?"
            );

            mysqli_stmt_bind_param($check, "i", $userId);
            mysqli_stmt_execute($check);

            $userResult = mysqli_stmt_get_result($check);
            $selectedUser = mysqli_fetch_assoc($userResult);

            mysqli_stmt_close($check);

            if (!$selectedUser) {

                $message = "User not found.";

            } elseif ($selectedUser["role"] !== "user") {

                $message = "Admin accounts cannot be deleted here.";

            } else {

                // Clean up related records safely
                mysqli_begin_transaction($conn);

                try {

                    // Delete notifications belonging to this user
                    // and notifications connected to affected claims
                    $stmt = mysqli_prepare(
                        $conn,
                        "DELETE FROM notifications
                         WHERE user_id = ?
                         OR claim_id IN (
                            SELECT id FROM claims
                            WHERE claimant_id = ?
                            OR report_id IN (
                                SELECT id FROM reports WHERE user_id = ?
                            )
                         )"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "iii",
                        $userId,
                        $userId,
                        $userId
                    );

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Could not delete notifications.");
                    }

                    mysqli_stmt_close($stmt);

                    // Delete claims submitted by this user
                    // and claims made on this user's reports
                    $stmt = mysqli_prepare(
                        $conn,
                        "DELETE FROM claims
                         WHERE claimant_id = ?
                         OR report_id IN (
                            SELECT id FROM reports WHERE user_id = ?
                         )"
                    );

                    mysqli_stmt_bind_param($stmt, "ii", $userId, $userId);

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Could not delete claims.");
                    }

                    mysqli_stmt_close($stmt);

                    // Delete reports submitted by this user
                    $stmt = mysqli_prepare(
                        $conn,
                        "DELETE FROM reports WHERE user_id = ?"
                    );

                    mysqli_stmt_bind_param($stmt, "i", $userId);

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Could not delete reports.");
                    }

                    mysqli_stmt_close($stmt);

                    // Finally delete the user account
                    $stmt = mysqli_prepare(
                        $conn,
                        "DELETE FROM users WHERE id = ? AND role = 'user'"
                    );

                    mysqli_stmt_bind_param($stmt, "i", $userId);

                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Could not delete user.");
                    }

                    mysqli_stmt_close($stmt);

                    mysqli_commit($conn);

                    $message = "User and their related records deleted successfully!";

                } catch (Exception $e) {

                    mysqli_rollback($conn);

                    $message = "Unable to delete user. No changes were saved.";
                }
            }
        }
    }
}

// DASHBOARD STATISTICS

$totalUsers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
)["total"];

$totalReports = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports")
)["total"];

$totalLost = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports WHERE report_type='Lost'")
)["total"];

$totalFound = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports WHERE report_type='Found'")
)["total"];

$pendingReports = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM reports WHERE status='Pending'")
)["total"];

$totalClaims = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM claims")
)["total"];

// GET ALL REPORTS
$reports = mysqli_query(
    $conn,
    "SELECT reports.*, users.full_name
     FROM reports
     LEFT JOIN users ON reports.user_id = users.id
     ORDER BY reports.created_at DESC"
);

// GET REGISTERED USERS
$users = mysqli_query(
    $conn,
    "SELECT id, full_name, email, role, created_at
     FROM users
     ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | Campus Lost & Found</title>

<link rel="stylesheet" href="assets/css/style.css">

<style>

.admin-dashboard {
    max-width: 1250px;
    margin: 35px auto;
    padding: 20px;
}

.admin-header {
    background: linear-gradient(100deg, #063f49, #07545a);
    color: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 25px;
}

.admin-header h1 {
    margin-top: 0;
}

.admin-links {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
}

.admin-links a {
    background: white;
    color: #07545a;
    padding: 10px 16px;
    border-radius: 7px;
    font-weight: bold;
}

.admin-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.admin-stat {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #00000012;
}

.admin-stat p {
    color: #647782;
    margin: 0;
}

.admin-stat h2 {
    color: #07545a;
    font-size: 30px;
    margin: 10px 0 0;
}

.admin-section {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px #00000012;
}

.admin-section h2 {
    color: #07545a;
    margin-top: 0;
}

.table-wrapper {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

.admin-table th,
.admin-table td {
    padding: 12px;
    border-bottom: 1px solid #e5ece8;
    text-align: left;
    font-size: 13px;
}

.admin-table th {
    background: #eef4f0;
    color: #07545a;
}

.admin-table select {
    padding: 7px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.admin-table button {
    padding: 7px 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.update-btn {
    background: #07545a;
    color: white;
}

.delete-btn {
    background: #ffe5e5;
    color: #b42318;
}

.message {
    background: #e3f5e9;
    color: #087443;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
}

@media(max-width: 700px) {
    .admin-stats {
        grid-template-columns: 1fr 1fr;
    }

    .admin-dashboard {
        padding: 12px;
    }
}

</style>
</head>

<body>

<div class="admin-dashboard">

    <div class="admin-header">

        <h1>Admin Dashboard</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
        </p>

        <p>Manage users, reports and claim requests.</p>

        <div class="admin-links">
            <a href="index.php">Homepage</a>
            <a href="admin_claims.php">Manage Claims</a>
            <a href="logout.php">Logout</a>
        </div>

    </div>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <!-- STATISTICS -->

    <div class="admin-stats">

        <div class="admin-stat">
            <p>Total Registered Users</p>
            <h2><?php echo (int)$totalUsers; ?></h2>
        </div>

        <div class="admin-stat">
            <p>Total Reports</p>
            <h2><?php echo (int)$totalReports; ?></h2>
        </div>

        <div class="admin-stat">
            <p>Pending Reports</p>
            <h2><?php echo (int)$pendingReports; ?></h2>
        </div>

        <div class="admin-stat">
            <p>Lost Items</p>
            <h2><?php echo (int)$totalLost; ?></h2>
        </div>

        <div class="admin-stat">
            <p>Found Items</p>
            <h2><?php echo (int)$totalFound; ?></h2>
        </div>

        <div class="admin-stat">
            <p>Total Claims</p>
            <h2><?php echo (int)$totalClaims; ?></h2>
        </div>

    </div>

  <!-- REPORT MANAGEMENT -->

<div class="admin-section">

    <h2>Manage Reports</h2>

    <div class="table-wrapper">

        <table class="admin-table">

            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Category</th>
                <th>Reported By</th>
                <th>Status</th>
                <th>Moderation</th>
                <th>Actions</th>
            </tr>

            <?php if ($reports && mysqli_num_rows($reports) > 0): ?>

                <?php while ($report = mysqli_fetch_assoc($reports)): ?>

                    <tr>

                        <td>
                            <?php echo (int)$report['id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($report['item_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($report['report_type']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($report['category']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($report['full_name'] ?? 'Unknown'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($report['status']); ?>
                        </td>

                        <!-- MODERATION COLUMN -->

                        <td>

                            <strong>
                                <?php echo htmlspecialchars($report['moderation_status']); ?>
                            </strong>

                            <?php if ($report['moderation_status'] === 'Pending'): ?>

                                <form method="POST" style="margin-top:8px;">

                                    <input type="hidden"
                                           name="report_id"
                                           value="<?php echo (int)$report['id']; ?>">

                                    <input type="hidden"
                                           name="moderation_status"
                                           value="">

                                    <button type="submit"
                                            name="moderate_report"
                                            value="1"
                                            onclick="this.form.moderation_status.value='Approved';">
                                        Approve
                                    </button>

                                    <button type="submit"
                                            name="moderate_report"
                                            value="1"
                                            onclick="this.form.moderation_status.value='Rejected';">
                                        Reject
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>
                        <!-- ACTIONS COLUMN -->

                       <td>

    <!-- VIEW REPORT DETAILS -->
    <a href="admin_view_report.php?id=<?php echo (int)$report['id']; ?>"
       class="update-btn"
       style="display:inline-block; text-decoration:none; margin-bottom:8px;">
        View Details
    </a>

    <!-- UPDATE ITEM STATUS -->
    <form method="POST">

        <input type="hidden"
               name="report_id"
               value="<?php echo (int)$report['id']; ?>">

        <select name="status">
            <option value="Pending"
                <?php if ($report['status'] == 'Pending') echo 'selected'; ?>>
                Pending
            </option>

            <option value="Resolved"
                <?php if ($report['status'] == 'Resolved') echo 'selected'; ?>>
                Resolved
            </option>

            <option value="Returned"
                <?php if ($report['status'] == 'Returned') echo 'selected'; ?>>
                Returned
            </option>
        </select>

        <button class="update-btn"
                type="submit"
                name="update_status">
            Update
        </button>

    </form>

    <!-- DELETE REPORT -->
    <form method="POST"
          onsubmit="return confirm('Are you sure you want to delete this report?');">

        <input type="hidden"
               name="report_id"
               value="<?php echo (int)$report['id']; ?>">

        <button class="delete-btn"
                type="submit"
                name="delete_report">
            Delete
        </button>

    </form>

</td> 

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No reports available.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

    <!-- USER MANAGEMENT -->

    <div class="admin-section">

        <h2>Registered Users</h2>

        <div class="table-wrapper">

            <table class="admin-table">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>

                <?php if ($users && mysqli_num_rows($users) > 0): ?>

                    <?php while ($user = mysqli_fetch_assoc($users)): ?>

                        <tr>

                            <td><?php echo (int)$user['id']; ?></td>

                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>

                            <td><?php echo htmlspecialchars($user['email']); ?></td>

                            <td><?php echo htmlspecialchars($user['role']); ?></td>

                            <td><?php echo htmlspecialchars($user['created_at']); ?></td>

                            <td>

                                <?php if ($user['role'] === 'user'): ?>

                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure? This will permanently delete this user and their reports, claims and notifications.');">

                                        <input type="hidden"
                                               name="user_id"
                                               value="<?php echo (int)$user['id']; ?>">

                                        <button type="submit"
                                                name="delete_user"
                                                class="delete-btn">
                                            Delete User
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span>Admin Account</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No registered users.</td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>

    </div>

    <p>
        <a href="index.php">← Back to Homepage</a>
    </p>

</div>

</body>
</html>