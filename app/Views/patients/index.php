
<?php
$pageTitle = "Liste des patients";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>
<body>

    <h1>Liste des patients</h1>

    <?php if (!empty($patients)): ?>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $patient->getId()) ?></td>
                        <td><?= htmlspecialchars($patient->getNom()) ?></td>
                        <td><?= htmlspecialchars($patient->getPrenom()) ?></td>
                        <td><?= htmlspecialchars($patient->getEmail()) ?></td>
                        <td><?= htmlspecialchars($patient->getTelephone()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p>Aucun patient enregistré.</p>

    <?php endif; ?>

</body>
</html>
