<?php
require_once __DIR__ . '/controller.php';
require_once __DIR__ . '/../middleware/auth.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = dirname($_SERVER['SCRIPT_NAME']);
$relative = '/' . trim(substr($path, strlen($base)), '/');
if ($method === 'GET' && preg_match('#/cart$#', $relative)) { $_REQUEST['action']='getCart'; require __DIR__.'/controller.php'; exit; }
if ($method === 'POST' && preg_match('#/cart/update$#', $relative)) { requireAuth(); $_REQUEST['action']='updateCart'; require __DIR__.'/controller.php'; exit; }
if (($method==='DELETE' || $method==='POST') && preg_match('#/cart/delete/([^/]+)$#', $relative, $m)) { requireAuth(); $_REQUEST['productId']=$m[1]; $_REQUEST['action']='removeFromCart'; require __DIR__.'/controller.php'; exit; }
if ($method === 'POST' && preg_match('#/cart/add$#', $relative)) { requireAuth(); $_REQUEST['action']='addToCart'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'cart route not found']);
?>
