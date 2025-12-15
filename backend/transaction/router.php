<?php
require_once __DIR__ . '/controller.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('#/transaction/transactions$#', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) { $_REQUEST['action']='listTransactions'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'transaction route not found']);
?>
