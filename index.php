<?php
session_start();
require_once __DIR__ . "/Controllers/articlecontroller.php";
require_once __DIR__ . "/Controllers/usercontroller.php";
require_once __DIR__ . "/Controllers/admincontroller.php";
require_once __DIR__ . "/Controllers/categoriecontroller.php";
require_once __DIR__ . "/Controllers/commentairecontroller.php";

// Get the action from the URL
$action = $_GET['action'] ?? 'home';

// Default controller and method 
$controller_user = new UserController(); 
$articleController = new ArticleController();    
$commentaireController = new CommentaireController();
$categorieController = new CategorieController();
$AdminController1 = new AdminController();

// Handle routing
switch ($action) {
    case "Acceuil":
    require_once __DIR__ . "/Views/Accueil.php";
    break;


    case "partners":
    require_once __DIR__ . "/Views/partnerView.php";
    break;

    case "about":
    require_once __DIR__ . "/Views/aboutView.php";
    break;


    case "contactUS":
    require_once __DIR__ . "/Views/contactUS_View.php";
    break;


    case "manage_article":
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $articleController->showPendingArticles($page);
    exit();


    
    case "update_article_status":
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $articleId = $_POST['article_id'] ?? null;
        $status = $_POST['status'] ?? null;

        if ($articleId && in_array($status, ['publie', 'refuse'])) {
            $articleController->updateArticleStatus($articleId, $status);
        }
    }
    header("Location: ?action=manage_article");
    exit();


        



    case "delete_article":
        if (!isset($_SESSION['admin_id']) || !$_SESSION['admin_id']) {
            header("Location: index.php?action=afficher_admin&error=not_logged_in");
            exit();
        }

        if (isset($_GET['id'])) {
            $id_article = (int)$_GET['id'];
            $result = $articleController->deleteArticle($id_article);
            if ($result) {
                header("Location: index.php?action=blog&message=article_deleted");
            } else {
                header("Location: index.php?action=blog&error=delete_failed");
            }
            exit();
        }
        break;


    case "afficher_admin":
        require_once __DIR__ . "/Views/adminLoginView.php";
        break;


    case "login_admin":
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST["email"];
        $password_admin = $_POST["mot_de_passe"];
        $login_admin = $AdminController1->login_admin($email,$password_admin);
        if($login_admin){
            require_once __DIR__ . "/Views/adminProfileView.php";
        } else {
            $error = "Incorrect email or mot de passe";
            header("Location: index.php?action=login_admin&error=1"); 
            exit();
        }
    } else {
        require_once __DIR__ . "/Views/adminLoginView.php"; 
    }
    break;

    case "admin_profile":
        require_once __DIR__ ."/Views/adminProfileView.php";
        break;

    

    
   case 'blog':
    $pageNumber = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $limit = 5;

    $categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
    $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

    if ($searchTerm !== '') {
        
        $articles = $articleController->searchArticles($searchTerm, $pageNumber, $limit, $categorieId);
        $totalArticles = $articleController->getTotalSearchCount($searchTerm, $categorieId);
    } else if ($categorieId > 0) {
        $articles = $articleController->getPaginatedArticlesByCategorie($categorieId, $pageNumber, $limit);
        $totalArticles = $articleController->getTotalArticleCountByCategorie($categorieId);
    } else {
        $articles = $articleController->getPaginatedArticles($pageNumber, $limit);
        $totalArticles = $articleController->getTotalArticleCount();
    }

    $totalPages = ceil($totalArticles / $limit);

    $categorieController = new CategorieController();
    $categories = $categorieController->getAllCategories();

    require_once "Views/blog_list_view.php";
    break;






    case 'categories_list':
    $categories = $categorieController->getAllCategories();
    require_once __DIR__ . "/Views/ajouter_article_view.php";
    break;
    
    //start 
    case 'ajouter_article':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = $_POST['titre'] ?? '';
        $contenu = $_POST['contenu'] ?? '';
        $id_categorie = $_POST['id_categorie'] ?? '';
        $id_utilisateur = $_SESSION['user_id'] ?? null;
        $id_admin = $_SESSION["admin_id"] ?? null;

        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image']['tmp_name'];
            $originalName = basename($_FILES['image']['name']);
            $uploadDir = __DIR__ . '/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $newFileName = time() . '_' . $originalName;
            $targetFile = $uploadDir . $newFileName;

            if (move_uploaded_file($tmpName, $targetFile)) {
                $imageName = $newFileName;
            } else {
                echo "Erreur lors du chargement de l'image.";
                exit;
            }
        } else {
            echo "Image est requise.";
            exit;
        }

        if ($titre && $contenu && $id_categorie && ($id_utilisateur || $id_admin)) {
            $success = $articleController->createArticle($titre, $contenu, $id_categorie, $imageName, $id_utilisateur, $id_admin);

            if ($success) {
                if (isset($_SESSION['admin_id'])) {
                    header("Location: index.php?action=ajouter_article&published=1");
                } else {
                    header("Location: index.php?action=ajouter_article&pending=1");
                }
                exit();
            } else {
                echo "Erreur lors de la création de l'article.";
            }
        } else {
            echo "Veuillez remplir tous les champs.";
        }
    } else {
        $categories = $categorieController->getAllCategories();
        require_once __DIR__ . "/Views/ajouter_article_view.php";
    }
    break;



    //start
    case 'epingler_commentaire':
    if (isset($_GET['id_commentaire']) && isset($_GET['id_article']) && isset($_SESSION['admin_id'])) {
        $id_commentaire = $_GET['id_commentaire'];
        $id_article = $_GET['id_article'];
        $articleController->epinglerCommentaire($id_commentaire);
        header("Location: index.php?action=detail_article&id=$id_article");
        exit;
    }
    break;

case 'desepingler_commentaire':
    if (isset($_GET['id_commentaire']) && isset($_GET['id_article']) && isset($_SESSION['admin_id'])) {
        $id_commentaire = $_GET['id_commentaire'];
        $id_article = $_GET['id_article'];
        $articleController->desepinglerCommentaire($id_commentaire);
        header("Location: index.php?action=detail_article&id=$id_article");
        exit;
    }
    break;



    


    //end

    //end
    case 'detail_article':
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $article = $articleController->getArticleById($id);
        if ($article) {
            $commentaires = $articleController->getCommentairesByArticleId($id);
            require_once "Views/detail_article_view.php";
        } else {
            echo "Article non trouvé.";
        }
    } else {
        echo "ID d'article manquant.";
    }
    break;
 


    //pour ajouter_commentaire :
    case 'ajouter_commentaire':
    if ((isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) 
    && isset($_POST['id_article'], $_POST['contenu'])) {

    $id_article = (int)$_POST['id_article'];
    $contenu = trim($_POST['contenu']);
    
    $id_utilisateur = $_SESSION['user_id'] ?? null;
    $id_admin = $_SESSION['admin_id'] ?? null;

    if ($contenu !== '') {
        $success = $articleController->ajouterCommentaire($id_article, $id_utilisateur, $contenu, $id_admin);
        if ($success) {
            header("Location: index.php?action=detail_article&id=$id_article");
            exit();
        } else {
            echo "Erreur lors de l'ajout du commentaire.";
        }
    } else {
        echo "Le contenu du commentaire ne peut pas être vide.";
    }
} else {
    echo "Vous devez être connecté pour commenter.";
}
break;




    //edit commentaire :

    case 'edit_commentaire':
    session_start();
    if ((isset($_SESSION['user_id']) || isset($_SESSION['admin_id']))
        && isset($_GET['id'], $_POST['contenu'], $_POST['id_article'])) {
        
        $id_commentaire = (int)$_GET['id'];
        $id_utilisateur = $_SESSION['user_id'] ?? null;
        $id_admin = $_SESSION['admin_id'] ?? null;
        $contenu = trim($_POST['contenu']);

        if ($contenu !== '') {
            $commentaireController->updateCommentaire($id_commentaire,$contenu, $id_utilisateur, $id_admin);
            header("Location: index.php?action=detail_article&id=" . (int)$_POST['id_article']);
            exit();
        } else {
            echo "Le contenu ne peut pas être vide.";
        }
    } else {
        echo "Vous devez être connecté pour modifier un commentaire ou les données sont manquantes.";
    }
    break;




case 'delete_commentaire':
    if ((isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) 
    && isset($_GET['id_commentaire'], $_GET['id_article'])) {
    
    $id_commentaire = (int)$_GET['id_commentaire'];
    $id_article = (int)$_GET['id_article'];
    
    $id_utilisateur = $_SESSION['user_id'] ?? 0;
    $id_admin = $_SESSION['admin_id'] ?? null;

    $commentaireController->deleteCommentaire($id_commentaire, $id_utilisateur, $id_article, $id_admin);

} else {
    echo "Vous devez être connecté pour supprimer un commentaire.";
}
    break;




    case "user_profile" :
        require_once __DIR__ . "/Views/userProfileView.php";
        exit();


    case "home":
        require_once __DIR__ . "/Views/Accueil.php";
        exit();


    case "create_user": // Affiche formulaire d'inscription
    require_once __DIR__ . "/Views/userCreatedView.php";
    exit();

    case "create_account_user": 
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mtp = $_POST["mot_de_passe"];

    $controller_user->createUser($nom, $prenom, $email, $mtp);

    // Passer un message de succès par URL
    header("Location: index.php?action=login&success=1");
    exit();

   case "login": // Affiche le formulaire de connexion
    $successMessage = "";
    if (isset($_GET['success']) && $_GET['success'] == 1) {
        $successMessage = "✅ Votre compte a été créé avec succès.";
    }

    require_once __DIR__ . "/Views/userLoginView.php";
    break;

  
case "login_user":
    if (!empty($_POST['email']) && !empty($_POST['mot_de_passe'])) {
        $email = $_POST['email'];
        $mot_de_passe = $_POST['mot_de_passe'];

        $user = $controller_user->login($email, $mot_de_passe);

        if($user){
            $_SESSION["user"] = $user['prenom'];
            $_SESSION["user1"] = $user['nom'] ?? '';
            header("Location: index.php?action=user_profile");
            exit();
        } else {
            header("Location: index.php?action=login&error=1");
            exit();
        }
    } 
    break;





    case "update_profile"://pour afficher formulaire de mettre a jour
        require_once __DIR__ ."/Views/userUpdatedView.php";
        exit();




    case "update_user1"://update informations user
    $id = $_POST["id"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $mtp = $_POST["mot_de_passe"];

    $controller_user->updateUser($id, $nom, $prenom, $email, $mtp);

    $updatedUser = $controller_user->getUserById($id); 

    
    if ($updatedUser) {
        $_SESSION["user"] = $updatedUser["nom"];
        $_SESSION["user1"] = $updatedUser["prenom"];
        $_SESSION["user_id"] = $updatedUser["id_utilisateur"];
    }

    require_once __DIR__ . "/Views/userProfileView.php";
    exit();
    
    

    case "delete_account"://pour delete account
    if (isset($_SESSION['user_id'])) {
        require_once __DIR__ . "/Views/confirmDeleteView.php"; 
    } else {
        header("Location: index.php?action=login");
        exit;
    }
    break;

case "confirm_delete_account":
    if (isset($_SESSION['user_id']) && isset($_POST['password'])) {
        require_once __DIR__ . "/Controllers/UserController.php";
        $userController = new UserController();
        $success = $userController->deleteUserByIdWithPassword($_SESSION['user_id'], $_POST['password']);

        if ($success) {
            session_destroy();
            header("Location: index.php?action=account_deleted");
            exit;
        } else {
            $error = "Mot de passe incorrect. Veuillez reessayer.";
            require_once __DIR__ . "/Views/confirmDeleteView.php";
        }
    } else {
        header("Location: index.php?action=login");
        exit;
    }
    break;

case 'account_deleted':
    $title = "Compte Supprimé";
    $message = "<div style='color: green; font-weight: bold; padding: 15px; border: 1px solid green; background-color: #e6ffe6;'>Votre compte a été supprimé avec succès.</div>";
    require_once __DIR__ . "/Views/accountDeletedView.php";
    break;

    

    
    
     case "logout":
        session_unset();
        session_destroy();
        require_once __DIR__ . "/Views/userLoginView.php";
        exit();



    default:
        require_once __DIR__ ."/Views/header.php"; 
        require_once __DIR__ ."/Views/Acceuil.php";
        require_once __DIR__ ."/Views/footer.php";
        break;
}
