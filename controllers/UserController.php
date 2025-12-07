<?php
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function getCurrentUser(int $id)
    {
        return $this->userModel->findById($id);
    }

    public function updateProfile(int $id, array $data): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        $username = trim($data['username'] ?? '');
        $birth_date = trim($data['birth_date'] ?? '');
        $gender = $data['gender'] ?? 'Outro';


        if (!$name || !$username || !$birth_date || !$gender) {
            $errors[] = "Todos os campos são obrigatórios.";
        }

        $dt = DateTime::createFromFormat('Y-m-d', $birth_date);
        if (!$dt || $dt->format('Y-m-d') !== $birth_date) {
            $errors[] = "Informe uma data de nascimento válida.";
        }

        $validGenders = ['Feminino', 'Masculino', 'Outro'];
        if (!in_array($gender, $validGenders)) {
            $errors[] = "Selecione um gênero válido.";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->userModel->updateProfile($id, [
            'name'      => $name,
            'username'  => $username,
            'birth_date' => $birth_date,
            'gender'    => $gender,
        ]);

        return ['success' => true, 'errors' => []];
    }

    public function search(string $term, int $currentUserId)
    {
        return $this->userModel->searchUsers($term, $currentUserId);
    }
}