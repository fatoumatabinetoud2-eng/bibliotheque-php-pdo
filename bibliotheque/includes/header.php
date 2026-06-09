<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav>
    <a class="nav-brand" href="/index.php">📚 Bibliothèque</a>
    <a href="/index.php"              class="<?= $current === 'index.php'         ? 'active' : '' ?>">Livres</a>
    <a href="/pages/auteurs.php"      class="<?= $current === 'auteurs.php'       ? 'active' : '' ?>">Auteurs</a>
    <a href="/pages/categories.php"   class="<?= $current === 'categories.php'    ? 'active' : '' ?>">Catégories</a>
</nav>
