<?php
$title = "Ajouter un article";
ob_start();
?>

<div class="container py-4">

<?php if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])): ?>
    <div class="alert alert-warning" role="alert">
        Veuillez vous connecter avec votre compte avant d'ajouter un article.
    </div>
<?php else: ?>

    <?php if (isset($_GET['pending']) && $_GET['pending'] == 1 && isset($_SESSION['user_id'])): ?>
        <div class="alert alert-success" role="alert">
            Merci ! Votre article a été soumis et est en attente de validation.
        </div>
    <?php elseif (isset($_GET['published']) && $_GET['published'] == 1 && isset($_SESSION['admin_id'])): ?>
        <div class="alert alert-success" role="alert">
            Votre article a été publié avec succès.
        </div>
    <?php endif; ?>

    <h2>Ajouter un nouvel article</h2>

    <form method="post" action="index.php?action=ajouter_article" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" name="titre" id="titre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="contenu" class="form-label">Contenu</label>
            <textarea name="contenu" id="contenu" class="form-control" rows="6" required></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
        </div>

        <div class="mb-3">
            <label for="id_categorie" class="form-label">Catégorie</label>
            <select name="id_categorie" id="id_categorie" class="form-select" required>
                <option value="">-- Choisissez une catégorie --</option>
                <?php
                foreach ($categories as $categorie) {
                    echo '<option value="' . htmlspecialchars($categorie['id_categorie']) . '">'
                        . htmlspecialchars($categorie['nom']) .
                        '</option>';
                }
                ?>
            </select>
        </div>

        <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($_SESSION['user_id'] ?? $_SESSION['admin_id']) ?>">

        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
<?php endif; ?>

</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
