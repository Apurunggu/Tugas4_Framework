<?php
$authors = [
    ['id' => 1, 'name' => 'Author One', 'bio' => 'Bio of Author One'],
    ['id' => 2, 'name' => 'Author Two', 'bio' => 'Bio of Author Two'],
    ['id' => 3, 'name' => 'Author Three', 'bio' => 'Bio of Author Three'],
    ['id' => 4, 'name' => 'Author Four', 'bio' => 'Bio of Author Four'],
    ['id' => 5, 'name' => 'Author Five', 'bio' => 'Bio of Author Five'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authors List</title>
</head>
<body>
    <h1>Authors</h1>
    <ul>
        <?php foreach ($authors as $author): ?>
            <li>
                <strong><?php echo htmlspecialchars($author['name']); ?></strong>: <?php echo htmlspecialchars($author['bio']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>