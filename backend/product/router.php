<?php
require_once __DIR__ . '/controller.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = dirname($_SERVER['SCRIPT_NAME']);
$relative = '/' . trim(substr($path, strlen($base)), '/');
if ($method === 'GET' && preg_match('#/product/products$#', $relative)) { $_REQUEST['action']='listProducts'; require __DIR__.'/controller.php'; exit; }
if ($method === 'GET' && preg_match('#/product/products/([^/]+)$#', $relative, $m)) { $_REQUEST['id']=$m[1]; $_REQUEST['action']='getProduct'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'product route not found']);
?>
