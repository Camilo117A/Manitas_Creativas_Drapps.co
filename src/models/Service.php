<?php
class Service {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function getAll() {
        if (!$this->pdo) return [];
        try {
            $stmt = $this->pdo->query("SELECT * FROM services LIMIT 6");
            return $stmt->fetchAll();
        } catch (Exception $e) { return []; }
    }
}
