<?php
require_once __DIR__ . '/controller.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = dirname($_SERVER['SCRIPT_NAME']);
$relative = '/' . trim(substr($path, strlen($base)), '/');
if ($method === 'POST' && preg_match('#/user/signup$#', $relative)) { $_REQUEST['action']='signup'; require __DIR__.'/controller.php'; exit; }
if ($method === 'POST' && preg_match('#/user/signin$#', $relative)) { $_REQUEST['action']='signin'; require __DIR__.'/controller.php'; exit; }
if ($method === 'POST' && preg_match('#/user/updatePassword$#', $relative)) { $_REQUEST['action']='updatePassword'; require __DIR__.'/controller.php'; exit; }
if (preg_match('#/user/logout$#', $relative)) { $_REQUEST['action']='logout'; require __DIR__.'/controller.php'; exit; }
http_response_code(404); echo json_encode(['message'=>'user route not found']);
?>
