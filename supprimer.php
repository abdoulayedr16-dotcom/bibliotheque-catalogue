<?php
/**
 * supprimer.php
 * Traitement de la suppression d'un livre
 * Opération : DELETE (Supprimer)
 *
 * Ce fichier n'a PAS d'interface HTML — il traite la demande
 * et redirige immédiatement vers index.php
 *
 * La confirmation se fait côté client (JavaScript confirm() dans index.php)
 */
require_once "connexion.php";

// ── Vérifier que l'ID est présent et valide ─────────────────────────────
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// ── Vérifier que le livre existe avant de supprimer ──────────────────────
$stmt = $pdo->prepare("SELECT id, titre FROM livres WHERE id = :id");
$stmt->execute([':id' => $id]);
$livre = $stmt->fetch();

if (!$livre) {
    // Livre introuvable → retour avec message d'erreur
    header("Location: index.php?msg=Livre introuvable.");
    exit;
}

// ── Exécuter la suppression ──────────────────────────────────────────────
$stmt = $pdo->prepare("DELETE FROM livres WHERE id = :id");
$stmt->execute([':id' => $id]);

// ── Rediriger avec message de confirmation ───────────────────────────────
$msg = urlencode("Livre \"" . $livre['titre'] . "\" supprimé avec succès !");
header("Location: index.php?msg=$msg");
exit;
?>
