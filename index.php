<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: feed.php');
    exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/AuthController.php';

$auth = new AuthController($pdo);
$errors = [];
$success = $_GET['registered'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($res['success']) {
        header('Location: feed.php');
        exit;
    } else {
        $errors = $res['errors'];
    }
}

$emailValue = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');

require __DIR__ . '/includes/header.php';
?>
<div class="container d-flex align-items-center justify-content-center py-5">
  <div class="col-12 col-md-8 col-lg-5">
    <div class="auth-card p-4 p-md-5 shadow">
      <div class="d-flex align-items-center mb-3 gap-2">
        <i class="bi bi-hexagon-fill fs-3 text-success"></i>
        <div>
          <h1 class="h4 mb-0">Bem-vindo(a)</h1>
          <small class="text-secondary">Acesse sua conta para ver o feed</small>
        </div>
      </div>

      <?php if ($success): ?>
        <div class="alert alert-success py-2">
          Cadastro realizado com sucesso! Faça login para continuar.
        </div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger py-2">
          <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="mb-3">
          <label for="email" class="form-label">E-mail</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-at"></i></span>
            <input
              type="email"
              class="form-control"
              id="email"
              name="email"
              value="<?= $emailValue ?>"
              required
            >
          </div>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Senha</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
              required
            >
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-2">
          <i class="bi bi-door-open"></i> Entrar
        </button>
      </form>

      <div class="mt-4 text-center">
        <span class="text-secondary">Ainda não tem conta?</span>
        <a href="cadastro.php" class="fw-semibold">Criar conta</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
