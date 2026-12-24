<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | AutoMarket</title>

    <link rel="stylesheet" href="assests/css/style.css">
</head>

<body>

    <div class="auth-container">

        <div class="auth-box">

            <h1>Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>!</h1>

            <p>
                You are logged in as:
                <strong>
                    <?= htmlspecialchars($_SESSION["role"]) ?>
                </strong>
            </p>

            <?php if ($_SESSION["role"] === "seller"): ?>

                <h3>Seller Dashboard</h3>

                <p>You can manage your car advertisements here.</p>

            <?php elseif ($_SESSION["role"] === "buyer"): ?>

                <h3>Buyer Dashboard</h3>

                <p>You can explore vehicles and contact sellers.</p>

            <?php else: ?>

                <h3>Administrator Dashboard</h3>

                <p>Manage the AutoMarket platform.</p>

            <?php endif; ?>

            <a href="index.php">Return to Homepage</a>

            <form method="POST" action="logout.php">
                <button type="submit">Logout</button>
            </form>

        </div>

    </div>

</body>
</html>