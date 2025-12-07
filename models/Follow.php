<?php
class Follow
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function isFollowing(int $followerId, int $followedId): bool
    {
        $stmt = $this->pdo->prepare("SELECT id FROM followers WHERE follower_id = ? AND following_id = ?");
        $stmt->execute([$followerId, $followedId]);
        return (bool) $stmt->fetch();
    }

    public function toggle(int $followerId, int $followedId)
    {
        if ($this->isFollowing($followerId, $followedId)) {
            $stmt = $this->pdo->prepare("DELETE FROM followers WHERE follower_id = ? AND following_id = ?");
            return $stmt->execute([$followerId, $followedId]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO followers (follower_id, following_id, created_at) VALUES (?, ?, NOW())");
            return $stmt->execute([$followerId, $followedId]);
        }
    }
}
