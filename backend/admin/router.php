<?php
$
require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../middleware/auth.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = dirname($_SERVER['SCRIPT_NAME']);
$relative = '/' . trim(substr($path, strlen($base)), '/');
if ($method === 'POST' && preg_match('#/admin/products/add$#', $relative)) { requireAdmin(); $_REQUEST['action']='addProduct'; require __DIR__.'/controller.php'; exit; }
if ($method === 'POST' && preg_match('#/admin/products/([^/]+)$#', $relative, $m)) { requireAdmin(); $_REQUEST['id']=$m[1]; $_REQUEST['action']='updateProduct'; require __DIR__.'/controller.php'; exit; }
if (($method==='DELETE' || $method==='POST') && preg_match('#/admin/products/delete/([^/]+)$#', $relative, $m)) { requireAdmin(); $_REQUEST['id']=$m[1]; $_REQUEST['action']='deleteProduct'; require __DIR__.'/controller.php'; exit; }
if ($method === 'GET' && preg_match('#/admin/orders$#', $relative)) { requireAdmin(); $_REQUEST['action']='getAdminOrders'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'admin route not found']);
?>
