<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/PostController.php';
require_once __DIR__ . '/controllers/UserController.php';

$userId = (int) $_SESSION['user_id'];

$postController = new PostController($pdo);
$userController = new UserController($pdo);

$errors = [];
$successMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['content'])) {
        $res = $postController->createPost($userId, $_POST['content']);
        if (!$res['success']) {
            $errors[] = $res['message'];
        } else {
            $successMessage = "Post criado com sucesso.";
        }
    } elseif (isset($_POST['like_post_id'])) {
        $postId = (int) $_POST['like_post_id'];
        $postController->toggleLike($postId, $userId);
        header('Location: feed.php');
        exit;
    }
}

$feed = $postController->getFeed($userId);
$currentUser = $userController->getCurrentUser($userId);

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-4 d-none d-lg-block">
      <div class="post-card p-3 mb-3">
        <div class="d-flex align-items-center gap-3">
          <img
                  src="https://upload.wikimedia.org/wikipedia/pt/b/bf/SpongeBob_SquarePants_personagem.png"
                  class="avatar flex-shrink-0"
                  alt="Avatar"
              >
          <div>
            <h2 class="h6 mb-1"><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?></h2>
            <small class="text-secondary">@<?= htmlspecialchars($currentUser['username'], ENT_QUOTES, 'UTF-8') ?></small>
          </div>
        </div>
      </div>
      <div class="post-card p-3">
        <h2 class="h6 mb-2">Atalhos</h2>
        <ul class="list-unstyled mb-0 small">
          <li class="mb-2"><i class="bi bi-person-circle me-2"></i><a href="perfil.php">Editar perfil</a></li>
          <li class="mb-2"><i class="bi bi-search me-2"></i><a href="pesquisa.php">Encontrar pessoas</a></li>
          <li><i class="bi bi-box-arrow-right me-2"></i><a href="logout.php">Sair</a></li>
        </ul>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="post-card p-3 mb-3">
        <h2 class="h6 mb-3"><i class="bi bi-pencil-square me-2"></i>Escreva algo novo</h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger py-2">
            <ul class="mb-0">
              <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
          <div class="alert alert-success py-2 mb-2">
            <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <textarea
              name="content"
              class="form-control"
              rows="3"
              placeholder="Compartilhe o que está acontecendo..."
            ><?= htmlspecialchars($_POST['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
          </div>
          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-send"></i> Publicar
            </button>
          </div>
        </form>
      </div>

      <?php if (empty($feed)): ?>
        <div class="post-card p-3 text-center text-secondary">
          <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
          <p class="mb-0">Nenhum post ainda. Siga pessoas ou publique algo para começar.</p>
        </div>
      <?php else: ?>
        <?php foreach ($feed as $post): ?>
          <article class="post-card p-3 mb-3">
            <div class="d-flex align-items-start gap-3">
              <img
                  src="https://upload.wikimedia.org/wikipedia/pt/b/bf/SpongeBob_SquarePants_personagem.png"
                  class="avatar flex-shrink-0"
                  alt="Avatar"
              >

              <div class="w-100">
                <header class="d-flex justify-content-between align-items-start mb-1">
                  <div>
                    <strong><?= htmlspecialchars($post['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="text-secondary small ms-1">@<?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></span>
                  </div>
                  <small class="text-secondary">
                    <i class="bi bi-clock me-1"></i>
                    <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?>
                  </small>
                </header>
                <p class="mb-2"><?= nl2br(htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8')) ?></p>
                <form method="post" class="d-inline">
                  <input type="hidden" name="like_post_id" value="<?= (int)$post['id'] ?>">
                  <button type="submit" class="btn btn-sm <?= $post['liked_by_me'] ? 'text-success' : 'text-light' ?> d-inline-flex align-items-center gap-1">
                    <i class="bi <?= $post['liked_by_me'] ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                    <span><?= (int)$post['likes'] ?></span>
                  </button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
