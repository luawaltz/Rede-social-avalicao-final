<?php
class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByUsername(string $username)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function create(array $data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (name, username, email, password, birth_date, gender)
            VALUES (:name, :username, :email, :password, :birth_date, :gender)
        ");
        return $stmt->execute([
            ':name'      => $data['name'],
            ':username'  => $data['username'],
            ':email'     => $data['email'],
            ':password'  => password_hash($data['password'], PASSWORD_DEFAULT),
            ':birth_date' => $data['birth_date'],
            ':gender'    => $data['gender'],
        ]);
    }

    public function findById(int $id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateProfile(int $id, array $data)
    {
        $sql = "UPDATE users SET name = :name, username = :username, birth_date = :birth_date, gender = :gender";
        if (!empty($data['photo'])) {
            $sql .= ", photo = :photo";
        }
        $sql .= " WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $params = [
            ':name'      => $data['name'],
            ':username'  => $data['username'],
            ':birth_date' => $data['birth_date'],
            ':gender'    => $data['gender'],
            ':id'        => $id,
        ];
        if (!empty($data['photo'])) {
            $params[':photo'] = $data['photo'];
        }
        return $stmt->execute($params);
    }

    public function searchUsers(string $term, int $currentUserId)
    {
        $like = '%' . $term . '%';
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE (name LIKE :term1 OR username LIKE :term2)
            AND id <> :current
            ORDER BY name ASC
        ");
        $stmt->execute([
            ':term1' => $like,
            ':term2' => $like,
            ':current' => $currentUserId
        ]);
        return $stmt->fetchAll();
    }
}