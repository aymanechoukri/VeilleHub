<?php
require '../config/database.php';
$stmt = $pdo->query('SELECT presentations.id, presentations.date_presentation, presentations.note, presentations.feedback,
apprenants.user_name, sujets.titre FROM presentations
INNER JOIN sujets ON presentations.sujet_id = sujets.id 
INNER JOIN apprenants ON apprenants.id = presentations.apprenant_id');
$presentations = $stmt->fetchAll();

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($presentations as $presentation): ?>
            <tr>
                <td><?=htmlspecialchars($presentation['date_presentation'])?></td>
                <td><?=htmlspecialchars($presentation['user_name'])?></td>
                <td><?=htmlspecialchars($presentation['titre'])?></td>
                <td><span class="badge badge-green"><?= $presentation['note']? htmlspecialchars($presentation['note'] . '/20'):'Pas encore notée' ?></span></td>
                <td><?=$presentation['feedback'] ? htmlspecialchars($presentation['feedback']) :'Pas encore feedback'?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?=$presentation['id']?>">Noter</a>
                    <form method="post" action="suprim.php">
                        <input type="hidden" name="id" value=<?=$presentation['id']?>>
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>