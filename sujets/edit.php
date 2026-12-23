<?php
session_start();
require '../config/database.php';

$stmt = $pdo->prepare('SELECT sujets.id, sujets.titre, sujets.categorie, sujets.difficulte, sujets.description, formateurs.user_name, sujets.formateur_id FROM sujets
INNER JOIN formateurs ON formateurs.id = sujets.formateur_id WHERE sujets.id = :id');
$stmt->execute([':id' => $_GET['id']]);
$sujet = $stmt->fetch();
$formateurs = $pdo->query('SELECT formateurs.id, formateurs.user_name FROM formateurs')->fetchAll();

$err = [];
$titre = '';
$categorie = '';
$difficulte = '';
$formateur_id = '';
$description = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $difficulte = trim($_POST['difficulte'] ?? '');
    $formateur_id = trim($_POST['formateur_id'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if($titre === '') $err['titre'] = 'le titre est obligatoire.';
    if($categorie === '') $err['categorie'] = 'le categorie est obligatoire.';
    if($difficulte === '') $err['difficulte'] = 'le difficulte est obligatoire.';
    if($formateur_id === '') $err['formateur_id'] = 'Veuillez sélectionner un formateur.';

    if(count($err) === 0) {
        $stmt2 = $pdo->prepare('UPDATE sujets 
        SET sujets.titre = :titre, sujets.categorie = :categorie, sujets.difficulte = :difficulte, sujets.description = :description, sujets.formateur_id = :formateur_id
        WHERE sujets.id = :id');
        $stmt2->execute([':id' => $_GET['id'], ':titre' => $titre, ':categorie' => $categorie, ':difficulte' => $difficulte, ':description' => $description, ':formateur_id' => $formateur_id]);
        $_SESSION['success'] = 'Le sujet a été modifié avec succès.';
        header('Location: index.php');
        exit;
    }}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(!empty($err)): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach ($err as $message): ?>
        <li><?=htmlspecialchars($message)?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value=<?=htmlspecialchars($sujet['titre']) ?>>
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                  <option value="front" <?= $sujet['categorie'] === 'front' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back" <?= $sujet['categorie'] === 'back' ? 'selected' : '' ?>>Backend</option>
                    <option value="bdd" <?= $sujet['categorie'] === 'bdd' ? 'selected' : '' ?>>Base de données</option>
                    <option value="outils" <?= $sujet['categorie'] === 'outils' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft_skills" <?= $sujet['categorie'] === 'soft_skills' ? 'selected' : '' ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1"<?=(int)$sujet['difficulte'] === 1 ? 'selected' : '' ?>>Facile</option>
                    <option value="2"<?=(int)$sujet['difficulte'] === 2 ? 'selected' : '' ?>>Moyen</option>
                    <option value="3"<?=(int)$sujet['difficulte'] === 3 ? 'selected' : '' ?>>Difaccile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <?php foreach ($formateurs as $formateur): ?>
                <option value="<?= (int)$formateur['id'] ?>"
                    <?= (int)$sujet['formateur_id'] === (int)$formateur['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($formateur['user_name']) ?>
                </option>  
                <?php endforeach; ?>         
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?=htmlspecialchars($sujet['description'])?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
