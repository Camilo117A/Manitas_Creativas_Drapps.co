<?php
class NewsEvent {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function getRecent() {
        if (!$this->pdo) return [];
        try {
            $stmt = $this->pdo->query("SELECT * FROM news_events ORDER BY published_at DESC LIMIT 3");
            return $stmt->fetchAll();
        } catch (Exception $e) { return []; }
    }
}
