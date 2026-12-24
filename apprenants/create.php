<?php 
session_start();
require '../config/database.php';
$error = [];
$fUllName = '';
$email = '';
$classe = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$fullName = trim($_POST['fullName'] ?? '');
$email = trim($_POST['email'] ?? '');
$classe = trim($_POST['classe'] ?? '');

    if($fullName === '') $error['fullName'] = 'le nom est obligatoire.';
    if($email === '') $error['email'] = 'le email est obligatoire.';
    if($classe === '') $error['classe'] = 'le classe est obligatoire.';

    $stmt = $pdo->prepare('SELECT email FROM apprenants WHERE email = :emaill');
    $stmt->execute([':emaill' => $email]);
    $result =  $stmt->fetch();

    if($result) {
        $error['err'] = 'Cette adresse e-mail est déjà utilisée.';
    }elseif(empty($error)) {
            $stmt = $pdo->prepare('INSERT INTO apprenants (user_name, email, classe)
            VALUES (:fullName, :email, :classe)');
            $stmt->execute([':fullName' => $fullName, ':email' => $email, ':classe' => $classe]);
            $_SESSION['success'] = 'Le apprenant a été ajoute avec succès.';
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
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(!empty($error)): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach ($error as $message): ?>
        <li><?=htmlspecialchars($message) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">

            <div>
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
