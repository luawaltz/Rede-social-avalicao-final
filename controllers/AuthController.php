<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private PDO $pdo;
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function login(string $email, string $password): array
    {
        $errors = [];

        if (empty($email) || empty($password)) {
            $errors[] = "Preencha e-mail e senha.";
            return ['success' => false, 'errors' => $errors];
        }

        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Informe um e-mail válido.";
            return ['success' => false, 'errors' => $errors];
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = "E-mail ou senha inválidos.";
            return ['success' => false, 'errors' => $errors];
        }

        $_SESSION['user_id'] = $user['id'];
        return ['success' => true, 'errors' => []];
    }

    public function register(array $data): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $password_confirm = $data['password_confirm'] ?? '';
        $birth_date = trim($data['birth_date'] ?? '');
        $gender = $data['gender'] ?? 'Outro';


        // required
        if (!$name || !$username || !$email || !$password || !$password_confirm || !$birth_date || !$gender) {
            $errors[] = "Todos os campos são obrigatórios.";
        }

        // email
        $emailSanitized = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($emailSanitized, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Informe um e-mail válido.";
        } else {
            if ($this->userModel->findByEmail($emailSanitized)) {
                $errors[] = "Já existe um usuário cadastrado com esse e-mail.";
            }
        }

        // username
        if (strlen($username) < 3) {
            $errors[] = "O nome de usuário deve ter pelo menos 3 caracteres.";
        } else {
            if ($this->userModel->findByUsername($username)) {
                $errors[] = "Esse nome de usuário já está em uso.";
            }
        }

        // password
        if (strlen($password) < 6 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = "A senha deve ter no mínimo 6 caracteres, com pelo menos 1 letra maiúscula e 1 número.";
        }

        if ($password !== $password_confirm) {
            $errors[] = "A confirmação de senha não confere.";
        }

        // birth_date
        $dt = DateTime::createFromFormat('Y-m-d', $birth_date);
        $errorsDate = DateTime::getLastErrors();
        if (!$dt || $errorsDate['warning_count'] > 0 || $errorsDate['error_count'] > 0) {
            $errors[] = "Informe uma data de nascimento válida.";
        }

        // gender
        $validGenders = ['Feminino', 'Masculino', 'Outro'];
        if (!in_array($gender, $validGenders)) {
            $errors[] = "Selecione um gênero válido.";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $created = $this->userModel->create([
            'name'      => $name,
            'username'  => $username,
            'email'     => $emailSanitized,
            'password'  => $password,
            'birth_date' => $birth_date,
            'gender'    => $gender,
        ]);

        if (!$created) {
            return ['success' => false, 'errors' => ['Erro ao cadastrar usuário.']];
        }

        return ['success' => true, 'errors' => []];
    }
}
