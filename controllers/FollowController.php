<?php
require_once __DIR__ . '/../models/Follow.php';

class FollowController
{
    private Follow $followModel;

    public function __construct(PDO $pdo)
    {
        $this->followModel = new Follow($pdo);
    }

    public function toggle(int $followerId, int $followedId)
    {
        $this->followModel->toggle($followerId, $followedId);
    }

    public function isFollowing(int $followerId, int $followedId): bool
    {
        return $this->followModel->isFollowing($followerId, $followedId);
    }
}
