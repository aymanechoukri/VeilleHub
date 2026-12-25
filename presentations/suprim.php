<?php
require '../config/database.php';
$id = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)trim($_POST['id']) ?? '';

    $stmt = $pdo->prepare('DELETE FROM presentations WHERE id = :id');
    $stmt->execute([
        ':id' => $id,
    ]);
    $_SESSION['success'] = 'Le sujet a été supprimme avec succès.';
    header('Location: index.php');
    exit;
}


?>