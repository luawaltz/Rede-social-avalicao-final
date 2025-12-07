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
$old = $_POST ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $auth->register($_POST);
    if ($res['success']) {
        header('Location: index.php?registered=1');
        exit;
    } else {
        $errors = $res['errors'];
    }
}

function old($key) {
    return htmlspecialchars($_POST[$key] ?? '', ENT_QUOTES, 'UTF-8');
}

require __DIR__ . '/includes/header.php';
?>
<div class="container d-flex align-items-center justify-content-center py-5">
  <div class="col-12 col-lg-8">
    <div class="auth-card p-4 p-md-5 shadow">
      <div class="d-flex align-items-center mb-3 gap-2">
        <i class="bi bi-people-fill fs-3 text-success"></i>
        <div>
          <h1 class="h4 mb-0">Criar nova conta</h1>
          <small class="text-secondary">Preencha seus dados para participar da comunidade</small>
        </div>
      </div>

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
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="name">Nome completo</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="name" id="name" class="form-control" value="<?= old('name') ?>" required>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="username">Nome de usuário</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
              <input type="text" name="username" id="username" class="form-control" value="<?= old('username') ?>" required>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="email">E-mail</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-at"></i></span>
              <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" required>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="birth_date">Data de nascimento</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
              <input type="date" name="birth_date" id="birth_date" class="form-control" value="<?= old('birth_date') ?>" required>
            </div>
          </div>
          <div class="col-md-12">
            <label class="form-label" for="gender">Gênero</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
              <select name="gender" id="gender" class="form-select" required>
                <option value="">Selecione</option>
                <option value="Feminino" <?= (old('gender') === 'Feminino') ? 'selected' : '' ?>>Feminino</option>
                <option value="Masculino" <?= (old('gender') === 'Masculino') ? 'selected' : '' ?>>Masculino</option>
                <option value="Outro" <?= (old('gender') === 'Outro') ? 'selected' : '' ?>>Outro</option>
              </select>
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password">Senha</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
              <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="form-text text-secondary">
              Mínimo 6 caracteres, com pelo menos 1 letra maiúscula e 1 número.
            </div>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password_confirm">Confirmar senha</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
              <input type="password" name="password_confirm" id="password_confirm" class="form-control" required>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-4">
          <i class="bi bi-check2-circle"></i> Criar conta
        </button>
      </form>

      <div class="mt-4 text-center">
        <span class="text-secondary">Já tem uma conta?</span>
        <a href="index.php" class="fw-semibold">Entrar</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
