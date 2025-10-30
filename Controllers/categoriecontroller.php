<?php

require_once __DIR__ . "/../Modals/categorie.php";

class CategorieController
{
    private $categorieModel;

    public function __construct()
    {
        $this->categorieModel = new Categorie();
    }

    // ترجع جميع التصنيفات بدون عرض View مباشرة
    public function getAllCategories()
    {
        return $this->categorieModel->getAllCategories();
    }

    public function createCategorie($nom)
    {
        $this->categorieModel->createCategorie($nom);
        require_once __DIR__ . "/../Views/categorieCreatedView.php"; 
    }

    public function deleteCategorie($id_categorie)
    {
        $this->categorieModel->deleteCategorie($id_categorie);
        require_once __DIR__ . "/../Views/categorieDeletedView.php"; 
    }

    public function updateCategorie($id_categorie, $nouveauNom)
    {
        $this->categorieModel->updateCategorie($id_categorie, $nouveauNom);
        require_once __DIR__ . "/../Views/categorieUpdatedView.php"; 
    }
}
