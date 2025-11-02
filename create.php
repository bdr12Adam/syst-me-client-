<?php
session_start();

// Initialise le tableau clients si inexistant
if (!isset($_SESSION['clients'])) {
    $_SESSION['clients'] = [];
}

$nom = $email = $adresse = $telephone = '';
$errors = [];
$success = '';

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    // Validation
    if (empty($nom)) $errors[] = "Le nom est obligatoire.";
    if (empty($email)) $errors[] = "L'email est obligatoire.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'email n'est pas valide.";
    if (empty($adresse)) $errors[] = "L'adresse est obligatoire.";
    if (empty($telephone)) $errors[] = "Le téléphone est obligatoire.";
    if (!empty($telephone) && !preg_match("/^[0-9]{10}$/", $telephone)) $errors[] = "Le téléphone doit contenir 10 chiffres.";

    // Si pas d'erreurs → ajoute au tableau session
    if (empty($errors)) {
        $_SESSION['clients'][] = [
            'nom' => $nom,
            'email' => $email,
            'adresse' => $adresse,
            'telephone' => $telephone
        ];
        $success = "Client ajouté avec succès !";

        // Réinitialiser les champs
        $nom = $email = $adresse = $telephone = '';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="/images/user-img.png?v=2" type="image/png" />
</head>
<body>
<div class="container my-5">
    <h1>Ajouter un nouveau client</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err) echo $err . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">
     <div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" placeholder="Ex:adam bdr" required>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Ex: adam@example.com" required>
</div>

<div class="mb-3">
    <label for="adresse" class="form-label">Adresse</label>
    <input type="text" class="form-control" id="adresse" name="adresse" value="<?php echo htmlspecialchars($adresse); ?>" placeholder="Ex: 12 rue de sebta, 75000 mohamedia" required>
</div>

<div class="mb-3">
    <label for="telephone" class="form-label">Téléphone</label>
    <input type="text" class="form-control" id="telephone" name="telephone" value="<?php echo htmlspecialchars($telephone); ?>" placeholder="Ex: 0601020304" required>
</div>

<div class="d-flex justify-content-between">
    <button type="submit" class="btn btn-success">💾 Enregistrer</button>
    <a href="index.php" class="btn btn-secondary">❌ Annuler</a>
</div>

    </form>
</div>
</body>
</html>
