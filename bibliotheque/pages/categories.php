<?php
require_once __DIR__ . '/../classes/Categorie.php';

$categorieObj = new Categorie();

// Suppression
if (isset($_GET['delete'])) {
    $categorieObj->delete((int)$_GET['delete']);
    header('Location: /pages/categories.php?success=supprimée');
    exit;
}

$edit   = null;
$errors = [];

if (isset($_GET['edit'])) {
    $edit = $categorieObj->getById((int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');
    $editId  = (int)($_POST['edit_id'] ?? 0);

    if (!$libelle) $errors[] = 'Le libellé est obligatoire.';

    if (empty($errors)) {
        if ($editId) {
            $categorieObj->update($editId, $libelle);
            header('Location: /pages/categories.php?success=modifiée');
        } else {
            $categorieObj->create($libelle);
            header('Location: /pages/categories.php?success=ajoutée');
        }
        exit;
    }

    $edit = ['id' => $editId, 'libelle' => $libelle];
}

$categories = $categorieObj->getAll();
$message    = $_GET['success'] ?? null;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Gestion des catégories</h1>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">✓ Catégorie <?= htmlspecialchars($message) ?> avec succès.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:2rem;align-items:start">

        <!-- Formulaire -->
        <div class="form-card">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:1.2rem">
                <?= $edit ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?>
            </h2>
            <form method="POST">
                <?php if ($edit): ?>
                    <input type="hidden" name="edit_id" value="<?= $edit['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Libellé *</label>
                    <input type="text" name="libelle" value="<?= htmlspecialchars($edit['libelle'] ?? '') ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $edit ? '💾 Enregistrer' : '+ Ajouter' ?>
                    </button>
                    <?php if ($edit): ?>
                        <a href="/pages/categories.php" class="btn" style="background:var(--border);color:var(--ink)">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Liste -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Libellé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="3" class="empty-state">Aucune catégorie enregistrée.</td></tr>
                    <?php else: ?>
                        <?php foreach ($categories as $c): ?>
                        <tr>
                            <td style="color:var(--muted);font-size:.8rem"><?= $c['id'] ?></td>
                            <td><span class="badge"><?= htmlspecialchars($c['libelle']) ?></span></td>
                            <td style="display:flex;gap:.4rem">
                                <a href="?edit=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="?delete=<?= $c['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
