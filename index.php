<?php
session_start();

// Initialiser la liste des clients
if (!isset($_SESSION['clients'])) {
    $_SESSION['clients'] = [];
}

$errors = [];
$success = '';

// Gestion de la suppression
if (isset($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    if (isset($_SESSION['clients'][$index])) {
        unset($_SESSION['clients'][$index]);
        $_SESSION['clients'] = array_values($_SESSION['clients']); // réindexe le tableau
        $success = "Client supprimé avec succès !";
    }
}

// Gestion de l'ajout
$nom = $email = $adresse = $telephone = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if (empty($nom)) $errors[] = "Le nom est obligatoire.";
    if (empty($email)) $errors[] = "L'email est obligatoire.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'email n'est pas valide.";
    if (empty($adresse)) $errors[] = "L'adresse est obligatoire.";
    if (empty($telephone)) $errors[] = "Le téléphone est obligatoire.";
    if (!empty($telephone) && !preg_match("/^[0-9]{10}$/", $telephone)) $errors[] = "Le téléphone doit contenir 10 chiffres.";

    if (empty($errors)) {
        $_SESSION['clients'][] = [
            'nom' => $nom,
            'email' => $email,
            'adresse' => $adresse,
            'telephone' => $telephone
        ];
        $success = "Client ajouté avec succès !";
        $nom = $email = $adresse = $telephone = '';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ajout des clients</title>
     <link rel="shortcut icon" href="user-286.png" type="image/png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      
</head>
<body>
<div class="container my-5">
    <h1>Liste des clients</h1>
    <a href="create.php" class="btn btn-primary mb-3" role="button">Nouveau client</a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $err) echo $err . "<br>"; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    

    <!-- Tableau des clients -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['clients'] as $index => $client): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($client['nom']) ?></td>
                <td><?= htmlspecialchars($client['email']) ?></td>
                <td><?= htmlspecialchars($client['adresse']) ?></td>
                <td><?= htmlspecialchars($client['telephone']) ?></td>
                <td>
                    <a href="?delete=<?= $index ?>" class="btn btn-sm btn-danger"
                       onclick=>Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
