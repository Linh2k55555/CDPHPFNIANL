<?php
// backendphp/index.php - dispatcher
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script = dirname($_SERVER['SCRIPT_NAME']);
$path = '/' . trim(substr($uri, strlen($script)), '/');
$segments = array_values(array_filter(explode('/', $path)));
$module = $segments[0] ?? '';
switch ($module) {
    case 'admin': require __DIR__ . '/admin/router.php'; break;
    case 'product': require __DIR__ . '/product/router.php'; break;
    case 'user': require __DIR__ . '/user/router.php'; break;
    case 'transaction': require __DIR__ . '/transaction/router.php'; break;
    case 'cart': require __DIR__ . '/cart/router.php'; break;
    case 'forgotpassword': require __DIR__ . '/forgotpassword/router.php'; break;
    case 'updateuser': require __DIR__ . '/updateuser/router.php'; break;
    case 'home': require __DIR__ . '/home/router.php'; break;
    case 'logout': require __DIR__ . '/logout/router.php'; break;
    default: http_response_code(404); header('Content-Type: application/json'); echo json_encode(['message'=>'Route not found']);
}

?>
