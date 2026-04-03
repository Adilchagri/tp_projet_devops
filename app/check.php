<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cette requête SQL "inverse" la valeur de is_done (1-0 = 1, 1-1 = 0)
    $stmt = $pdo->prepare("UPDATE tasks SET is_done = 1 - is_done WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit();
?>