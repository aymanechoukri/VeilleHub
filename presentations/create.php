<?php
require '../config/database.php';
$apprenants = $pdo->query('SELECT id, user_name FROM apprenants')->fetchAll();
$sujets = $pdo->query('SELECT id, titre FROM sujets')->fetchAll();
$error = [];
$apprenant = '';
$sujet = '';
$date = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $apprenant = trim($_POST['apprenant_id'] ?? '');
    $sujet = trim($_POST['sujet_id'] ?? '');
    $date = trim($_POST['date_presentation'] ?? '');

    if($apprenant === '') $error['apprenant_id'] = 'le apprenant est obligatoire';
    if($sujet === '') $error['sujet_id'] = 'le sujet est obligatoire';
    if($date === '') $error['date_presentation'] = 'le date est obligatoire';

    if(empty($error)) {
     try {  $stmt = $pdo->prepare('INSERT INTO presentations (apprenant_id, sujet_id, date_presentation) 
        VALUES(:apprenant_id, :sujet_id, :date_presentation)');
   
        $stmt->execute([
            ':apprenant_id' => (int)$apprenant,
            ':sujet_id' => (int)$sujet,
            ':date_presentation' => $date,
        ]);
        $_SESSION['success'] = 'Le presentation a été ajoute avec succès.';
        header('Location: index.php');
        exit;
    }catch(PDOexception $e){
      echo 'err' .$e->getMessage();
    }
    
    }
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if(!empty($error)): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($error as $message):?>
        <li><?=htmlspecialchars($message) ?></li>
        <?php endforeach;?>
    </ul>
</div>
<?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>
                    <?php foreach ($apprenants as $apprenant): ?>
                    <option value=<?=$apprenant['id']?>><?=htmlspecialchars($apprenant['user_name'])?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach ($sujets as $sujet): ?>
                    <option value=<?= $sujet['id']?>><?=htmlspecialchars($sujet['titre'])?>></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
