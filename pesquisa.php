<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/FollowController.php';

$userId = (int) $_SESSION['user_id'];
$userController = new UserController($pdo);
$followController = new FollowController($pdo);

$term = trim($_GET['q'] ?? '');
$results = [];

if ($term !== '') {
    $results = $userController->search($term, $userId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['follow_user_id'])) {
    $targetId = (int) $_POST['follow_user_id'];
    $followController->toggle($userId, $targetId);
    $url = 'pesquisa.php?q=' . urlencode($term);
    header('Location: ' . $url);
    exit;
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="post-card p-3 mb-3">
        <form class="d-flex" method="get">
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input
              type="text"
              class="form-control"
              placeholder="Busque por nome ou @usuario"
              name="q"
              value="<?= htmlspecialchars($term, ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
          <button class="btn btn-primary ms-2" type="submit">
            Buscar
          </button>
        </form>
      </div>

      <?php if ($term !== ''): ?>
        <div class="post-card p-3">
          <h2 class="h6 mb-3">
            Resultados para <span class="text-info">"<?= htmlspecialchars($term, ENT_QUOTES, 'UTF-8') ?>"</span>
          </h2>
          <?php if (empty($results)): ?>
            <p class="text-secondary mb-0">
              <i class="bi bi-info-circle me-1"></i>
              Nenhum usuário encontrado.
            </p>
          <?php else: ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($results as $user): ?>
                <li class="list-group-item bg-transparent text-light d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="avatar flex-shrink-0 bg-secondary rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-person-fill text-white"></i>
                    </div>
                    <div>
                      <div class="fw-semibold"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></div>
                      <small class="text-secondary">@<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                  </div>
                  <form method="post">
                    <input type="hidden" name="follow_user_id" value="<?= (int)$user['id'] ?>">
                    <?php $isFollowing = $followController->isFollowing($userId, (int)$user['id']); ?>
                    <button type="submit" class="btn btn-sm <?= $isFollowing ? 'btn-outline-light' : 'btn-outline-success' ?>">
                      <i class="bi <?= $isFollowing ? 'bi-person-dash' : 'bi-person-plus' ?>"></i>
                      <?= $isFollowing ? 'Deixar de seguir' : 'Seguir' ?>
                    </button>
                  </form>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>