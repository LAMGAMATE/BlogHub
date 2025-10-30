<?php
$title = "Articles en attente";
ob_start();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container my-5">
    <h1 class="mb-4">Articles en attente</h1>

    <!-- 🔍 Formulaire de recherche -->
    <form method="get" class="mb-4 d-flex gap-2">
        <input type="hidden" name="action" value="manage_article">
        <input type="text" name="search" class="form-control" placeholder="🔍 Rechercher un article..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" class="btn btn-primary">Chercher</button>
    </form>

    <?php if (!empty($pendingArticles)): ?>
        <?php foreach ($pendingArticles as $article): ?>
            <div class="card mb-3 shadow-sm">
                <div class="row g-0 align-items-center">
                    <!-- صورة المنشور -->
                    <div class="col-md-3 text-center">
                        <?php if (!empty($article['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($article['image']) ?>" 
                                 alt="Image de l'article" 
                                 class="img-fluid rounded" 
                                 style="max-height: 120px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/150x120?text=No+Image" 
                                 alt="Pas d'image" 
                                 class="img-fluid rounded">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($article['titre']) ?></h5>
                            <p class="card-text"><?= nl2br(htmlspecialchars(substr($article['contenu'], 0, 300))) ?>...</p>
                            <p class="card-text"><small class="text-muted">Publié par <?= htmlspecialchars($article['user_nom']) ?></small></p>

                            <!-- Formulaire d'actions -->
                            <form method="post" action="?action=update_article_status" class="d-flex gap-2">
                                <input type="hidden" name="article_id" value="<?= $article['id_article'] ?>">
                                <button type="submit" name="status" value="publie" class="btn btn-success">✅ Accepter</button>
                                <button type="submit" name="status" value="refuse" class="btn btn-danger">❌ Refuser</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun article en attente.</p>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
