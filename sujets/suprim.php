<?php 
session_start();
require '../config/database.php';
$stmt = $pdo->prepare('DELETE FROM sujets WHERE id = :id');
$stmt->execute([':id' => $_GET['id']]);
$_SESSION['success'] = 'Le sujet a été supprimer avec succès.';
header('Location: index.php');
exit;
?>