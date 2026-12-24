<?php 
session_start();
require '../config/database.php';
$id = '';
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) trim($_POST['id']) ?? '';
    $stmt = $pdo->prepare('DELETE FROM sujets WHERE id = :id');
    $stmt->execute([':id' =>$id]);
    $_SESSION['success'] = 'Le sujet a été supprimer avec succès.';
    header('Location: index.php');
    exit;
}
?>