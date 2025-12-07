<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/UserController.php';

$userId = (int) $_SESSION['user_id'];
$userController = new UserController($pdo);
$user = $userController->getCurrentUser($userId);

$errors = [];
$successMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $userController->updateProfile($userId, $_POST, $_FILES['avatar'] ?? null);
    if ($res['success']) {
        $successMessage = "Perfil atualizado com sucesso.";
        $user = $userController->getCurrentUser($userId);
    } else {
        $errors = $res['errors'];
    }
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="post-card p-4">
        <h1 class="h5 mb-3"><i class="bi bi-person-circle me-2"></i>Meu perfil</h1>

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
          <div class="alert alert-success py-2">
            <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <div class="text-center mb-3">
            <img
                  src="https://upload.wikimedia.org/wikipedia/pt/b/bf/SpongeBob_SquarePants_personagem.png"
                  class="avatar flex-shrink-0"
                  alt="Avatar"
              >
            <div>
              <label class="btn btn-sm btn-outline-light mt-1">
                <i class="bi bi-camera"></i> Alterar foto
                <input type="file" name="avatar" class="d-none" accept="image/*">
              </label>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="name">Nome completo</label>
            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="username">Nome de usuário</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="birth_date">Data de nascimento</label>
            <input type="date" id="birth_date" name="birth_date" class="form-control" value="<?= htmlspecialchars($user['birth_date'], ENT_QUOTES, 'UTF-8') ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="gender">Gênero</label>
            <select id="gender" name="gender" class="form-select" required>
              <option value="Feminino" <?= $user['gender'] === 'Feminino' ? 'selected' : '' ?>>Feminino</option>
              <option value="Masculino" <?= $user['gender'] === 'Masculino' ? 'selected' : '' ?>>Masculino</option>
              <option value="Outro" <?= $user['gender'] === 'Outro' ? 'selected' : '' ?>>Outro</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-100 mt-2">
            <i class="bi bi-save"></i> Salvar alterações
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
