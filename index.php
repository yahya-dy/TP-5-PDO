<?php
    require_once __DIR__ . '/config/connexion.php';

    $pdo = getConnexion();
    $stmt = $pdo->query("SELECT COUNT(*) FROM etudiants");  /* requête qui compte les lignes de etudiants */
    $total = $stmt->fetchColumn();

    echo "Nombre d'étudiants inscrits : " . $total;
?>