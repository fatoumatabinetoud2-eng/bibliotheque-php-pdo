<?php
require_once __DIR__ . '/../config/database.php';

class Categorie {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY libelle');
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $libelle): bool {
        $stmt = $this->db->prepare('INSERT INTO categories (libelle) VALUES (:libelle)');
        return $stmt->execute([':libelle' => $libelle]);
    }

    public function update(int $id, string $libelle): bool {
        $stmt = $this->db->prepare('UPDATE categories SET libelle = :libelle WHERE id = :id');
        return $stmt->execute([':id' => $id, ':libelle' => $libelle]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
