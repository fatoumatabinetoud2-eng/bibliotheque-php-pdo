# 📚 Bibliothèque PHP PDO

Application CRUD de gestion de bibliothèque en PHP orienté objet avec PDO.

## Structure du projet

```
bibliotheque/
├── config/
│   └── database.php        # Connexion PDO (Singleton)
├── classes/
│   ├── Auteur.php          # Classe Auteur + CRUD
│   ├── Categorie.php       # Classe Categorie + CRUD
│   └── Livre.php           # Classe Livre + CRUD
├── includes/
│   ├── header.php          # Navigation partagée
│   └── footer.php
├── pages/
│   ├── auteurs.php         # CRUD auteurs
│   ├── categories.php      # CRUD catégories
│   └── livre_form.php      # Formulaire ajout/modif livre
├── assets/
│   └── css/style.css       # Interface HTML/CSS
├── index.php               # Liste des livres
└── database.sql            # Script SQL
```

## Installation

### 1. Base de données
Importez le fichier SQL dans phpMyAdmin ou via MySQL :
```bash
mysql -u root -p < database.sql
```

### 2. Configuration
Modifiez `config/database.php` si nécessaire :
```php
'mysql:host=localhost;dbname=bibliotheque;charset=utf8',
'root',   // votre utilisateur MySQL
''        // votre mot de passe MySQL
```

### 3. Lancement
Placez le dossier dans `htdocs` (XAMPP) ou `www` (WAMP) et accédez à :
```
http://localhost/bibliotheque/
```

## Fonctionnalités

- ✅ CRUD complet des **auteurs**
- ✅ CRUD complet des **catégories**
- ✅ CRUD complet des **livres** (avec jointures auteur + catégorie)
- ✅ Requêtes préparées PDO (protection injection SQL)
- ✅ Programmation orientée objet
- ✅ Interface HTML/CSS responsive

## Technologies

- PHP 8+ (POO)
- PDO + MySQL
- HTML5 / CSS3
