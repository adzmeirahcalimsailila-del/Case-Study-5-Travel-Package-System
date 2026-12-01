<?php
require_once 'config.php';

$errors = [];
$id = 0;
$record = false;
$package_name = '';
$category = '';
$price = '';
$available_seats = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $record = false;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();
    }

    if ($record) {
        $package_name = trim($_POST['package_name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $available_seats = trim($_POST['available_seats'] ?? '');

        if ($package_name === '') {
            $errors[] = 'Package name is required.';
        } elseif (strlen($package_name) > 100) {
            $errors[] = 'Package name must not exceed 100 characters.';
        }

        if ($category === '') {
            $errors[] = 'Category is required.';
        } elseif (strlen($category) > 50) {
            $errors[] = 'Category must not exceed 50 characters.';
        }

        if ($price === '') {
            $errors[] = 'Price is required.';
        } elseif (!preg_match('/^\d+(?:\.\d{1,2})?$/', $price)) {
            $errors[] = 'Price must be a number greater than or equal to zero with at most two decimal places.';
        }

        if ($available_seats === '') {
            $errors[] = 'Available seats is required.';
        } elseif (!preg_match('/^\d+$/', $available_seats) || filter_var($available_seats, FILTER_VALIDATE_INT) === false) {
            $errors[] = 'Available seats must be a whole number greater than or equal to zero.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                "UPDATE packages
                 SET package_name = :package_name,
                     category = :category,
                     price = :price,
                     available_seats = :available_seats
                 WHERE id = :id"
            );
            $stmt->execute([
                ':package_name' => $package_name,
                ':category' => $category,
                ':price' => $price,
                ':available_seats' => $available_seats,
                ':id' => $id
            ]);

            header('Location: index.php');
            exit;
        }
    }
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();

        if ($record) {
            $package_name = $record['package_name'];
            $category = $record['category'];
            $price = $record['price'];
            $available_seats = $record['available_seats'];
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Travel Package</title>
</head>
<body>
    <h1>Edit Travel Package</h1>

    <?php if (!$record): ?>
        <p>Record not found.</p>
        <p><a href="index.php">Back</a></p>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="edit.php">
            <input type="hidden" name="id" value="<?= e($id) ?>">

            <p>
                <label for="package_name">Package Name:</label><br>
                <input type="text" id="package_name" name="package_name" maxlength="100"
                       value="<?= e($package_name) ?>" required>
            </p>

            <p>
                <label for="category">Category:</label><br>
                <input type="text" id="category" name="category" maxlength="50"
                       value="<?= e($category) ?>" required>
            </p>

            <p>
                <label for="price">Price:</label><br>
                <input type="number" id="price" name="price" min="0" step="0.01"
                       value="<?= e($price) ?>" required>
            </p>

            <p>
                <label for="available_seats">Available Seats:</label><br>
                <input type="number" id="available_seats" name="available_seats" min="0" step="1"
                       value="<?= e($available_seats) ?>" required>
            </p>

            <button type="submit">Update Package</button>
        </form>

        <p><a href="index.php">Back</a></p>
    <?php endif; ?>
</body>
</html>
