<?php
require_once __DIR__ . '/../classes/Livre.php';
require_once __DIR__ . '/../classes/Auteur.php';
require_once __DIR__ . '/../classes/Categorie.php';

$livreObj    = new Livre();
$auteurObj   = new Auteur();
$categorieObj = new Categorie();

$auteurs    = $auteurObj->getAll();
$categories = $categorieObj->getAll();

$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;
$livre  = $id ? $livreObj->getById($id) : null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre        = trim($_POST['titre'] ?? '');
    $isbn         = trim($_POST['isbn']  ?? '');
    $annee        = (int)($_POST['annee']        ?? 0);
    $quantite     = (int)($_POST['quantite']     ?? 1);
    $auteur_id    = (int)($_POST['auteur_id']    ?? 0);
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);

    if (!$titre)        $errors[] = 'Le titre est obligatoire.';
    if (!$auteur_id)    $errors[] = 'Veuillez sélectionner un auteur.';
    if (!$categorie_id) $errors[] = 'Veuillez sélectionner une catégorie.';

    if (empty($errors)) {
        if ($id) {
            $livreObj->update($id, $titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id);
            header('Location: /index.php?success=modifié');
        } else {
            $livreObj->create($titre, $isbn, $annee, $quantite, $auteur_id, $categorie_id);
            header('Location: /index.php?success=ajouté');
        }
        exit;
    }
}
?>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<div class="container">
    <div class="page-header">
        <h1><?= $id ? 'Modifier le livre' : 'Ajouter un livre' ?></h1>
        <a href="/index.php" class="btn btn-primary" style="background:var(--muted)">← Retour</a>
    </div>

    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST">
            <div class="form-group">
                <label>Titre *</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre'] ?? $_POST['titre'] ?? '') ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn" value="<?= htmlspecialchars($livre['isbn'] ?? $_POST['isbn'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Année</label>
                    <input type="number" name="annee" min="1000" max="2099"
                           value="<?= htmlspecialchars($livre['annee'] ?? $_POST['annee'] ?? date('Y')) ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Auteur *</label>
                    <select name="auteur_id" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($auteurs as $a): ?>
                            <option value="<?= $a['id'] ?>"
                                <?= (($livre['auteur_id'] ?? $_POST['auteur_id'] ?? '') == $a['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Catégorie *</label>
                    <select name="categorie_id" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= (($livre['categorie_id'] ?? $_POST['categorie_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Quantité</label>
                <input type="number" name="quantite" min="0"
                       value="<?= htmlspecialchars($livre['quantite'] ?? $_POST['quantite'] ?? 1) ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?= $id ? '💾 Enregistrer' : '+ Ajouter' ?>
                </button>
                <a href="/index.php" class="btn" style="background:var(--border);color:var(--ink)">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
