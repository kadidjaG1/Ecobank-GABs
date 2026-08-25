<?php

try {

    $connexion = new pdo('mysql:host=localhost;dbname=ecobank_base', 'root', '');
    $connexion-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo'connexion reussie';
} catch  (PDOException $e) {
    die("erreur de connexion : ".$e->getMessage());
}
?>

