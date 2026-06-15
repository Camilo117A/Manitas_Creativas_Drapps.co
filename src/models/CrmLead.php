<?php
class CrmLead {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function save($data) {
        if (!$this->pdo) return false;
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO crm_leads (parent_name, phone, email, message, status)
                VALUES (:parent_name, :phone, :email, :message, 'new')
            ");
            $result = $stmt->execute([
                ':parent_name' => $data['parent_name'],
                ':phone'       => $data['phone'],
                ':email'       => $data['email'],
                ':message'     => $data['message'] ?? null,
            ]);
            return $result ? true : false;
        } catch (Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}
