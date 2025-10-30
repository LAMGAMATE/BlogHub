<?php
$title = "Blog";
ob_start();
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 animate__animated animate__fadeInDown">
        <h2 class="text-primary fw-bold m-0">📚 Blog - Articles</h2>
        <a href="index.php?action=categories_list" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Ajouter une article
        </a>
    </div>

    <!-- Formulaire de Recherche -->
    <form method="get" action="index.php" class="mb-3 d-flex justify-content-center animate__animated animate__fadeIn">
        <input type="hidden" name="action" value="blog">
        <input type="text" name="search" class="form-control w-50 me-2" placeholder="Rechercher un article..." 
               value="<?= isset($searchTerm) ? htmlspecialchars($searchTerm) : '' ?>" required>
        <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
    </form>

    <!-- Select Catégorie -->
    <form method="get" action="index.php" class="mb-4 d-flex justify-content-center animate__animated animate__fadeIn">
        <input type="hidden" name="action" value="blog">
        <select name="categorie" class="form-select w-auto" onchange="this.form.submit()">
            <option value="0">-- Tous les catégories --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id_categorie'] ?>" <?= (isset($categorieId) && $categorieId === (int)$cat['id_categorie']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php 
    if (!empty($articles)) {
        foreach ($articles as $article): ?>
            <div class="card mb-4 shadow-sm animate__animated animate__fadeInUp">
                <div class="card-body">
                    <h4><?= htmlspecialchars($article['titre']) ?></h4>

                    <p class="mb-1">
                        <small>
                            Écrit par : 
                            <strong>
                                <?php 
                                $userNom = trim(($article['user_nom'] ?? '') . ' ' . ($article['user_prenom'] ?? ''));
                                $adminNom = trim(($article['admin_nom'] ?? '') . ' ' . ($article['admin_prenom'] ?? ''));
                                if (!empty($userNom)) {
                                    echo htmlspecialchars($userNom);
                                } elseif (!empty($adminNom)) {
                                    echo htmlspecialchars($adminNom) . ' <span style="color: red; font-weight: bold;">ADMIN</span>';
                                } else {
                                    echo "Auteur inconnu";
                                }
                                ?>
                            </strong>
                        </small>
                    </p>

                    <p class="mb-2">
                        <small>
                        <?php
                        $datePub = strtotime($article['date_publication']);
                        $todayStart = strtotime("today");
                        $yesterdayStart = strtotime("yesterday");

                        if ($datePub >= $todayStart) {
                            echo "Publié : Aujourd'hui à " . date('H:i', $datePub);
                        } elseif ($datePub >= $yesterdayStart && $datePub < $todayStart) {
                            echo "Publié : Hier à " . date('H:i', $datePub);
                        } else {
                            echo "Publié le : " . date('d/m/Y', $datePub);
                        }
                        ?>
                        </small>
                    </p>

                    <p><?= nl2br(htmlspecialchars(substr($article['contenu'], 0, 200))) ?>...</p>

                    <p><i class="bi bi-chat-dots text-secondary"></i> <?= (int)$article['nb_commentaires'] ?> Commentaire(s)</p>

                    <a href="index.php?action=detail_article&id=<?= (int)$article['id_article'] ?>" class="btn btn-outline-primary">Lire plus</a>

                    <?php if (isset($_SESSION['admin_id']) && $_SESSION['admin_id']): ?>
                        <a href="index.php?action=delete_article&id=<?= (int)$article['id_article'] ?>" 
                           class="btn btn-danger ms-2"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                            Supprimer
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach;
    } else {
        echo '<div class="alert alert-warning animate__animated animate__fadeIn">Aucun article trouvé.</div>';
    }
    ?>

    <!-- Pagination -->
    <nav aria-label="Pagination" class="animate__animated animate__fadeInUp">
        <ul class="pagination justify-content-center">
            <?php 
            for ($i = 1; $i <= $totalPages; $i++) {
                $link = "index.php?action=blog&p=$i";
                if ($categorieId > 0) {
                    $link .= "&categorie=$categorieId";
                }
                if (!empty($searchTerm)) {
                    $link .= "&search=" . urlencode($searchTerm);
                }
                ?>
                <li class="page-item <?= ($i === $pageNumber) ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $link ?>"><?= $i ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>
</div>

<!-- CSS + Animate.css -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

<style>
    h2 {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 2rem;
    }

    .card {
        background: #ffffff;
        border-radius: 12px;
        transition: 
            transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
            box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1),
            background 0.4s ease;
        cursor: pointer;
        will-change: transform, box-shadow, background;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, #6a11cb, #2575fc, #6a11cb, #2575fc);
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
        opacity: 0;
        transition: opacity 0.5s ease;
        border-radius: 12px;
        z-index: 0;
    }

    .card:hover::before {
        opacity: 0.25;
    }

    .card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 20px 40px rgba(101, 68, 255, 0.6);
        background: #f5f7ff;
        z-index: 10;
    }

    .card:hover .card-body {
        position: relative;
        z-index: 1;
    }

    @keyframes gradientShift {
        0% {background-position: 0% 50%;}
        50% {background-position: 100% 50%;}
        100% {background-position: 0% 50%;}
    }

    .btn-success {
        transition: 0.3s ease;
    }

    .btn-success:hover {
        background-color: #198754;
        transform: scale(1.05);
    }

    .form-select {
        min-width: 220px;
    }
</style>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
