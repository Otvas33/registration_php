<?php
$errors = [];
// Vérification si le formulaire a été soumis//
// je declare un tableau d'erreurs vide pour stocker les erreurs de validation

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données du formulaire
    $name = trim(htmlspecialchars($_POST['name']) ?? '');
$email = trim(htmlspecialchars($_POST['email']) ?? '');
$password = trim(htmlspecialchars($_POST['password']) ?? '');
$confirm_password = trim(htmlspecialchars($_POST['confirm_password']) ?? '');

// Validation des champs
// On vérifie que l'utilisateur a bien rempli le formulaire correctement.

if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
    // Si l'un des champs est vide, on ajoute un message d'erreur
    $errors[] = "Tous les champs sont requis.";
} elseif (strlen($name) < 3) {
    // Si le nom est trop court (moins de 3 caractères), on ajoute un message d'erreur
    $errors[] = "Le nom doit contenir au moins 3 caractères.";
} elseif (strlen($name) > 50) {
    // Si le nom est trop long (plus de 50 caractères), on ajoute un message d'erreur
    $errors[] = "Le nom ne doit pas dépasser 50 caractères.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // Si l'email n'est pas dans un format valide (par exemple : test@example.com), on ajoute une erreur
    $errors[] = "Adresse email invalide.";
} elseif ($password !== $confirm_password) {
    // Si les deux mots de passe ne sont pas identiques, on ajoute une erreur
    $errors[] = "Les mots de passe ne correspondent pas.";
} else {
    // Si toutes les vérifications sont bonnes, on peut continuer (ex: enregistrer dans la base de données)
    echo "Inscription réussie !";
}
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulaire</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <form action="" method="post">
        <label for="name">Nom:</label>
        <input type="text" id="name" name="name" required placeholder="Entrez votre nom"> <br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required placeholder="Entrez votre email"> <br>

        <label for="password">Mot de passe:</label>
        <input type="password" id="password" name="password" required placeholder="Entrez votre mot de passe"> <br>

        <label for="confirm_password">Confirmer le mot de passe :</label>
        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirmez votre mot de passe"> <br>

        <button type="submit">S'inscrire</button>
    </form>
</body>

</html>