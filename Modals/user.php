<?php
require_once __DIR__ . "/../config.php";

class User
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function createUser($nom, $prenom, $email, $mot_de_passe, $date_inscription)
    {
        $sql = "INSERT INTO user (nom, prenom, email, mot_de_passe, date_inscription)
                VALUES (:nom, :prenom, :email, :mot_de_passe, :date_inscription)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":nom" => $nom,
            ":prenom" => $prenom,
            ":email" => $email,
            ":mot_de_passe" => $mot_de_passe,
            ":date_inscription" => $date_inscription
        ]);
    }

    public function isUser($email)
    {
        $sql = "SELECT * FROM user WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        // executed silently, result ignored
    }

    public function getUserById($id)
{
    $sql = "SELECT * FROM user WHERE id_utilisateur = :id LIMIT 1";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


    public function login($email, $password_user)
    {
        $sql = "SELECT * FROM user WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password_user, $user["mot_de_passe"])) {
            return $user;
        }
        return false;
    }

    public function update($id, $nom, $prenom, $email, $mot_de_passe)
    {
        $sql = "UPDATE user 
                SET nom = :nom, prenom = :prenom, email = :email, 
                    mot_de_passe = :mot_de_passe 
                WHERE id_utilisateur = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":id" => $id,
            ":nom" => $nom,
            ":prenom" => $prenom,
            ":email" => $email,
            ":mot_de_passe" => $mot_de_passe
        ]);
    }

    public function deleteByIdWithPassword($id, $mot_de_passe)
{
    $sql = "SELECT mot_de_passe FROM user WHERE id_utilisateur = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([":id" => $id]);
    $user = $stmt->fetch();

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $deleteStmt = $this->pdo->prepare("DELETE FROM user WHERE id_utilisateur = :id");
        $deleteStmt->execute([":id" => $id]);
        return true;
    }

    return false;
}

}
