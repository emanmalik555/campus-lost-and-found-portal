<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$item_id = (int)($_POST["item_id"] ?? 0);
$status = $_POST["status"] ?? "";

$allowed_statuses = ["Pending", "Resolved", "Returned"];

if ($item_id <= 0 || !in_array($status, $allowed_statuses, true)) {
    die("Invalid item ID or status.");
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE reports SET status = ? WHERE id = ?"
);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "si", $status, $item_id);

if (!mysqli_stmt_execute($stmt)) {
    die("Update failed: " . mysqli_stmt_error($stmt));
}

if (mysqli_stmt_affected_rows($stmt) >= 0) {
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

mysqli_stmt_close($stmt);
die("Status update failed.");
?>
