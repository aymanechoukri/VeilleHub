<?php 
require '../config/database.php';
$id = $_GET['id'];
$stmt = $pdo->prepare('SELECT presentations.id, presentations.date_presentation, presentations.note, presentations.feedback,
apprenants.user_name, sujets.titre FROM presentations
INNER JOIN sujets ON presentations.sujet_id = sujets.id 
INNER JOIN apprenants ON apprenants.id = presentations.apprenant_id WHERE presentations.id = :id ');
$stmt->execute([
    ':id' => $id
]);
$presentation = $stmt->fetch();

$error = [];
$note = '';
$feedback = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['note'] ?? '');
    $feedback = trim($_POST['feedback'] ?? '');

    if($note === '') $error['note'] = 'le note est obligatoire';
    if($feedback === '') $error['feedback'] = 'le feedback est obligatoire';

    if(empty($error)) {
        $stmt = $pdo->prepare('UPDATE presentations SET
        note = :note, feedback = :feedback WHERE id = :id');
        $stmt->execute([
            ':id' => $id,
            ':note' => $note,
            ':feedback' => $feedback
        ]);
        $_SESSION['success'] = 'Le presentation a été modifié avec succès.';
        header('Location: index.php');
        exit;    
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if (!empty($error)):?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach ($error as $message): ?>
        <li><?=htmlspecialchars($message)?></li>
        <?php endforeach;?>
    </ul>
</div>
<?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="2">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?=htmlspecialchars($presentation['user_name'])?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?=htmlspecialchars($presentation['titre'])?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?=htmlspecialchars($presentation['date_presentation'])?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
