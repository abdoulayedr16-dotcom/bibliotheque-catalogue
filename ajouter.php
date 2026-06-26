<?php
/**
 * ajouter.php
 * Page d'ajout d'un nouveau livre
 * Opération : INSERT (Créer)
 *
 * Fonctionnement :
 * - GET  : Affiche le formulaire vide
 * - POST : Traite les données et insère dans la BD
 */
require_once "connexion.php";

$erreurs = [];     // Tableau pour stocker les erreurs de validation
$donnees = [];     // Tableau pour conserver les données saisies

// ── Traitement du formulaire (méthode POST) ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupérer et nettoyer les données
    $donnees['titre']    = trim($_POST['titre']    ?? '');
    $donnees['auteur']   = trim($_POST['auteur']   ?? '');
    $donnees['annee']    = trim($_POST['annee']    ?? '');
    $donnees['genre']    = trim($_POST['genre']    ?? '');
    $donnees['quantite'] = trim($_POST['quantite'] ?? '1');

    // 2. Validation des champs
    if (empty($donnees['titre'])) {
        $erreurs[] = "Le titre est obligatoire.";
    }
    if (empty($donnees['auteur'])) {
        $erreurs[] = "L'auteur est obligatoire.";
    }
    if (empty($donnees['annee']) || !is_numeric($donnees['annee'])
        || $donnees['annee'] < 1000 || $donnees['annee'] > date('Y')) {
        $erreurs[] = "L'année doit être un nombre valide (entre 1000 et " . date('Y') . ").";
    }
    if (empty($donnees['genre'])) {
        $erreurs[] = "Le genre est obligatoire.";
    }
    if (!is_numeric($donnees['quantite']) || $donnees['quantite'] < 1) {
        $erreurs[] = "La quantité doit être un nombre positif.";
    }

    // 3. Si aucune erreur → Insérer en base de données
    if (empty($erreurs)) {
        // Requête préparée : sécurisée contre les injections SQL
        $sql  = "INSERT INTO livres (titre, auteur, annee, genre, quantite)
                 VALUES (:titre, :auteur, :annee, :genre, :quantite)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'    => $donnees['titre'],
            ':auteur'   => $donnees['auteur'],
            ':annee'    => (int)$donnees['annee'],
            ':genre'    => $donnees['genre'],
            ':quantite' => (int)$donnees['quantite'],
        ]);

        // Rediriger vers la liste avec un message de succès
        header("Location: index.php?msg=Livre ajouté avec succès !");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>➕ Ajouter un Livre</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <div class="header-left">
            <h1>➕ Ajouter un Livre</h1>
            <span class="subtitle">Remplissez le formulaire ci-dessous</span>
        </div>
        <a href="index.php" class="btn">← Retour à la liste</a>
    </header>

    <main>

        <!-- Affichage des erreurs de validation -->
        <?php if (!empty($erreurs)): ?>
            <div class="alerte alerte-erreur">
                <strong>⚠️ Erreurs détectées :</strong>
                <ul>
                    <?php foreach ($erreurs as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <div class="form-container">
            <form method="POST" action="ajouter.php">

                <div class="form-group">
                    <label for="titre">📖 Titre <span class="requis">*</span></label>
                    <input type="text" id="titre" name="titre" required
                           placeholder="Ex: Le Petit Prince"
                           value="<?= htmlspecialchars($donnees['titre'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="auteur">✍️ Auteur <span class="requis">*</span></label>
                    <input type="text" id="auteur" name="auteur" required
                           placeholder="Ex: Antoine de Saint-Exupéry"
                           value="<?= htmlspecialchars($donnees['auteur'] ?? '') ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="annee">📅 Année <span class="requis">*</span></label>
                        <input type="number" id="annee" name="annee" required
                               min="1000" max="<?= date('Y') ?>"
                               placeholder="Ex: 1943"
                               value="<?= htmlspecialchars($donnees['annee'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="genre">🏷️ Genre <span class="requis">*</span></label>
                        <input type="text" id="genre" name="genre" required
                               placeholder="Ex: Roman, Science-Fiction..."
                               value="<?= htmlspecialchars($donnees['genre'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="quantite">📦 Quantité d'exemplaires</label>
                    <input type="number" id="quantite" name="quantite"
                           min="1" value="<?= htmlspecialchars($donnees['quantite'] ?? '1') ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-ajouter">💾 Enregistrer le Livre</button>
                    <a href="index.php" class="btn">Annuler</a>
                </div>

            </form>
        </div>

    </main>

    <footer>
        <p>Projet Gestion Bibliothèque — Licence 2 Informatique</p>
    </footer>

</body>
</html>
