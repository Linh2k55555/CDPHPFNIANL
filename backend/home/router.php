<?php
require_once __DIR__ . '/controller.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('#/home$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) { $_REQUEST['action']='homeInfo'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'home route not found']);
?>
