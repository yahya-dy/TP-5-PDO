<?php
    require_once __DIR__ . '/config/connexion.php';
    $filieres = ['Informatique', 'Mathematique', 'Physique'];
    $champs   = ['cne', 'nom', 'prenom', 'email', 'filiere', 'date_naissance'];
    $donnees  = array_fill_keys($champs, '');
    $erreurs  = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 1. Nettoyer
        foreach ($champs as $champ) {
            $donnees[$champ] = trim($_POST[$champ] ?? '');
        }

        // 2. Contrôler
        foreach (['cne' => 20, 'nom' => 50, 'prenom' => 50] as $champ => $max) {
            if ($donnees[$champ] === '' || mb_strlen($donnees[$champ]) > $max) {
                $erreurs[] = "$champ : obligatoire, $max caractères maximum.";
            }
        }
        if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)
            || strlen($donnees['email']) > 100) {
            $erreurs[] = "E-mail invalide.";
        }
        if (!in_array($donnees['filiere'], $filieres, true)) {
            $erreurs[] = "Filière invalide.";
        }
        $date = $donnees['date_naissance'];
        if ($date !== '') {
            $d = DateTime::createFromFormat('Y-m-d', $date);
            if (!$d || $d->format('Y-m-d') !== $date) {
                $erreurs[] = "Date de naissance invalide.";
            }
            if (empty($erreurs)) {
                $pdo = getConnexion();

                // a) la requête avec des marqueurs
                $sql = 'INSERT INTO etudiants (cne, nom, prenom, email, filiere, date_naissance)
                        VALUES (:cne, :nom, :prenom, :email, :filiere, :date_naissance)';

                // b) préparation
                $stmt = $pdo->prepare($sql);

                // c) liaison des valeurs
                $stmt->bindValue(':cne', $donnees['cne']);
                $stmt->bindValue(':nom', $donnees['nom']);
                $stmt->bindValue(':prenom', $donnees['prenom']);
                $stmt->bindValue(':email', $donnees['email']);
                $stmt->bindValue(':filiere', $donnees['filiere']);

                if ($donnees['date_naissance'] === '') {
                    $stmt->bindValue(':date_naissance', null, PDO::PARAM_NULL);
                } else {
                    $stmt->bindValue(':date_naissance', $donnees['date_naissance']);
                }

                // d) exécution
                $stmt->execute();
                echo "Étudiant ajouté";
            }
        }

        var_dump($donnees, $erreurs); // test provisoire
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter un étudiant</title>
</head>
<body>
    <h1>Ajouter un étudiant</h1>
    <form method="post" novalidate>
        <p>CNE * <input type="text" name="cne" required></p>
        <p>E-mail * <input type="email" name="email" required></p>
        <p>Nom * <input type="text" name="nom" required></p>
        <p>Prénom * <input type="text" name="prenom" required></p>
        <p>Filière *
            <select name="filiere" required>
                <option value="">— Choisir —</option>
                <option value="Informatique">Informatique</option>
                <option value="Mathematique">Mathematique</option>
                <option value="Physique">Physique</option>
            </select>
        </p>
        <p>Date de naissance <input type="date" name="date_naissance"></p>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>