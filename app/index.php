<?php include 'db.php' ; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h2>Ma To-Do List</h2>
        <form action="addtask.php" method=POST>
            <input type="text" name="task" placeholder="Nouvelle tache ..." required>
            <button type="submit">Ajouter</button>
        </form>
    </div>

    <ul>
    <?php
    $stmt = $pdo->query("SELECT * FROM tasks ORDER BY is_done ASC, created_at DESC");
    while ($row = $stmt->fetch()) {
        $date = date('H:i', strtotime($row['created_at']));
        $class = $row['is_done']?'task-item done ': 'task-item';        
        echo "<li>";
        echo "<span $class><strong>[$date]</strong> " . htmlspecialchars($row['title']) . "</span>";
        
        echo "<div>";
        echo "<a href='edit.php?id=" . $row['id'] . "' class='edit-btn'>✏️</a> ";
        echo "<a href='check.php?id=" . $row['id'] . "' class='check-btn'>✔️</a> ";
        echo "<a href='delete.php?id=" . $row['id'] . "' class='del-btn'>x</a>";
        echo "</div>";
        echo "</li>";
    }
    ?>
</ul>
    </ul>
</body>
</html>
