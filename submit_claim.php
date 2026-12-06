<?php
session_start();
require_once "db.php";

// User must be logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Get report ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid item.");
}

$reportId = (int) $_GET["id"];
$userId = (int) $_SESSION["user_id"];

// Find the Found Item
$stmt = mysqli_prepare($conn,
    "SELECT id, user_id, item_name, category, location
FROM reports
WHERE id = ? AND report_type = 'Found'"
);

mysqli_stmt_bind_param($stmt, "i", $reportId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    die("Found item not found.");
}

// Prevent users from claiming their own report
if ((int)($item["user_id"] ?? 0) === $userId) {
    die("You cannot claim your own report.");
}

// Submit claim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $details = trim($_POST["ownership_details"] ?? "");
    $contact = trim($_POST["contact_info"] ?? "");

    if ($details === "" || $contact === "") {
        $error = "Please complete all fields.";
    } else {

        $check = mysqli_prepare($conn,
            "SELECT id FROM claims
             WHERE report_id = ? AND claimant_id = ?"
        );

        mysqli_stmt_bind_param($check, "ii", $reportId, $userId);
        mysqli_stmt_execute($check);

        $existing = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($existing) > 0) {
            $error = "You have already submitted a claim for this item.";
        } else {

            $insert = mysqli_prepare($conn,
                "INSERT INTO claims
                 (report_id, claimant_id, ownership_details, contact_info)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insert, "iiss",
                $reportId, $userId, $details, $contact
            );

            if (mysqli_stmt_execute($insert)) {
                header("Location: my_claims.php?success=1");
                exit;
            } else {
                $error = "Unable to submit your claim. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Claim Item | Campus Lost & Found</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #eef4f0;
    margin: 0;
    padding: 30px 15px;
    color: #102d40;
}

.container {
    max-width: 550px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

h2 {
    color: #07545a;
}

.item-info {
    background: #eef4f0;
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
}

textarea, input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccd5d5;
    border-radius: 7px;
    box-sizing: border-box;
    font-size: 15px;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 7px;
    background: #07545a;
    color: white;
    font-size: 16px;
    cursor: pointer;
}

.error {
    color: #b42318;
    background: #fff0ee;
    padding: 10px;
    border-radius: 6px;
}
</style>
</head>

<body>

<div class="container">

<h2>Claim This Item</h2>

<p>Please provide details to help verify that this item belongs to you.</p>

<div class="item-info">
    <strong>Item:</strong>
    <?php echo htmlspecialchars($item["item_name"]); ?><br><br>

    <strong>Category:</strong>
    <?php echo htmlspecialchars($item["category"]); ?><br><br>

    <strong>Location:</strong>
    <?php echo htmlspecialchars($item["location"]); ?>
</div>

<?php if (isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Why does this item belong to you?</label>
    <textarea
        name="ownership_details"
        placeholder="Describe identifying features or other ownership details..."
        required></textarea>

    <label>Your Contact Information</label>
    <input
        type="text"
        name="contact_info"
        placeholder="Phone number or email"
        required>

    <button type="submit">Submit Claim Request</button>

</form>

</div>

</body>
</html>