<?php
session_start();

// Initialiser le tableau des contacts
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// Ajouter un contact
if (isset($_POST['ajouter'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);

    if ($nom && $prenom && $email && $telephone) {
        $_SESSION['contacts'][] = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone
        ];
    } else {
        echo "<p style='color:red;'>Tous les champs sont obligatoires !</p>";
    }
}

// Supprimer un contact
if (isset($_GET['supprimer'])) {
    $index = $_GET['supprimer'];
    unset($_SESSION['contacts'][$index]);
    $_SESSION['contacts'] = array_values($_SESSION['contacts']); // Réindexation
}

// Rechercher un contact
$recherche = $_GET['recherche'] ?? '';
$contacts_affiches = array_filter($_SESSION['contacts'], function ($contact) use ($recherche) {
    return stripos($contact['nom'], $recherche) !== false || stripos($contact['prenom'], $recherche) !== false;
});
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestionnaire de Contacts</title>
</head>
<body>
    <h2>Ajouter un Contact</h2>
    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telephone" placeholder="Téléphone" required>
        <input type="submit" name="ajouter" value="Ajouter">
    </form>

    <h2>Rechercher un Contact</h2>
    <form method="GET">
        <input type="text" name="recherche" placeholder="Nom ou Prénom" value="<?= htmlspecialchars($recherche) ?>">
        <input type="submit" value="Rechercher">
    </form>

    <h2>Liste des Contacts</h2>
    <ul>
        <?php foreach ($contacts_affiches as $index => $contact) : ?>
            <li>
                <?= "{$contact['prenom']} {$contact['nom']} - {$contact['email']} - {$contact['telephone']}" ?>
                <a href="?supprimer=<?= $index ?>" style="color: red;">[Supprimer]</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
