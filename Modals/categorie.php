<?php
require_once __DIR__ . "/../config.php";

class Categorie
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAllCategories()
{
    $stmt = $this->pdo->query("SELECT * FROM categorie ORDER BY nom ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC); // خاص ترجع البيانات هنا
}

    public function createCategorie($nom)
    {
        $stmt = $this->pdo->prepare("INSERT INTO categorie (nom) VALUES (:nom)");
        $stmt->execute([':nom' => $nom]);
    }

    public function deleteCategorie($id_categorie)
    {
        $stmt = $this->pdo->prepare("DELETE FROM categorie WHERE id_categorie = :id");
        $stmt->execute([':id' => $id_categorie]);
    }

    public function updateCategorie($id_categorie, $nouveauNom)
    {
        $stmt = $this->pdo->prepare("UPDATE categorie SET nom = :nom WHERE id_categorie = :id");
        $stmt->execute([
            ':nom' => $nouveauNom,
            ':id' => $id_categorie
        ]);
    }

    public function getCategorieById($id_categorie)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM categorie WHERE id_categorie = :id");
        $stmt->execute([':id' => $id_categorie]);
        $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
