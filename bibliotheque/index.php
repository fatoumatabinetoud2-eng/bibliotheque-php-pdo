<?php
require_once __DIR__ . '/classes/Livre.php';

$livre = new Livre();

// Suppression
if (isset($_GET['delete'])) {
    $livre->delete((int)$_GET['delete']);
    header('Location: /index.php?success=supprimé');
    exit;
}

$livres  = $livre->getAll();
$message = $_GET['success'] ?? null;
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Catalogue des livres</h1>
        <a href="/pages/livre_form.php" class="btn btn-primary">+ Ajouter un livre</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">✓ Livre <?= htmlspecialchars($message) ?> avec succès.</div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>ISBN</th>
                    <th>Année</th>
                    <th>Qté</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($livres)): ?>
                    <tr><td colspan="7" class="empty-state">Aucun livre dans le catalogue.</td></tr>
                <?php else: ?>
                    <?php foreach ($livres as $l): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($l['titre']) ?></strong></td>
                        <td><?= htmlspecialchars($l['auteur_nom'] ?? '—') ?></td>
                        <td><span class="badge"><?= htmlspecialchars($l['categorie_libelle'] ?? '—') ?></span></td>
                        <td style="font-size:.8rem;color:#6b6b7b"><?= htmlspecialchars($l['isbn'] ?? '—') ?></td>
                        <td><?= htmlspecialchars($l['annee'] ?? '—') ?></td>
                        <td><span class="qty-badge"><?= (int)$l['quantite'] ?></span></td>
                        <td style="display:flex;gap:.4rem;flex-wrap:wrap">
                            <a href="/pages/livre_form.php?id=<?= $l['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                            <a href="/index.php?delete=<?= $l['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Supprimer ce livre ?')">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
