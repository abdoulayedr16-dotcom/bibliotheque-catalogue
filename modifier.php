<?php
/**
 * modifier.php
 * Page de modification d'un livre existant
 * Opération : SELECT puis UPDATE (Lire puis Mettre à jour)
 *
 * Fonctionnement :
 * - GET  : Charge le livre depuis la BD, affiche le formulaire pré-rempli
 * - POST : Valide et met à jour les données dans la BD
 */
require_once "connexion.php";

// ── Vérifier que l'ID est présent et valide dans l'URL ──────────────────
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // ID manquant ou invalide → retour à l'accueil
    header("Location: index.php");
    exit;
}

$id      = (int)$_GET['id'];
$erreurs = [];

// ── Traitement POST (soumission du formulaire de modification) ───────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre    = trim($_POST['titre']    ?? '');
    $auteur   = trim($_POST['auteur']   ?? '');
    $annee    = trim($_POST['annee']    ?? '');
    $genre    = trim($_POST['genre']    ?? '');
    $quantite = trim($_POST['quantite'] ?? '1');

    // Validation
    if (empty($titre))  $erreurs[] = "Le titre est obligatoire.";
    if (empty($auteur)) $erreurs[] = "L'auteur est obligatoire.";
    if (empty($annee) || !is_numeric($annee) || $annee < 1000 || $annee > date('Y')) {
        $erreurs[] = "L'année doit être valide.";
    }
    if (empty($genre)) $erreurs[] = "Le genre est obligatoire.";
    if (!is_numeric($quantite) || $quantite < 1) {
        $erreurs[] = "La quantité doit être un nombre positif.";
    }

    // Si aucune erreur → Exécuter la mise à jour
    if (empty($erreurs)) {
        $sql  = "UPDATE livres
                 SET titre    = :titre,
                     auteur   = :auteur,
                     annee    = :annee,
                     genre    = :genre,
                     quantite = :quantite
                 WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'    => $titre,
            ':auteur'   => $auteur,
            ':annee'    => (int)$annee,
            ':genre'    => $genre,
            ':quantite' => (int)$quantite,
            ':id'       => $id,
        ]);

        header("Location: index.php?msg=Livre modifié avec succès !");
        exit;
    }

    // En cas d'erreur, conserver les données saisies dans le formulaire
    $livre = compact('titre', 'auteur', 'annee', 'genre', 'quantite');
    $livre['id'] = $id;

} else {
    // ── GET : Récupérer le livre depuis la base de données ───────────────
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $livre = $stmt->fetch();

    // Si le livre n'existe pas → retour à l'accueil
    if (!$livre) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>✏️ Modifier un Livre</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <div class="header-left">
            <h1>✏️ Modifier un Livre</h1>
            <span class="subtitle">ID du livre : #<?= $id ?></span>
        </div>
        <a href="index.php" class="btn">← Retour à la liste</a>
    </header>

    <main>

        <!-- Affichage des erreurs -->
        <?php if (!empty($erreurs)): ?>
            <div class="alerte alerte-erreur">
                <strong>⚠️ Erreurs :</strong>
                <ul>
                    <?php foreach ($erreurs as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Formulaire de modification (pré-rempli avec les données existantes) -->
        <div class="form-container">
            <!-- L'action envoie à modifier.php avec l'ID dans l'URL -->
            <form method="POST" action="modifier.php?id=<?= $id ?>">

                <div class="form-group">
                    <label for="titre">📖 Titre <span class="requis">*</span></label>
                    <input type="text" id="titre" name="titre" required
                           value="<?= htmlspecialchars($livre['titre']) ?>">
                </div>

                <div class="form-group">
                    <label for="auteur">✍️ Auteur <span class="requis">*</span></label>
                    <input type="text" id="auteur" name="auteur" required
                           value="<?= htmlspecialchars($livre['auteur']) ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="annee">📅 Année <span class="requis">*</span></label>
                        <input type="number" id="annee" name="annee" required
                               min="1000" max="<?= date('Y') ?>"
                               value="<?= $livre['annee'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="genre">🏷️ Genre <span class="requis">*</span></label>
                        <input type="text" id="genre" name="genre" required
                               value="<?= htmlspecialchars($livre['genre']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="quantite">📦 Quantité d'exemplaires</label>
                    <input type="number" id="quantite" name="quantite"
                           min="1" value="<?= $livre['quantite'] ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-edit">💾 Enregistrer les Modifications</button>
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
