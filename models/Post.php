<?php
class Post
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(int $userId, string $content)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO posts (user_id, content, created_at)
            VALUES (?, ?, NOW())
        ");
        return $stmt->execute([$userId, $content]);
    }

    public function getFeed(int $userId)
    {
        $sql = "
            SELECT p.*, u.name, u.username,
                   COUNT(pl.id) AS likes,
                   MAX(CASE WHEN pl.user_id = :current1 THEN 1 ELSE 0 END) AS liked_by_me
            FROM posts p
            JOIN users u ON u.id = p.user_id
            LEFT JOIN followers f ON f.following_id = p.user_id
            LEFT JOIN post_likes pl ON pl.post_id = p.id
            WHERE p.user_id = :current2 OR f.follower_id = :current3
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':current1' => $userId,
            ':current2' => $userId,
            ':current3' => $userId
        ]);
        return $stmt->fetchAll();
    }

    public function toggleLike(int $postId, int $userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM post_likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        $like = $stmt->fetch();

        if ($like) {
            $del = $this->pdo->prepare("DELETE FROM post_likes WHERE id = ?");
            return $del->execute([$like['id']]);
        } else {
            $ins = $this->pdo->prepare("INSERT INTO post_likes (post_id, user_id, created_at) VALUES (?, ?, NOW())");
            return $ins->execute([$postId, $userId]);
        }
    }
}