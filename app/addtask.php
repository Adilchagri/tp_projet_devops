<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['task']) && !empty(trim($_POST['task']))) {
        $task = $_POST['task'];

        try {
            $stmt = $pdo->prepare("INSERT INTO tasks (title) VALUES (?)");
            $stmt->execute([$task]);
            
            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            die("Erreur SQL : " . $e->getMessage());
        }
    } else {
        die("Le champ task est vide.");
    }
} else {
    die("Accès non autorisé.");
}
?>