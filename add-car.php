<?php

session_start();

require_once "config/database.php";

// Only logged-in sellers can advertise cars
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "seller"
) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$errors = [];
$success = "";

// Load available brands and categories
$brands = $conn->query(
    "SELECT brand_id, brand_name FROM brands ORDER BY brand_name"
)->fetchAll();

$categories = $conn->query(
    "SELECT category_id, category_name FROM categories ORDER BY category_name"
)->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $brand_id = filter_input(INPUT_POST, "brand_id", FILTER_VALIDATE_INT);
    $category_id = filter_input(INPUT_POST, "category_id", FILTER_VALIDATE_INT);

    $model = trim($_POST["model"] ?? "");
    $year = filter_input(INPUT_POST, "manufacture_year", FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);
    $mileage = filter_input(INPUT_POST, "mileage", FILTER_VALIDATE_INT);

    $fuel_type = trim($_POST["fuel_type"] ?? "");
    $transmission = trim($_POST["transmission"] ?? "");
    $vehicle_condition = trim($_POST["vehicle_condition"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $description = trim($_POST["description"] ?? "");

    // CSRF validation
    if (
        !hash_equals(
            $_SESSION["csrf_token"],
            $_POST["csrf_token"] ?? ""
        )
    ) {
        $errors[] = "Invalid form submission. Refresh and try again.";
    }

    if (!$brand_id || !$category_id) {
        $errors[] = "Please select a brand and category.";
    }

    if ($model === "") {
        $errors[] = "Car model is required.";
    }

    if (!$year || $year < 1900 || $year > (int)date("Y") + 1) {
        $errors[] = "Enter a valid manufacture year.";
    }

    if ($price === false || $price <= 0) {
        $errors[] = "Enter a valid car price.";
    }

    if ($mileage === false || $mileage < 0) {
        $errors[] = "Enter a valid mileage.";
    }

    if ($fuel_type === "" || $transmission === "" ||
        $vehicle_condition === "" || $location === "") {
        $errors[] = "Please complete all vehicle details.";
    }

    if ($description === "") {
        $errors[] = "Please provide a car description.";
    }

    // Save advertisement
    if (empty($errors)) {

        try {

            $sql = "INSERT INTO cars
                    (
                        seller_id,
                        brand_id,
                        category_id,
                        model,
                        manufacture_year,
                        price,
                        mileage,
                        fuel_type,
                        transmission,
                        vehicle_condition,
                        location,
                        description
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $_SESSION["user_id"],
                $brand_id,
                $category_id,
                $model,
                $year,
                $price,
                $mileage,
                $fuel_type,
                $transmission,
                $vehicle_condition,
                $location,
                $description
            ]);
            // Get the ID of the newly added car
                 $car_id = $conn->lastInsertId();

                // Process uploaded car images
                if (!empty($_FILES["car_images"]["name"][0])) {

                    $upload_dir = __DIR__ . "/uploads/";

                    foreach ($_FILES["car_images"]["tmp_name"] as $key => $tmp_name) {

                        if ($_FILES["car_images"]["error"][$key] !== UPLOAD_ERR_OK) {
                            continue;
                        }

                        if (!is_uploaded_file($tmp_name)) {
                            continue;
                        }

                        // Check the actual image type
                        $image_info = getimagesize($tmp_name);

                        if ($image_info === false) {
                            continue;
                        }

                        $allowed_types = [
                            "image/jpeg" => "jpg",
                            "image/png" => "png",
                            "image/webp" => "webp"
                        ];

                        $mime_type = $image_info["mime"];

                        if (!isset($allowed_types[$mime_type])) {
                            continue;
                        }

                        // Generate a unique filename
                        $extension = $allowed_types[$mime_type];
                        $filename = bin2hex(random_bytes(16)) . "." . $extension;

                        $destination = $upload_dir . $filename;

                        if (move_uploaded_file($tmp_name, $destination)) {

                            $image_path = "uploads/" . $filename;

                            $image_stmt = $conn->prepare(
                                "INSERT INTO car_images (car_id, image_path)
                                VALUES (?, ?)"
                            );

                            $image_stmt->execute([
                                $car_id,
                                $image_path
                            ]);
                        }
                    }
                }

            

            $success = "Your car advertisement was submitted successfully!";

            // Generate a fresh token
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

        } catch (PDOException $e) {

            $errors[] = "Unable to save the advertisement. Check your database columns and constraints.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Advertise Your Car | AutoMarket</title>

    <link rel="stylesheet" href="assests/css/style.css">

</head>

<body>

    <div class="auth-container">

        <div class="auth-box car-form-box">

            <h1>Advertise Your Car</h1>

            <p>Enter your vehicle details below.</p>

            <?php foreach ($errors as $error): ?>

                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endforeach; ?>

            <?php if ($success): ?>

                <p class="success">
                    <?= htmlspecialchars($success) ?>
                </p>

                <a href="add-car.php">Advertise another car</a>

            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
                >

                <label>Car Brand</label>

                <select name="brand_id" required>

                    <option value="">Select brand</option>

                    <?php foreach ($brands as $brand): ?>

                        <option value="<?= $brand["brand_id"] ?>">
                            <?= htmlspecialchars($brand["brand_name"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <label>Car Category</label>

                <select name="category_id" required>

                    <option value="">Select category</option>

                    <?php foreach ($categories as $category): ?>

                        <option value="<?= $category["category_id"] ?>">
                            <?= htmlspecialchars($category["category_name"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <label>Car Model</label>

                <input
                    type="text"
                    name="model"
                    placeholder="e.g. Camry"
                    required
                >

                <label>Manufacture Year</label>

                <input
                    type="number"
                    name="manufacture_year"
                    min="1900"
                    max="<?= date("Y") + 1 ?>"
                    required
                >

                <label>Price (GH₵)</label>

                <input
                    type="number"
                    name="price"
                    min="0.01"
                    step="0.01"
                    placeholder="e.g. 150000"
                    required
                >

                <label>Mileage (KM)</label>

                <input
                    type="number"
                    name="mileage"
                    min="0"
                    placeholder="e.g. 45000"
                    required
                >

                <label>Fuel Type</label>

                <select name="fuel_type" required>
                    <option value="">Select fuel type</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Hybrid">Hybrid</option>
                    <option value="Electric">Electric</option>
                </select>

                <label>Transmission</label>

                <select name="transmission" required>
                    <option value="">Select transmission</option>
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                </select>

                <label>Vehicle Condition</label>

                <select name="vehicle_condition" required>
                    <option value="">Select condition</option>
                    <option value="Brand New">Brand New</option>
                    <option value="Foreign Used">Foreign Used</option>
                    <option value="Locally Used">Locally Used</option>
                </select>

                <label>Location</label>

                <input
                    type="text"
                    name="location"
                    placeholder="e.g. Accra, Ghana"
                    required
                >

                <label>Vehicle Description</label>

                <textarea
                    name="description"
                    rows="5"
                    placeholder="Describe the car..."
                    required
                ></textarea>
                
                <div class="form-group">

                    <label for="car_images">Upload Car Images</label>

                 <input

                     type="file"

                    name="car_images[]"

                    id="car_images"

                    accept="image/jpeg,image/png,image/webp"

                     multiple

                     required

                 >

                 <small>You can select multiple images of your car.</small>

                </div>
                
                <button type="submit">
                    Submit Advertisement
                </button>

            </form>

        </div>

    </div>

</body>

</html>