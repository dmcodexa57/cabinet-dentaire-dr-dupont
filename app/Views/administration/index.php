<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Cabinet dentaire</title>
</head>
<body>

    <h1>Back-office du cabinet dentaire</h1>

    <p>
        Bienvenue
        <?= htmlspecialchars($_SESSION['utilisateur_nom']) ?>
    </p>

    <p>Vous êtes connecté à l'administration.</p>

    <a href="?url=deconnexion">Se déconnecter</a>

</body>
</html>