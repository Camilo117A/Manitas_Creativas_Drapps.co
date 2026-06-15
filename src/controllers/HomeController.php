<?php
require_once BASE_PATH . '/src/models/Service.php';
require_once BASE_PATH . '/src/models/Testimonial.php';
require_once BASE_PATH . '/src/models/NewsEvent.php';

class HomeController {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public function getData() {
        $serviceModel     = new Service($this->pdo);
        $testimonialModel = new Testimonial($this->pdo);
        $newsModel        = new NewsEvent($this->pdo);
        return [
            'servicios'   => $serviceModel->getAll(),
            'testimonios' => $testimonialModel->getAll(),
            'noticias'    => $newsModel->getRecent(),
        ];
    }
}
