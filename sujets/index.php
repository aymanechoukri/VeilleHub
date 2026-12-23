<?php 
session_start();
require '../config/database.php';
$sujets = $pdo->query('SELECT sujets.id, sujets.titre, sujets.categorie, sujets.difficulte, formateurs.user_name FROM sujets
INNER JOIN formateurs ON formateurs.id = sujets.formateur_id')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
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
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Message d'erreur -->
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sujets as $sujet):?>
            <?php 
            $Difficulte = '';
            if ($sujet['difficulte'] === 1) {
                $Difficulte = 'Facile';
            }elseif ($sujet['difficulte'] === 2) {
                $Difficulte = 'Moyen';
            }elseif ($sujet['difficulte'] === 3) {
                $Difficulte = 'Difficile';
            }
             ?>
            <tr>
                <td><?= htmlspecialchars($sujet['titre'])?></td>
                <td><span class="badge"><?= htmlspecialchars($sujet['categorie'])?></span></td>
                <td><span class="badge badge-green"><?= htmlspecialchars($Difficulte)?></span></td>
                <td><?= htmlspecialchars($sujet['user_name'])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?=$sujet['id'] ?>">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="1">
                        <button class="btn btn-danger btn-sm" type="submit"><a href="../sujets/suprim.php?id=<?=$sujet['id'] ?>">Supprimer</a></button>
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
