<?php
require_once BASE_PATH . '/src/models/CrmLead.php';

class ContactController {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function save($data) {
        if (empty($data['parent_name']) || empty($data['phone']) || empty($data['email'])) {
            return ['success' => false, 'message' => 'Por favor completa los campos obligatorios.'];
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'El correo electrónico no es válido.'];
        }
        $leadModel = new CrmLead($this->pdo);
        $resultado = $leadModel->save($data);
        if ($resultado === true) {
            return ['success' => true, 'message' => '¡Solicitud enviada! Te contactaremos pronto.'];
        } else {
            return ['success' => false, 'message' => 'Hubo un error al enviar. Intenta de nuevo.'];
        }
    }
}
