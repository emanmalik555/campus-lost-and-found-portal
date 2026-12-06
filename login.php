<?php
session_start();
require_once "db.php";

$message = "";

if (isset($_GET["registered"])) {
    $message = "Account created successfully! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, full_name, email, password, role
         FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["user_role"] = $user["role"];

        header("Location: index.php");
        exit;

    } else {
        $message = "Incorrect email or password.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #eef4f0;
    font-family: Arial, sans-serif;
    padding: 20px;
}

.login-box {
    background: white;
    width: 100%;
    max-width: 420px;
    padding: 35px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.08);
}

h2 {
    color: #07545a;
    text-align: center;
}

p {
    text-align: center;
    color: #647782;
}

label {
    display: block;
    margin: 16px 0 7px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ccd8d8;
    border-radius: 8px;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 22px;
    background: #07545a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

.message {
    background: #e5f6ed;
    color: #126b45;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.error {
    background: #fff0ee;
    color: #b42318;
}

a {
    color: #07545a;
    font-weight: bold;
}
</style>
</head>

<body>
<div class="login-box">

    <h2>Student Login</h2>
    <p>Welcome to NFC-IET Campus Lost & Found</p>

    <?php if ($message !== ""): ?>
        <div class="message <?php echo isset($_GET['registered']) ? '' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</div>
</body>
</html>