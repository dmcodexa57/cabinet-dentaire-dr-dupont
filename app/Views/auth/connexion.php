
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Cabinet dentaire</title>
</head>
<body>

    <h1>Connexion au back-office</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color: red;">
            <?= htmlspecialchars($erreur) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="?url=connexion">

        <div>
            <label for="email">Adresse email</label>
            <input
                type="email"
                id="email"
                name="email"
                required
            >
        </div>

        <div>
            <label for="mot_de_passe">Mot de passe</label>
            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                required
            >
        </div>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
