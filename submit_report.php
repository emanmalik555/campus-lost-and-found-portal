<?php

session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = (int) $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

$reportType = $_POST["reportType"] ?? "";
$itemName = trim($_POST["itemName"] ?? "");
$category = trim($_POST["itemCategory"] ?? "");
$description = trim($_POST["itemDescription"] ?? "");
$location = trim($_POST["itemLocation"] ?? "");
$itemDate = $_POST["itemDate"] ?? "";
$contactName = trim($_POST["contactName"] ?? "");
$contactInfo = trim($_POST["contactInfo"] ?? "");

if (
    !in_array($reportType, ["Lost", "Found"], true) ||
    $itemName === "" ||
    $category === "" ||
    $description === "" ||
    $location === "" ||
    $itemDate === "" ||
    $contactName === "" ||
    $contactInfo === ""
) {
    die("Please complete all required fields correctly.");
}

// Image upload
$imagePath = null;

if (isset($_FILES["itemImage"]) &&
    $_FILES["itemImage"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["itemImage"]["error"] !== UPLOAD_ERR_OK) {
        die("Image upload failed.");
    }

    $allowedTypes = ["image/jpeg", "image/png", "image/webp"];

    $imageInfo = getimagesize($_FILES["itemImage"]["tmp_name"]);

    if (
        $imageInfo === false ||
        !in_array($imageInfo["mime"], $allowedTypes, true)
    ) {
        die("Please upload a JPG, PNG or WEBP image.");
    }

    if ($_FILES["itemImage"]["size"] > 5 * 1024 * 1024) {
        die("Image must be smaller than 5 MB.");
    }

    $extension = image_type_to_extension($imageInfo[2], false);
    $fileName = bin2hex(random_bytes(16)) . "." . $extension;

    $destination = __DIR__ . "/uploads/" . $fileName;

    if (!move_uploaded_file($_FILES["itemImage"]["tmp_name"], $destination)) {
        die("Could not save the uploaded image.");
    }

    $imagePath = "uploads/" . $fileName;
}

// Save report
$sql = "INSERT INTO reports
(user_id, report_type, item_name, category, description, location,
item_date, contact_name, contact_info, item_image)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "isssssssss",
    $userId,
    $reportType,
    $itemName,
    $category,
    $description,
    $location,
    $itemDate,
    $contactName,
    $contactInfo,
    $imagePath
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?report=success");
exit;
} else {
    echo "Error: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>