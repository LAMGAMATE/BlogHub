<?php

require_once __DIR__ . "/../Modals/admin.php";

class AdminController {
    private $adminModel;

    public function __construct() {
        $this->adminModel = new Admin(); 
    }

    public function login_admin($email, $password_admin)
{
    $admin = $this->adminModel->login_admin($email, $password_admin);

    if ($admin) {
        $_SESSION["admin"] = $admin["nom"]; // كتسجل الاسم فـ session
        $_SESSION["admin1"] = $admin["prenom"];
        $_SESSION["admin_id"] = $admin["id_admin"];
        return $admin; // ✅ ضروري باش ترجع القيمة وتستعملها
    }

    return false; // ❌ إلا كان خطأ فرجّع false
}

    /*public function getAll() {
        $admins = $this->adminModel->getAll();
        require_once __DIR__ . "/../Views/adminlistview.php"; 
    }*/

   /* public function getUserById($id) {
        $admin = $this->adminModel->getUserById($id);
        require_once __DIR__ . "/../Views/adminsingleview.php"; 
    }*/

    public function deleteUser($id) {
        $this->adminModel->deleteUser($id);
        require_once __DIR__ . "/../Views/deleteadminview.php";
    }
}
