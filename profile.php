<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($full_name === "" || $email === "") {
        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        // Check whether another account uses this email
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $email, $user_id);
        mysqli_stmt_execute($check);

        $checkResult = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($checkResult) > 0) {
            $message = "This email is already registered.";
            $messageType = "error";

        } else {

            // Update profile
            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET full_name = ?, email = ? WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "ssi",
                $full_name,
                $email,
                $user_id
            );

            if (mysqli_stmt_execute($update)) {

                $_SESSION['user_name'] = $full_name;

                $message = "Profile updated successfully!";
                $messageType = "success";

            } else {
                $message = "Could not update profile. Please try again.";
                $messageType = "error";
            }

            mysqli_stmt_close($update);
        }

        mysqli_stmt_close($check);
    }
}

// Get current user information
$stmt = mysqli_prepare(
    $conn,
    "SELECT full_name, email FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$user) {
    die("User account not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Campus Lost & Found</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .profile-container {
            max-width: 650px;
            margin: 50px auto;
            padding: 25px;
        }

        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 12px #00000012;
        }

        .profile-card h1 {
            color: #07545a;
            margin-top: 0;
        }

        .profile-group {
            margin-bottom: 20px;
        }

        .profile-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .profile-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .profile-btn {
            background: #07545a;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        .profile-message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success {
            background: #e5f5eb;
            color: #168b68;
        }

        .error {
            background: #fdeaea;
            color: #c0392b;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #07545a;
        }
    </style>
</head>

<body>

<div class="profile-container">

    <div class="profile-card">

        <h1>My Profile</h1>

        <p>View and update your account information.</p>

        <?php if ($message !== ""): ?>
            <div class="profile-message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="profile.php">

            <div class="profile-group">
                <label for="full_name">Full Name</label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo htmlspecialchars($user['full_name']); ?>"
                    required
                >
            </div>

            <div class="profile-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                    required
                >
            </div>

            <button type="submit" class="profile-btn">
                Save Changes
            </button>

        </form>

        <a href="my_requests.php" class="back-link">
            ← Back to My Dashboard
        </a>

    </div>

</div>

</body>
</html>