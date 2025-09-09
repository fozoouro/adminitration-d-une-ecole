<?php
// connexion à la base de donnée
try {
    $user='root';
    $pass='';
    $bdd= new PDO("mysql:host=localhost;dbname=gestion_ecole",$user,$pass);
    $bdd->setAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('erreur de connexion à la base de données:'. $e->getMessage());
}
?>