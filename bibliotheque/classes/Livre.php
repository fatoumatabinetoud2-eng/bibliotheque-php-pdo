<?php
require_once __DIR__ . '/../config/database.php';

class Livre {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query(
            'SELECT l.*, 
                    CONCAT(a.prenom, " ", a.nom) AS auteur_nom,
                    c.libelle AS categorie_libelle
             FROM livres l
             LEFT JOIN auteurs    a ON l.auteur_id    = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             ORDER BY l.titre'
        );
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT l.*, 
                    CONCAT(a.prenom, " ", a.nom) AS auteur_nom,
                    c.libelle AS categorie_libelle
             FROM livres l
             LEFT JOIN auteurs    a ON l.auteur_id    = a.id
             LEFT JOIN categories c ON l.categorie_id = c.id
             WHERE l.id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $titre, string $isbn, int $annee, int $quantite, int $auteur_id, int $categorie_id): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO livres (titre, isbn, annee, quantite, auteur_id, categorie_id)
             VALUES (:titre, :isbn, :annee, :quantite, :auteur_id, :categorie_id)'
        );
        return $stmt->execute([
            ':titre'        => $titre,
            ':isbn'         => $isbn,
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id,
        ]);
    }

    public function update(int $id, string $titre, string $isbn, int $annee, int $quantite, int $auteur_id, int $categorie_id): bool {
        $stmt = $this->db->prepare(
            'UPDATE livres 
             SET titre = :titre, isbn = :isbn, annee = :annee, 
                 quantite = :quantite, auteur_id = :auteur_id, categorie_id = :categorie_id
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id'           => $id,
            ':titre'        => $titre,
            ':isbn'         => $isbn,
            ':annee'        => $annee,
            ':quantite'     => $quantite,
            ':auteur_id'    => $auteur_id,
            ':categorie_id' => $categorie_id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM livres WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
