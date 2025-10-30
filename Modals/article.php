<?php
require_once __DIR__ . "/../config.php";

class article
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    //back when error


    public function createArticle($titre, $contenu,$id_categorie , $imageFileOrPath, $id_utilisateur = null, $id_admin = null)
{
    $uploadDir = __DIR__ . '/../uploads/';
    $imageName = null;

    if (is_array($imageFileOrPath) && isset($imageFileOrPath['error']) && $imageFileOrPath['error'] === UPLOAD_ERR_OK) {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = pathinfo($imageFileOrPath['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('img_') . '.' . $extension;
        $uploadFilePath = $uploadDir . $imageName;

        if (!move_uploaded_file($imageFileOrPath['tmp_name'], $uploadFilePath)) {
            throw new Exception("Erreur lors du téléchargement de l'image.");
        }
    } elseif (is_string($imageFileOrPath)) {
        $imageName = basename($imageFileOrPath);
    }

    // تحديد حالة المقال حسب نوع الناشر
    $statut = ($id_admin !== null) ? 'publie' : 'en_attente';

    $stmt = $this->pdo->prepare("
        INSERT INTO article (titre, contenu, image, id_utilisateur, id_admin, id_categorie, statut)
        VALUES (:titre, :contenu, :image, :id_utilisateur, :id_admin, :id_categorie, :statut)
    ");

    $id_utilisateur = $id_utilisateur ?: null;
    $id_admin = $id_admin ?: null;

    return $stmt->execute([
        ':titre' => $titre,
        ':contenu' => $contenu,
        ':image' => $imageName,
        ':id_utilisateur' => $id_utilisateur,
        ':id_admin' => $id_admin,
        ':id_categorie' => $id_categorie,
        ':statut' => $statut
    ]);
}





    public function updateArticle($id_article, $titre, $contenu, $id_categorie)
    {
        $stmt = $this->pdo->prepare("
            UPDATE article 
            SET titre = :titre, 
                contenu = :contenu, 
                id_categorie = :id_categorie 
            WHERE id_article = :id
        ");

        $stmt->execute([
            ':titre' => $titre,
            ':contenu' => $contenu,
            ':id_categorie' => $id_categorie,
            ':id' => $id_article
        ]);
    }

    public function deleteArticle($id_article)
    {
    $stmt = $this->pdo->prepare("DELETE FROM article WHERE id_article = :id");
    return $stmt->execute([':id' => $id_article]); // ترجع true أو false
    }

    public function getAllArticlesWithComments()
{
    $sql = "
    SELECT a.*, 
           u.nom AS user_nom, u.prenom AS user_prenom,
           ad.nom AS admin_nom, ad.prenom AS admin_prenom,
           c.nom AS categorie_nom
    FROM article a
    LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
    LEFT JOIN admin ad ON a.id_admin = ad.id_admin
    LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
    WHERE a.statut = 'publie'
    ORDER BY a.date_publication DESC
";

    $stmt = $this->pdo->query($sql);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // نجيبو التعاليق لكل article
    foreach ($articles as &$article) {
        $id_article = $article['id_article'];

        $sqlComments = "
            SELECT c.*, 
                   u.nom AS user_nom, u.prenom AS user_prenom
            FROM commentaire c
            LEFT JOIN user u ON c.id_utilisateur = u.id_utilisateur
            WHERE c.id_article = ?
            ORDER BY c.date_commentaire DESC
        ";
        $stmtComments = $this->pdo->prepare($sqlComments);
        $stmtComments->execute([$id_article]);
        $article['commentaires'] = $stmtComments->fetchAll(PDO::FETCH_ASSOC);
    }

    return $articles;
}


public function getPaginatedArticles($limit, $offset)
{
    $sql = "
    SELECT a.*,
           u.nom AS user_nom, u.prenom AS user_prenom,
           ad.nom AS admin_nom, ad.prenom AS admin_prenom,
           c.nom AS categorie_nom,
           (SELECT COUNT(*) FROM commentaire com WHERE com.id_article = a.id_article) AS nb_commentaires
    FROM article a
    LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
    LEFT JOIN admin ad ON a.id_admin = ad.id_admin
    LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
    WHERE a.statut = 'publie'
    ORDER BY a.date_publication DESC
    LIMIT :limit OFFSET :offset
";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getTotalArticleCount()
{
$stmt = $this->pdo->query("SELECT COUNT(*) FROM article WHERE statut = 'publie'");
    return $stmt->fetchColumn();
}


    public function getArticleById($id)
{
    $stmt = $this->pdo->prepare("
    SELECT a.*,
           u.nom AS user_nom, u.prenom AS user_prenom,
           ad.nom AS admin_nom, ad.prenom AS admin_prenom
    FROM article a
    LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
    LEFT JOIN admin ad ON a.id_admin = ad.id_admin
    WHERE a.id_article = :id AND a.statut = 'publie'
");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


//2

public function getCommentairesByArticleId($id_article) {
    $stmt = $this->pdo->prepare("
        SELECT c.*, 
               -- الاسم الكامل حسب نوع المستخدم
               CASE 
                 WHEN c.id_admin IS NOT NULL THEN CONCAT(a.nom, ' ', a.prenom)
                 ELSE CONCAT(u.nom, ' ', u.prenom)
               END AS nom_utilisateur,
               -- نوع المستخدم
               CASE 
                 WHEN c.id_admin IS NOT NULL THEN 'admin' 
                 ELSE 'user' 
               END AS type_utilisateur
        FROM commentaire c
        LEFT JOIN user u ON c.id_utilisateur = u.id_utilisateur
        LEFT JOIN admin a ON c.id_admin = a.id_admin
        WHERE c.id_article = :id_article
        ORDER BY c.date_commentaire DESC
    ");
    $stmt->execute([':id_article' => $id_article]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




public function ajouterCommentaire($id_article, $id_utilisateur, $contenu, $id_admin) {
    $sql = "INSERT INTO commentaire (id_article, id_utilisateur, contenu, date_commentaire, id_admin) 
            VALUES (:id_article, :id_utilisateur, :contenu, NOW(), :id_admin)";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([
        ':id_article' => $id_article,
        ':id_utilisateur' => $id_utilisateur,
        ':contenu' => $contenu,
        ':id_admin' => $id_admin
    ]);
}


//forcategorie
public function getArticlesByCategorie($categorieId, $offset, $limit)
{
    $sql = "
    SELECT a.*,
           u.nom AS user_nom, u.prenom AS user_prenom,
           ad.nom AS admin_nom, ad.prenom AS admin_prenom,
           c.nom AS categorie_nom,
           (SELECT COUNT(*) FROM commentaire com WHERE com.id_article = a.id_article) AS nb_commentaires
    FROM article a
    LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
    LEFT JOIN admin ad ON a.id_admin = ad.id_admin
    LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
    WHERE a.id_categorie = :categorieId AND a.statut = 'publie'
    ORDER BY a.date_publication DESC
    LIMIT :limit OFFSET :offset
";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getArticleCountByCategorie($categorieId)
{
    $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM article WHERE id_categorie = :categorieId AND statut = 'accept'");
    $stmt->execute([':categorieId' => $categorieId]);
    return $stmt->fetchColumn();
}


//article attender
public function getPendingArticles($limit = 20, $offset = 0, $search = null)
{
    $sql = "
        SELECT a.*,
               u.nom AS user_nom, u.prenom AS user_prenom,
               ad.nom AS admin_nom, ad.prenom AS admin_prenom,
               c.nom AS categorie_nom,
               (SELECT COUNT(*) FROM commentaire com WHERE com.id_article = a.id_article) AS nb_commentaires
        FROM article a
        LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
        LEFT JOIN admin ad ON a.id_admin = ad.id_admin
        LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
        WHERE a.statut = 'en_attente'
    ";

    if ($search) {
        $sql .= " AND (a.titre LIKE :search OR a.contenu LIKE :search)";
    }

    $sql .= " ORDER BY a.date_publication DESC
              LIMIT :limit OFFSET :offset";

    $stmt = $this->pdo->prepare($sql);
    if ($search) {
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


public function updateArticleStatus($articleId, $status)
{
    $allowedStatuses = ['publie', 'refuse'];
    if (!in_array($status, $allowedStatuses)) {
        return false; // حالة غير مسموح بها
    }

    $sql = "UPDATE article SET statut = :statut WHERE id_article = :id_article";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute([':statut' => $status, ':id_article' => $articleId]);
}


//start 
public function searchArticles($searchTerm, $pageNumber, $limit, $categorieId = 0)
{
    $offset = ($pageNumber - 1) * $limit;
    $searchTerm = "%$searchTerm%";

    if ($categorieId > 0) {
        $sql = "
            SELECT a.*,
                   u.nom AS user_nom, u.prenom AS user_prenom,
                   ad.nom AS admin_nom, ad.prenom AS admin_prenom,
                   c.nom AS categorie_nom,
                   (SELECT COUNT(*) FROM commentaire com WHERE com.id_article = a.id_article) AS nb_commentaires
            FROM article a
            LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
            LEFT JOIN admin ad ON a.id_admin = ad.id_admin
            LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
            WHERE a.statut = 'publie' 
              AND a.id_categorie = :categorieId
              AND (a.titre LIKE :searchTerm OR a.contenu LIKE :searchTerm)
            ORDER BY a.date_publication DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':categorieId', $categorieId, PDO::PARAM_INT);
    } else {
        $sql = "
            SELECT a.*,
                   u.nom AS user_nom, u.prenom AS user_prenom,
                   ad.nom AS admin_nom, ad.prenom AS admin_prenom,
                   c.nom AS categorie_nom,
                   (SELECT COUNT(*) FROM commentaire com WHERE com.id_article = a.id_article) AS nb_commentaires
            FROM article a
            LEFT JOIN user u ON a.id_utilisateur = u.id_utilisateur
            LEFT JOIN admin ad ON a.id_admin = ad.id_admin
            LEFT JOIN categorie c ON a.id_categorie = c.id_categorie
            WHERE a.statut = 'publie' 
              AND (a.titre LIKE :searchTerm OR a.contenu LIKE :searchTerm)
            ORDER BY a.date_publication DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->pdo->prepare($sql);
    }

    $stmt->bindValue(':searchTerm', $searchTerm, PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getTotalSearchCount($searchTerm, $categorieId = 0)
{
    $searchTerm = "%$searchTerm%";

    if ($categorieId > 0) {
        $sql = "SELECT COUNT(*) FROM article WHERE statut = 'publie' AND id_categorie = :categorieId AND (titre LIKE :searchTerm OR contenu LIKE :searchTerm)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':categorieId' => $categorieId, ':searchTerm' => $searchTerm]);
    } else {
        $sql = "SELECT COUNT(*) FROM article WHERE statut = 'publie' AND (titre LIKE :searchTerm OR contenu LIKE :searchTerm)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':searchTerm' => $searchTerm]);
    }

    return $stmt->fetchColumn();
}



//start

public function epinglerCommentaire($id_commentaire) {
    $stmt = $this->pdo->prepare("UPDATE commentaire SET est_epingle = 1 WHERE id_commentaire = :id");
    $stmt->execute([':id' => $id_commentaire]);
}

public function desepinglerCommentaire($id_commentaire) {
    $stmt = $this->pdo->prepare("UPDATE commentaire SET est_epingle = 0 WHERE id_commentaire = :id");
    $stmt->execute([':id' => $id_commentaire]);
}



//end

}
