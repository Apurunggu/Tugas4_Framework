<?php
$genres = [
    ['id' => 1, 'name' => 'Fiction'],
    ['id' => 2, 'name' => 'Non-Fiction'],
    ['id' => 3, 'name' => 'Science Fiction'],
    ['id' => 4, 'name' => 'Fantasy'],
    ['id' => 5, 'name' => 'Biography'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genres</title>
</head>
<body>
    <h1>Genres</h1>
    <ul>
        <?php foreach ($genres as $genre): ?>
            <li><?php echo htmlspecialchars($genre['name']); ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>