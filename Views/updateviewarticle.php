<?php
$title = "Modifier l'article";

ob_start();
?>

<h2>Modifier l'article</h2>

<?php if (!empty($article)) : ?>
    <form action="?action=updateArticle" method="POST">
        <input type="hidden" name="id_article" value="<?= htmlspecialchars($article['id_article']) ?>">

        <div>
            <label for="titre">Titre :</label><br>
            <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($article['titre']) ?>" required>
        </div>

        <div>
            <label for="contenu">Contenu :</label><br>
            <textarea name="contenu" id="contenu" rows="6" required><?= htmlspecialchars($article['contenu']) ?></textarea>
        </div>

        <div>
            <label for="id_categorie">Catégorie :</label><br>
            <input type="number" name="id_categorie" id="id_categorie" value="<?= htmlspecialchars($article['id_categorie']) ?>">
        </div>

        <div>
            <button type="submit" name="update">Mettre à jour</button>
        </div>
    </form>
<?php else : ?>
    <p>Aucun article trouvé à modifier.</p>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
