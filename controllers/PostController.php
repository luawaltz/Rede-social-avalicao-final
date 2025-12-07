<?php
require_once __DIR__ . '/../models/Post.php';

class PostController
{
    private Post $postModel;

    public function __construct(PDO $pdo)
    {
        $this->postModel = new Post($pdo);
    }

    public function createPost(int $userId, string $content): array
    {
        $content = trim($content);
        if ($content === '') {
            return ['success' => false, 'message' => 'O conteúdo do post não pode estar vazio.'];
        }
        $this->postModel->create($userId, $content);
        return ['success' => true];
    }

    public function toggleLike(int $postId, int $userId)
    {
        $this->postModel->toggleLike($postId, $userId);
    }

    public function getFeed(int $userId)
    {
        return $this->postModel->getFeed($userId);
    }
}
