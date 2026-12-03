<?php
// Ponto de entrada: recebe a página solicitada pela URL.
require_once __DIR__ . '/controllers/SiteController.php';

$slug = $_GET['pagina'] ?? 'inicio';
if (!is_string($slug)) {
    $slug = '';
}

$controller = new SiteController();
$controller->exibir($slug);
