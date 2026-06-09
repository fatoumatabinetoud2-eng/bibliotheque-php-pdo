<?php
require_once __DIR__ . '/../classes/Auteur.php';

$auteurObj = new Auteur();

// Suppression
if (isset($_GET['delete'])) {
    $auteurObj->delete((int)$_GET['delete']);
    header('Location: /pages/auteurs.php?success=supprimé');
    exit;
}

// Ajout / Modification
$edit   = null;
$errors = [];

if (isset($_GET['edit'])) {
    $edit = $auteurObj->getById((int)$_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom']         ?? '');
    $prenom      = trim($_POST['prenom']      ?? '');
    $nationalite = trim($_POST['nationalite'] ?? '');
    $editId      = (int)($_POST['edit_id'] ?? 0);

    if (!$nom)    $errors[] = 'Le nom est obligatoire.';
    if (!$prenom) $errors[] = 'Le prénom est obligatoire.';

    if (empty($errors)) {
        if ($editId) {
            $auteurObj->update($editId, $nom, $prenom, $nationalite);
            header('Location: /pages/auteurs.php?success=modifié');
        } else {
            $auteurObj->create($nom, $prenom, $nationalite);
            header('Location: /pages/auteurs.php?success=ajouté');
        }
        exit;
    }

    // Repopulate on error
    $edit = ['id' => $editId, 'nom' => $nom, 'prenom' => $prenom, 'nationalite' => $nationalite];
}

$auteurs = $auteurObj->getAll();
$message = $_GET['success'] ?? null;
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1>Gestion des auteurs</h1>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">✓ Auteur <?= htmlspecialchars($message) ?> avec succès.</div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>

    <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:2rem;align-items:start">

        <!-- Formulaire -->
        <div class="form-card">
            <h2 style="font-family:'Playfair Display',serif;font-size:1.1rem;margin-bottom:1.2rem">
                <?= $edit ? 'Modifier l\'auteur' : 'Nouvel auteur' ?>
            </h2>
            <form method="POST">
                <?php if ($edit): ?>
                    <input type="hidden" name="edit_id" value="<?= $edit['id'] ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($edit['nom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($edit['prenom'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Nationalité</label>
                    <input type="text" name="nationalite" value="<?= htmlspecialchars($edit['nationalite'] ?? '') ?>">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?= $edit ? '💾 Enregistrer' : '+ Ajouter' ?>
                    </button>
                    <?php if ($edit): ?>
                        <a href="/pages/auteurs.php" class="btn" style="background:var(--border);color:var(--ink)">Annuler</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Liste -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Nationalité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($auteurs)): ?>
                        <tr><td colspan="4" class="empty-state">Aucun auteur enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($auteurs as $a): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($a['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($a['prenom']) ?></td>
                            <td><?= htmlspecialchars($a['nationalite'] ?? '—') ?></td>
                            <td style="display:flex;gap:.4rem">
                                <a href="?edit=<?= $a['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="?delete=<?= $a['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer cet auteur ?')">Supprimer</a>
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
