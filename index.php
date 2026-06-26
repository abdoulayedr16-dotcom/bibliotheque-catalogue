<?php
/**
 * index.php
 * Page principale — Affiche la liste de tous les livres
 * Opération : SELECT (Lire)
 */
require_once "connexion.php";

// Récupérer tous les livres, triés par titre alphabétique
$stmt   = $pdo->query("SELECT * FROM livres ORDER BY titre ASC");
$livres = $stmt->fetchAll();

// Vérifier s'il y a un message de succès en session (optionnel)
$success = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📚 Gestion de Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- En-tête de la page -->
    <header>
        <div class="header-left">
            <h1>📚 Gestion de Bibliothèque</h1>
            <span class="subtitle">Système de gestion du catalogue</span>
        </div>
        <a href="ajouter.php" class="btn btn-ajouter">+ Ajouter un Livre</a>
    </header>

    <main>

        <!-- Message de succès (si présent dans l'URL) -->
        <?php if ($success): ?>
            <div class="alerte alerte-succes">✅ <?= $success ?></div>
        <?php endif; ?>

        <!-- Statistiques rapides -->
        <div class="stats">
            <div class="stat-card">
                <span class="stat-nombre"><?= count($livres) ?></span>
                <span class="stat-label">Livres au catalogue</span>
            </div>
            <div class="stat-card">
                <span class="stat-nombre">
                    <?= array_sum(array_column($livres, 'quantite')) ?>
                </span>
                <span class="stat-label">Exemplaires total</span>
            </div>
        </div>

        <!-- Tableau des livres -->
        <?php if (empty($livres)): ?>
            <div class="vide">
                <p>📭 Aucun livre dans le catalogue.</p>
                <a href="ajouter.php" class="btn btn-ajouter">Ajouter le premier livre</a>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Année</th>
                            <th>Genre</th>
                            <th>Quantité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livres as $livre): ?>
                        <tr>
                            <td><?= $livre['id'] ?></td>
                            <td><strong><?= htmlspecialchars($livre['titre']) ?></strong></td>
                            <td><?= htmlspecialchars($livre['auteur']) ?></td>
                            <td><?= $livre['annee'] ?></td>
                            <td><span class="badge"><?= htmlspecialchars($livre['genre']) ?></span></td>
                            <td><?= $livre['quantite'] ?></td>
                            <td class="actions">
                                <!-- Lien vers la page de modification -->
                                <a href="modifier.php?id=<?= $livre['id'] ?>"
                                   class="btn btn-edit" title="Modifier">✏️ Modifier</a>

                                <!-- Lien de suppression avec confirmation JavaScript -->
                                <a href="supprimer.php?id=<?= $livre['id'] ?>"
                                   class="btn btn-del"
                                   title="Supprimer"
                                   onclick="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer\n\"<?= addslashes($livre['titre']) ?>\" ?')">
                                   🗑️ Supprimer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </main>

    <footer>
        <p>Projet Gestion Bibliothèque — Licence 2 Informatique</p>
    </footer>

</body>
</html>
