<?php 
require '../config/database.php';
$stmt = $pdo->prepare('SELECT user_name, email, classe FROM apprenants WHERE id = :id');
$stmt->execute([':id' => $_GET['id']]);
$id = (int) $_GET['id'];
$apprenat = $stmt->fetch();
$error = [];
$fUllName = '';
$email = '';
$classe = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fUllName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $classe = trim($_POST['classe'] ?? '');

    if($fUllName === '') $error['fullName'] = 'le nom est obligatoire.';
    if($email === '') $error['email'] = 'le email est obligatoire.';
    if($classe === '') $error['classe'] = 'le classe est obligatoire.';

    if(empty($error)) {
        $stmt2 = $pdo->prepare('UPDATE apprenants 
        SET user_name = :fullName, email = :email, classe = :classe  where id = :id');
        $stmt2->execute([':fullName' => $fUllName, ':email' => $email, ':classe' => $classe , ':id' => $id ]);
        $_SESSION['success'] = 'Le apprenant a été modifié avec succès.';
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
    <title>Modifier un apprenant · VeilleHub</title>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div class="form-row">
            <div>
                <label for="fullName">Full Name</label>
            <input type="text" id="fullName" name="fullName" value=<?=$apprenat['user_name']?>>
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value=<?=$apprenat['email']?>>
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value=<?=$apprenat['classe']?>>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
