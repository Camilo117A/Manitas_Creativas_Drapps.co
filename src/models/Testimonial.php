<?php
class Testimonial {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function getAll() {
        if (!$this->pdo) return [];
        try {
            $stmt = $this->pdo->query("SELECT * FROM testimonials LIMIT 3");
            return $stmt->fetchAll();
        } catch (Exception $e) { return []; }
    }
}
