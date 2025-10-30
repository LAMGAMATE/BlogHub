<?php
$title = "Détail de l'article";

require_once __DIR__ ."/date_article_view.php";

ob_start();
?>

<style>
  .centered-title {
      text-align: center;
      font-weight: bold;
      font-size: 2.5rem;
      color: #0d6efd;
      margin-bottom: 1rem;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
  }
  .centered-image {
      display: block;
      margin: 0 auto 1.5rem;
      max-width: 300px;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }
  #commentaires-section {
      display: none;
  }
  .btn-group {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 1rem;
  }
  .author-info {
      text-align: center;
      color: #555;
      margin-bottom: 1rem;
      font-size: 1rem;
  }
  .author-date {
      text-align: center;
      color: #777;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
  }
  .comment-epingle {
      border: 2px solid #0d6efd;
      background-color: #e7f1ff;
  }
</style>

<div class="container py-4">

    <h2 class="centered-title"><?= htmlspecialchars($article['titre']) ?></h2>

    <p class="author-info">
    Écrit par : 
    <strong>
        <?php 
            if (!empty($article['user_nom']) || !empty($article['user_prenom'])) {
                echo htmlspecialchars($article['user_nom'] . ' ' . $article['user_prenom']);
            } elseif (!empty($article['admin_nom']) || !empty($article['admin_prenom'])) {
                echo htmlspecialchars($article['admin_nom'] . ' ' . $article['admin_prenom']);
                // نضيف كلمة ADMIN حمراء
                echo ' <span style="color: red; font-weight: bold;">(ADMIN)</span>';
            } else {
                echo "Auteur inconnu";
            }
        ?>
    </strong>
</p>

    <p class="author-date">
        Publié : <strong><?= afficherTempsRelatif($article['date_publication']) ?></strong>
    </p>

    <?php if (!empty($article['image'])): ?>
        <img src="uploads/<?= htmlspecialchars($article['image']) ?>" 
             alt="<?= htmlspecialchars($article['titre']) ?>" 
             class="centered-image" />
    <?php endif; ?>

    <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>

    <hr>

    <div class="btn-group">
        <button id="toggle-comments-btn" class="btn btn-outline-primary">
            Afficher les commentaires
        </button>

        <a href="index.php?action=blog" class="btn btn-secondary">
            ⬅ Retour au blog
        </a>
    </div>

    <div id="commentaires-section">

        <?php
        // ترتيب التعليقات: التعليقات المثبتة أولاً، ثم حسب تاريخ التعليق من الأحدث للأقدم
        usort($commentaires, function($a, $b) {
            if (!empty($a['est_epingle']) && empty($b['est_epingle'])) {
                return -1;
            }
            if (empty($a['est_epingle']) && !empty($b['est_epingle'])) {
                return 1;
            }
            // ترتيب حسب التاريخ الأحدث أول
            return strtotime($b['date_commentaire']) - strtotime($a['date_commentaire']);
        });

        $isAdmin = isset($_SESSION['admin_id']);
        $isUser = isset($_SESSION['user_id']);
        $currentAdminId = $isAdmin ? $_SESSION['admin_id'] : null;
        $currentUserId = $isUser ? $_SESSION['user_id'] : null;
        ?>

        <h4>Commentaires</h4>

        <?php if (!empty($commentaires)): ?>
            <?php foreach ($commentaires as $commentaire): ?>
                <div class="mb-3 p-3 border rounded shadow-sm <?= (!empty($commentaire['est_epingle'])) ? 'comment-epingle' : '' ?>" id="comment-<?= $commentaire['id_commentaire'] ?>">
                    <strong>
                        <?= isset($commentaire['nom_utilisateur']) ? htmlspecialchars($commentaire['nom_utilisateur']) : 'Admin' ?>
                        <?php if ($commentaire['type_utilisateur'] === 'admin'): ?>
                            <span class="badge bg-danger">admin</span>
                        <?php endif; ?>
                        <?php if (!empty($commentaire['est_epingle'])): ?>
                            <span class="badge bg-info text-dark">Épinglé</span>
                        <?php endif; ?>
                    </strong>
                    <small class="text-muted"><?= htmlspecialchars($commentaire['date_commentaire']) ?></small>

                    <p><?= nl2br(htmlspecialchars($commentaire['contenu'])) ?></p>

                    <?php
                    $commentOwnerIsAdmin = ($commentaire['type_utilisateur'] === 'admin' && $commentaire['id_admin'] == $currentAdminId);
                    $commentOwnerIsUser = ($commentaire['id_utilisateur'] == $currentUserId);
                    ?>

                    <?php if ($isAdmin): ?>
                        <?php if ($commentOwnerIsAdmin): ?>
                            <button class="btn btn-sm btn-warning btn-edit-comment" data-id="<?= $commentaire['id_commentaire'] ?>">Modifier</button>
                            <a href="index.php?action=delete_commentaire&id_commentaire=<?= $commentaire['id_commentaire'] ?>&id_article=<?= $article['id_article'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">Supprimer</a>
                        <?php else: ?>
                            <a href="index.php?action=delete_commentaire&id_commentaire=<?= $commentaire['id_commentaire'] ?>&id_article=<?= $article['id_article'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">Supprimer</a>
                        <?php endif; ?>

                        <!-- أزرار Épingler / Désépingler للإدمن -->
                        <?php if (empty($commentaire['est_epingle']) || !$commentaire['est_epingle']): ?>
                            <a href="index.php?action=epingler_commentaire&id_commentaire=<?= $commentaire['id_commentaire'] ?>&id_article=<?= $article['id_article'] ?>" 
                               class="btn btn-sm btn-info">Épingler</a>
                        <?php else: ?>
                            <a href="index.php?action=desepingler_commentaire&id_commentaire=<?= $commentaire['id_commentaire'] ?>&id_article=<?= $article['id_article'] ?>" 
                               class="btn btn-sm btn-secondary">Désépingler</a>
                        <?php endif; ?>
                    <?php elseif ($isUser): ?>
                        <?php if ($commentOwnerIsUser): ?>
                            <button class="btn btn-sm btn-warning btn-edit-comment" data-id="<?= $commentaire['id_commentaire'] ?>">Modifier</button>
                            <a href="index.php?action=delete_commentaire&id_commentaire=<?= $commentaire['id_commentaire'] ?>&id_article=<?= $article['id_article'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Voulez-vous vraiment supprimer ce commentaire ?')">Supprimer</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun commentaire pour cet article.</p>
        <?php endif; ?>

        <hr>

        <?php if ($isUser || $isAdmin): ?>
            <h5>Laisser un commentaire</h5>
            <form method="post" action="index.php?action=ajouter_commentaire">
                <input type="hidden" name="id_article" value="<?= $article['id_article'] ?>">
                <div class="mb-3">
                    <textarea name="contenu" class="form-control" rows="4" placeholder="Votre commentaire ici..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </form>
        <?php else: ?>
            <p>Vous devez <a href="index.php?action=login">vous connecter</a> pour laisser un commentaire.</p>
        <?php endif; ?>
    </div>

</div>

<script>
  const toggleBtn = document.getElementById('toggle-comments-btn');
  const commentairesSection = document.getElementById('commentaires-section');

  toggleBtn.addEventListener('click', () => {
    if (commentairesSection.style.display === 'none' || commentairesSection.style.display === '') {
      commentairesSection.style.display = 'block';
      toggleBtn.textContent = 'Cacher les commentaires';
    } else {
      commentairesSection.style.display = 'none';
      toggleBtn.textContent = 'Afficher les commentaires';
    }
  });

  function bindEditButtons() {
    document.querySelectorAll('.btn-edit-comment').forEach(button => {
      button.addEventListener('click', () => {
        const commentId = button.getAttribute('data-id');
        const commentDiv = document.getElementById('comment-' + commentId);
        const currentText = commentDiv.querySelector('p').innerText;

        commentDiv.innerHTML = `
          <form class="edit-comment-form" data-id="${commentId}">
            <textarea name="contenu" class="form-control mb-2" rows="4" required>${currentText}</textarea>
            <button type="submit" class="btn btn-sm btn-success">Sauvegarder</button>
            <button type="button" class="btn btn-sm btn-secondary btn-cancel">Annuler</button>
          </form>
        `;

        commentDiv.querySelector('.btn-cancel').addEventListener('click', () => {
          location.reload(); // رجع الحالة القديمة بإعادة تحميل الصفحة
        });

        bindEditForm(commentDiv.querySelector('form'));
      });
    });
  }

  function bindEditForm(form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();

      const commentId = form.getAttribute('data-id');
      const contenu = form.querySelector('textarea[name="contenu"]').value;
      const id_article = <?= (int)$article['id_article'] ?>;

      if (contenu.trim() === '') {
        console.error('Le contenu ne peut pas être vide.');
        return;
      }

      fetch(`index.php?action=edit_commentaire&id=${commentId}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `contenu=${encodeURIComponent(contenu)}&id_article=${id_article}`
      })
      .then(response => response.text())
      .then(data => {
        if (data === 'success') {
          location.reload(); // reload page after sauvegarde
        } else {
          console.error('Erreur lors de la sauvegarde : ' + data);
        }
      })
      .catch(err => {
        console.error('Erreur réseau : ' + err);
      });
    });
  }

  bindEditButtons();
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . "/layout.php";
?>
