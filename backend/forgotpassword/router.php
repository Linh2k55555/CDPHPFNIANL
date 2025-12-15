<?php
require_once __DIR__ . '/controller.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && preg_match('#/forgotpassword/send$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) { $_REQUEST['action']='sendReset'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'forgotpassword route not found']);
?>
