<?php

require_once __DIR__ . "/../Modals/commentaire.php";

class CommentaireController
{
    private $commentaireModel;

    public function __construct()
    {
        $this->commentaireModel = new Commentaire();
    }

    /*public function getAllCommentaires()
    {
        $commentaires = $this->commentaireModel->getAllCommentaires();
        require_once __DIR__ . "/../Views/commentaireListView.php"; 
    }
*/
    public function createCommentaire($contenu, $id_utilisateur, $id_article)
    {
        $this->commentaireModel->createCommentaire($contenu, $id_utilisateur, $id_article);
        require_once __DIR__ . "/../Views/commentaireCreatedView.php"; 
    }

    public function updateCommentaire($id_commentaire,$contenu,$id_utilisateur = null, $id_admin = null)
{
    $success = $this->commentaireModel->updateCommentaire($id_commentaire, $contenu, $id_utilisateur, $id_admin);
    if ($success) {
        header("Location: index.php?action=detail_article"); // ممكن تزود id المقال هنا إذا عندك
        exit();
    } else {
        echo "Erreur: impossible de modifier ce commentaire.";
    }
}

    public function deleteCommentaire($id_commentaire, $id_utilisateur, $id_article, $id_admin = null)
{
    $success = $this->commentaireModel->deleteComment($id_commentaire, $id_utilisateur, $id_admin);
    if ($success) {
        header("Location: index.php?action=detail_article&id=$id_article");
        exit();
    } else {
        echo "Erreur: impossible de supprimer ce commentaire.";
    }
}
}
