<?php 
    require_once "config.php" ;

    function getConnexion():PDO{
        $dsn = 'mysql:host='. DB_HOST .';port='. DB_PORT . ';dbname='. DB_NAME .';charset=' .DB_CHARSET;
        $options = [ 
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs levées en PDOException (slide 15) 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // $ligne['nom'] au lieu de $ligne[2] 
            PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées côté MySQL 
        ]; 

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $pdo;
        } catch (PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        };
    }

?>