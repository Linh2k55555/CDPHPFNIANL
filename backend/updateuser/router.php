<?php
require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../middleware/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && preg_match('#/updateuser/update$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) { requireAuth(); $_REQUEST['action']='updateUser'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'updateuser route not found']);
?>
