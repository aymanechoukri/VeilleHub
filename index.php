<?php
require './config/database.php';
$apprenants = $pdo->query('SELECT COUNT(*) FROM apprenants')->fetchColumn();
$sujets = $pdo->query('SELECT COUNT(*) FROM sujets')->fetchColumn();
$presentations = $pdo->query('SELECT COUNT(*) FROM presentations')->fetchColumn();
$note = $pdo->query('SELECT COALESCE(ROUND(AVG(note), 2),0) FROM presentations')->fetchColumn();

$moyen_note_par_sujet = $pdo->query('SELECT sujets.titre, ROUND(AVG(presentations.note), 2) AS moyen_note FROM sujets 
INNER JOIN presentations ON presentations.sujet_id = sujets.id GROUP BY sujets.titre, sujets.id ORDER BY moyen_note DESC
LIMIT 3')->fetchAll();
$top_apprenant = $pdo->query('SELECT apprenants.user_name, presentations.note FROM apprenants
INNER JOIN presentations ON presentations.apprenant_id = apprenants.id ORDER BY note DESC LIMIT 3')->fetchAll();
$total_categorie = $pdo->query('SELECT sujets.categorie, COUNT(presentations.id) AS total FROM sujets
INNER JOIN presentations ON presentations.sujet_id = sujets.id GROUP BY categorie')->fetchAll();
$sujets_pas = $pdo->query("SELECT sujets.* FROM sujets LEFT JOIN presentations
ON sujets.id = presentations.sujet_id WHERE presentations.id IS NULL")->fetchAll();
$apprenants_pas = $pdo->query("SELECT apprenants.* FROM apprenants LEFT JOIN presentations
ON apprenants.id = presentations.apprenant_id WHERE presentations.id IS NULL")->fetchAll();
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.php">Statistiques</a>
            <a href="sujets/index.php">Sujets</a>
            <a href="apprenants/index.php">Apprenants</a>
            <a href="presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?=htmlspecialchars($apprenants)?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=htmlspecialchars($sujets)?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=htmlspecialchars($presentations)?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=htmlspecialchars($note)?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach ($moyen_note_par_sujet as $affich): ?>
            <li><span><?=htmlspecialchars($affich['titre'])?></span><strong><?=htmlspecialchars($affich['moyen_note'])?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach ($top_apprenant as $affich): ?>
            <li><span><?=htmlspecialchars($affich['user_name'])?></span><strong><?=htmlspecialchars($affich['note'])?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach ($total_categorie as $affich): ?>
            <li><span><?=htmlspecialchars($affich['categorie'])?></span><strong><?=htmlspecialchars($affich['total'])?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach ($sujets_pas as $sujet): ?>
            <li><?= htmlspecialchars($sujet['titre']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
           <?php foreach ($apprenants_pas as $apprenant): ?>
           <p><?= htmlspecialchars($apprenant['user_name']) ?></p>
           <?php endforeach; ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
