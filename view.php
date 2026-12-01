<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    $record = false;
} else {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Travel Package</title>
</head>
<body>
    <h1>Travel Package Details</h1>

    <?php if (!$record): ?>
        <p>Record not found.</p>
        <p><a href="index.php">Back</a></p>
    <?php else: ?>
        <p><strong>ID:</strong> <?= e($record['id']) ?></p>
        <p><strong>Package Name:</strong> <?= e($record['package_name']) ?></p>
        <p><strong>Category:</strong> <?= e($record['category']) ?></p>
        <p><strong>Price:</strong> <?= number_format((float)$record['price'], 2) ?></p>
        <p><strong>Available Seats:</strong> <?= e($record['available_seats']) ?></p>
        <p><a href="index.php">Back</a></p>
    <?php endif; ?>
</body>
</html>
