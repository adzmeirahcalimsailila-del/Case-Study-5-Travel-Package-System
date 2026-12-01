<?php
require_once 'config.php';

$id = 0;
$record = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch();

        if ($record) {
            $stmt = $pdo->prepare("DELETE FROM packages WHERE id = :id");
            $stmt->execute([':id' => $id]);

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
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Travel Package</title>
</head>
<body>
    <h1>Delete Travel Package</h1>

    <?php if (!$record): ?>
        <p>Record not found.</p>
        <p><a href="index.php">Back</a></p>
    <?php else: ?>
        <p>Are you sure you want to delete this package?</p>
        <p><strong>Package Name:</strong> <?= e($record['package_name']) ?></p>
        <p><strong>Category:</strong> <?= e($record['category']) ?></p>

        <form method="POST" action="delete.php">
            <input type="hidden" name="id" value="<?= e($record['id']) ?>">
            <button type="submit">Confirm Delete</button>
        </form>

        <p><a href="index.php">Cancel</a></p>
    <?php endif; ?>
</body>
</html>
