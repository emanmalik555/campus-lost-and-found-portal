<?php
session_start();
require_once "db.php";

// Only logged-in users can view notifications
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];

// Mark this user's notifications as read
$update = mysqli_prepare(
    $conn,
    "UPDATE notifications SET is_read = 1 WHERE user_id = ?"
);

mysqli_stmt_bind_param($update, "i", $userId);
mysqli_stmt_execute($update);
mysqli_stmt_close($update);

// Fetch notifications belonging to this user
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notifications | Campus Lost & Found</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .notifications-container {
            max-width: 850px;
            margin: 50px auto;
            padding: 25px;
        }

        .notification-card {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            border-left: 5px solid #168b68;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .notification-card p {
            margin: 0 0 10px;
            line-height: 1.6;
        }

        .notification-date {
            color: #647782;
            font-size: 13px;
        }

        .empty-notifications {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #07545a;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="notifications-container">

    <h1>My Notifications</h1>
    <p>Updates about your item claims will appear here.</p>

    <?php if (mysqli_num_rows($result) > 0): ?>

        <?php while ($notification = mysqli_fetch_assoc($result)): ?>

            <div class="notification-card">

                <p>
                    <?php echo htmlspecialchars($notification["message"]); ?>
                </p>

                <div class="notification-date">
                    <?php echo date("d M Y, h:i A", strtotime($notification["created_at"])); ?>
                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-notifications">
            <h3>No Notifications Yet</h3>
            <p>You will see updates here when an admin reviews your claims.</p>
        </div>

    <?php endif; ?>

    <a href="index.php" class="back-link">← Back to Homepage</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>