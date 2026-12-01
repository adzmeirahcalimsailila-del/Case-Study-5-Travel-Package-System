
<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM packages ORDER BY id DESC");
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Package Information System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4efff;
            margin: 0;
            padding: 40px 20px;
            color: #302344;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(75, 40, 120, 0.12);
        }

        h1 {
            color: #54258a;
            text-align: center;
            margin-bottom: 25px;
        }

        .add-btn {
            display: inline-block;
            background: #7136a8;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .add-btn:hover {
            background: #54258a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
        }

        th {
            background: #663399;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #e5d9f5;
        }

        tr:nth-child(even) {
            background: #f8f4ff;
        }

        tr:hover {
            background: #eee3ff;
        }

        td a {
            color: #7136a8;
            text-decoration: none;
            font-weight: bold;
        }

        td a:hover {
            color: #3e1769;
            text-decoration: underline;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #755c8d;
        }

        @media (max-width: 700px) {
            .container {
                padding: 15px;
                overflow-x: auto;
            }

            table {
                min-width: 650px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Travel Package Information System</h1>

    <a href="create.php" class="add-btn">+ Add New Package</a>

    <?php if (count($records) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Package Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Available Seats</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['package_name']) ?></td>
                        <td><?= e($record['category']) ?></td>
                        <td>₱<?= number_format((float)$record['price'], 2) ?></td>
                        <td><?= e($record['available_seats']) ?></td>
                        <td>
                            <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="empty">No records found.</p>
    <?php endif; ?>
</div>

</body>
</html>
