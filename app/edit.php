<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch();

    if (!$task) {
        die("Tâche introuvable.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_title = $_POST['title'];
    $id = $_POST['id'];

    if (!empty(trim($new_title))) {
        $update = $pdo->prepare("UPDATE tasks SET title = ? WHERE id = ?");
        $update->execute([$new_title, $id]);
        
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <title>Modifier la tâche</title>
</head>
<body>
    <div class="container">
        <h2>Modifier la tâche</h2>
        
        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $task['id'] ?>">
            
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required autofocus>
            
            <div style="margin-top: 15px;">
                <button type="submit">Enregistrer</button>
                <a href="index.php" style="color: gray; text-decoration: none; margin-left: 10px;">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>