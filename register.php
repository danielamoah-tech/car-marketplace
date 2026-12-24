<?php

require_once "config/database.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $role = $_POST["role"] ?? "";

    // Validate full name
    if ($full_name === "") {
        $errors[] = "Full name is required.";
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Validate phone
    if ($phone === "") {
        $errors[] = "Phone number is required.";
    }

    // Validate password
    if (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Only allow buyer or seller registration
    if (!in_array($role, ["buyer", "seller"], true)) {
        $errors[] = "Select a valid account type.";
    }

    if (empty($errors)) {

        try {

            // Check whether email already exists
            $check = $conn->prepare(
                "SELECT user_id FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $errors[] = "This email is already registered.";

            } else {

                // Securely hash password
                $password_hash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Save user
                $sql = "INSERT INTO users
                        (full_name, email, phone, password_hash, role)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $full_name,
                    $email,
                    $phone,
                    $password_hash,
                    $role
                ]);

                $success = "Registration successful! You can now log in.";

            }

        } catch (PDOException $e) {

            $errors[] = "Registration could not be completed.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | AutoMarket</title>

    <link rel="stylesheet" href="assests/css/style.css">
</head>

<body>

    <div class="auth-container">

        <div class="auth-box">

            <h1>Create Account</h1>

            <p>Join AutoMarket today.</p>

            <?php foreach ($errors as $error): ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php endforeach; ?>

            <?php if ($success): ?>

                <p class="success">
                    <?= htmlspecialchars($success) ?>
                </p>

                <a href="login.php">Proceed to Login</a>

            <?php else: ?>

                <form method="POST" action="">

                    <label>Full Name</label>

                    <input type="text"
                           name="full_name"
                           required>

                    <label>Email Address</label>

                    <input type="email"
                           name="email"
                           required>

                    <label>Phone Number</label>

                    <input type="tel"
                           name="phone"
                           required>

                    <label>Account Type</label>

                    <select name="role" required>
                        <option value="">Choose account type</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>

                    <label>Password</label>

                    <input type="password"
                           name="password"
                           minlength="8"
                           required>

                    <label>Confirm Password</label>

                    <input type="password"
                           name="confirm_password"
                           minlength="8"
                           required>

                    <button type="submit">
                        Create Account
                    </button>

                </form>

                <p>
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>