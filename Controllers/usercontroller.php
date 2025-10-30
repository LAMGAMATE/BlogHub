<?php

require_once __DIR__ . "/../Modals/user.php"; 

class UserController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function createUser($nom, $prenom, $email, $mot_de_passe)
    {
        $date_inscription = date("Y-m-d H:i:s");
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $this->userModel->createUser($nom, $prenom, $email, $hashed_password, $date_inscription);
        require_once __DIR__ . "/../Views/userCreatedView.php"; 
    }

    public function getUserById($id)
{
    return $this->userModel->getUserById($id);
}


    public function login($email, $password_user)
{
    $user = $this->userModel->login($email, $password_user);

    if ($user) {
        $_SESSION["user"] = $user["nom"]; // كتسجل الاسم فـ session
        $_SESSION["user1"] = $user["prenom"];
        $_SESSION["user_id"] = $user["id_utilisateur"];

        return $user; // ✅ ضروري باش ترجع القيمة وتستعملها
    }

    return false; // ❌ إلا كان خطأ فرجّع false
}
    public function updateUser($id, $nom, $prenom, $email, $mot_de_passe)
    {
        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
        $this->userModel->update($id, $nom, $prenom, $email, $hashed_password);
        
    }

    public function deleteUserByIdWithPassword($id, $mot_de_passe)
{
    return $this->userModel->deleteByIdWithPassword($id, $mot_de_passe);
}


    /*public function isUser($email)
    {
        $user = $this->userModel->isUser($email);
        require_once __DIR__ . "/../Views/userProfileView.php";
    }*/
        
    }
