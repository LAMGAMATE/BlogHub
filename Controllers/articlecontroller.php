<?php

require_once __DIR__ . "/../Modals/article.php"; 

class ArticleController
{
    private $articleModel;

    public function __construct()
    {
        $this->articleModel = new Article();
    }

    public function getPaginatedArticles($page = 1, $limit = 5)
{
    $offset = ($page - 1) * $limit;
    return $this->articleModel->getPaginatedArticles($limit, $offset);
}

public function getArticleCount()
{
    return $this->articleModel->getTotalArticleCount();
}

public function getArticleById($id)
{
    return $this->articleModel->getArticleById($id);
}




    public function showArticlesWithComments()
{
    $articles = $this->articleModel->getAllArticlesWithComments();
    require_once __DIR__ . "/../Views/article_with_comments_view.php";
}

public function showBlogPage()
{
    // قراءة رقم الصفحة من URL (مثلاً index.php?page=blog&p=2)
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $limit = 5;  // عدد المقالات في كل صفحة

    // جلب المقالات المحددة للصفحة
    $articles = $this->getPaginatedArticles($page, $limit);

    // حساب العدد الإجمالي للمقالات لمعرفة عدد الصفحات
    $totalArticles = $this->getArticleCount();
    $totalPages = ceil($totalArticles / $limit);

    // استدعاء ملف العرض وتمرير المتغيرات الضرورية
    require_once __DIR__ . "/../Views/blog_list_view.php";
}





 public function createArticle($titre, $contenu,$id_categorie,$imageName, $id_utilisateur, $id_admin)
{
    // هنا فقط نستقبل اسم الصورة ونمرره للنموذج
    // لا نرفع الصورة هنا، لأن رفعها صار في مكان آخر (مثلاً في الكنترولر)

    return $this->articleModel->createArticle($titre, $contenu,$id_categorie , $imageName, $id_utilisateur, $id_admin);
}

public function getTotalArticleCount() {
        return $this->articleModel->getTotalArticleCount();
    }



    /*public function updateArticle($id_article, $titre, $contenu, $id_categorie, $id_utilisateur)
    {
        $this->articleModel->updateArticle($id_article, $titre, $contenu, $id_categorie, $id_utilisateur);
        require_once __DIR__ . "/../Views/updateviewarticle.php";
    }*/

    public function deleteArticle($id_article)
    {
        return $this->articleModel->deleteArticle($id_article);
        
    }


    //new

    public function getCommentairesByArticleId($id_article) {
    return $this->articleModel->getCommentairesByArticleId($id_article);
}

public function ajouterCommentaire($id_article, $id_utilisateur, $contenu, $id_admin) {
    return $this->articleModel->ajouterCommentaire($id_article, $id_utilisateur, $contenu, $id_admin);
}


//for categorie
public function getPaginatedArticlesByCategorie($categorieId, $pageNumber, $limit) {
        $offset = ($pageNumber - 1) * $limit;
        return $this->articleModel->getArticlesByCategorie($categorieId, $offset, $limit);
    }

    public function getTotalArticleCountByCategorie($categorieId) {
        return $this->articleModel->getArticleCountByCategorie($categorieId);
    }

//pending 

public function showPendingArticles($page = 1, $limit = 5)
{
    $offset = ($page - 1) * $limit;
    $search = isset($_GET['search']) ? trim($_GET['search']) : null;

    $pendingArticles = $this->articleModel->getPendingArticles($limit, $offset, $search);

    require_once __DIR__ . "/../Views/pending_articles_view.php";
}


public function updateArticleStatus($articleId, $status)
{
    // يفترض أن لديك دالة في الـ model لتحديث الحالة
    $this->articleModel->updateArticleStatus($articleId, $status);
}


public function searchArticles($searchTerm, $pageNumber, $limit, $categorieId = 0){
    return $this->articleModel->searchArticles($searchTerm, $pageNumber, $limit, $categorieId);

}


public function getTotalSearchCount($searchTerm, $categorieId = 0){
        return $this->articleModel->getTotalSearchCount($searchTerm, $categorieId = 0);

}



public function epinglerCommentaire($id_commentaire){
    return $this->articleModel->epinglerCommentaire($id_commentaire);
}

public function desepinglerCommentaire($id_commentaire){
    return $this->articleModel->desepinglerCommentaire($id_commentaire);
}


}
