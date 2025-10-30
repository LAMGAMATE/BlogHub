<?php
require_once __DIR__ . "/../config.php";

class Admin
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    // Exécute sans retourner les utilisateurs
    public function getAll()
    {
        $sql = "SELECT * FROM user";
        $stmt = $this->pdo->query($sql);
        $stmt->fetchAll(); // executed silently
    }

    // Authentifie un admin (retourne uniquement si login réussi)
    public function login_admin($email, $password_admin)
    {
        $query = "SELECT * FROM admin WHERE email = :email and mot_de_passe = :password_admin";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([':email' => $email , 'password_admin'=>$password_admin]);

        $admin = $stmt->fetch();

        if ($admin) {
            return $admin;
        }

        return false;
    }

    // Récupère un utilisateur (utilisé en vue ou vérification)
    public function getUserById($id)
    {
        $query = "SELECT id_utilisateur, nom, prenom, email, date_inscription 
                  FROM user 
                  WHERE id_utilisateur = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([':id' => $id]);
        $stmt->fetch(); // executed silently
    }

    // Supprime un utilisateur sans rien retourner
    public function deleteUser($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM user WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $id]);
    }
}
