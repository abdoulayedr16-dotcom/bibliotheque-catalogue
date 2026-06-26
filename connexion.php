<?php
/**
 * connexion.php
 * Fichier de connexion à la base de données MySQL via PDO
 * Ce fichier est inclus dans toutes les pages PHP avec require_once
 */

$host   = "localhost";      // Serveur MySQL (XAMPP = localhost)
$dbname = "bibliotheque";   // Nom de la base de données
$user   = "root";           // Utilisateur MySQL (par défaut sur XAMPP)
$pass   = "";               // Mot de passe (vide par défaut sur XAMPP)

try {
    // Création de la connexion PDO avec l'encodage UTF-8
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );

    // Configurer PDO pour lancer des exceptions en cas d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retourner les résultats sous forme de tableau associatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // En cas d'erreur de connexion, afficher le message et arrêter
    die("<p style='color:red; font-family:sans-serif;'>
         ❌ Erreur de connexion : " . $e->getMessage() . "
         <br>Vérifiez que XAMPP est démarré et que la base 'bibliotheque' existe.</p>");
}
?>
