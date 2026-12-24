<?php

session_start();

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];

        header("Location: dashboard.php");
        exit;

    } else {

        $error = "Incorrect email or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | AutoMarket</title>

    <link rel="stylesheet" href="assests/css/style.css">
</head>

<body>

    <div class="auth-container">

        <div class="auth-box">

            <h1>Welcome Back</h1>

            <p>Login to your AutoMarket account.</p>

            <?php if ($error): ?>

                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <form method="POST">

                <label>Email Address</label>

                <input type="email"
                       name="email"
                       required>

                <label>Password</label>

                <input type="password"
                       name="password"
                       required>

                <button type="submit">
                    Login
                </button>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </div>

    </div>

</body>
</html>