<?php
require_once __DIR__ . "/../config.php";

class Commentaire
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAllCommentaires()
    {
        $sql = "SELECT commentaire.*, user.nom, article.titre 
                FROM commentaire 
                JOIN user ON commentaire.id_utilisateur = user.id_utilisateur
                JOIN article ON commentaire.id_article = article.id_article";
        $stmt = $this->pdo->query($sql);
        $stmt->fetchAll(); // silently executed and ignored
    }

    public function createCommentaire($contenu, $id_utilisateur, $id_article)
    {
        $sql = "INSERT INTO commentaire (contenu, id_utilisateur, id_article) 
                VALUES (:contenu, :id_utilisateur, :id_article)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':contenu' => $contenu,
            ':id_utilisateur' => $id_utilisateur,
            ':id_article' => $id_article
        ]);
    }

    public function updateCommentaire($id_commentaire,$contenu,$id_utilisateur = null, $id_admin = null)
{
    $sql = "UPDATE commentaire 
            SET contenu = :contenu 
            WHERE id_commentaire = :id_commentaire 
            AND (
                id_utilisateur = :id_utilisateur 
                OR id_admin = :id_admin
            )";

    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([
        ':contenu' => $contenu,
        ':id_commentaire' => $id_commentaire,
        ':id_utilisateur' => $id_utilisateur,
        ':id_admin' => $id_admin,
    ]);
}

public function getCommentaireById($id_commentaire)
{
    $sql = "SELECT * FROM commentaire WHERE id_commentaire = :id_commentaire";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([':id_commentaire' => $id_commentaire]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



    public function deleteComment($id_commentaire, $id_utilisateur, $id_admin = null)
{
    if ($id_admin !== null) {
        // الإدمن يقدر يحذف أي تعليق بلا شرط
        $sql = "DELETE FROM commentaire WHERE id_commentaire = :id_commentaire";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id_commentaire' => $id_commentaire]);
    } else {
        // المستخدم العادي يقدر يحذف غير تعليقه
        $sql = "DELETE FROM commentaire WHERE id_commentaire = :id_commentaire AND id_utilisateur = :id_utilisateur";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id_commentaire' => $id_commentaire,
            ':id_utilisateur' => $id_utilisateur,
        ]);
    }
}
}

//wait2


//wait