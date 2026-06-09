<?php
require_once __DIR__ . '/../config/database.php';

class Auteur {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query('SELECT * FROM auteurs ORDER BY nom, prenom');
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM auteurs WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(string $nom, string $prenom, string $nationalite): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO auteurs (nom, prenom, nationalite) VALUES (:nom, :prenom, :nationalite)'
        );
        return $stmt->execute([
            ':nom'         => $nom,
            ':prenom'      => $prenom,
            ':nationalite' => $nationalite,
        ]);
    }

    public function update(int $id, string $nom, string $prenom, string $nationalite): bool {
        $stmt = $this->db->prepare(
            'UPDATE auteurs SET nom = :nom, prenom = :prenom, nationalite = :nationalite WHERE id = :id'
        );
        return $stmt->execute([
            ':id'          => $id,
            ':nom'         => $nom,
            ':prenom'      => $prenom,
            ':nationalite' => $nationalite,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM auteurs WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
