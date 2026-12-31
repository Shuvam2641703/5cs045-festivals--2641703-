<?php
require "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)');
    $stmt->execute([$_POST['festival_name'], $_POST['days'], $_POST['city_id'] ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM exam_festivals ORDER BY festival_name');
$Festivals = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Festivals</title>
    
</head>
<body>
    <h1>Festivals</h1>

    <form method="post">
        <label>Festivals: <input type="text" name="festival_name" required></label>
        <label>Days: <input type="number" name="days" required></label>
        <label>City_id: <input type="number" name="city_id" required></label>
        <button type="submit">Add</button>
    </form>
<div class="cards">
        <?php foreach ($Festivals as $festival): ?>
            <div class="card">
                <p>Festivals: <?= htmlspecialchars($festival['festival_name']) ?></p>
                <p>Days: <?= htmlspecialchars($festival['days']) ?></p>
                <p>City_id: <?= htmlspecialchars($festival['city_id']) ?></p>
                <a href="edit.php?id=<?= htmlspecialchars($festival['festival_name']) ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="festival_name" value="<?= htmlspecialchars($festival['festival_name']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>