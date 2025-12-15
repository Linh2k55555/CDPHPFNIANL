<?php
require_once __DIR__ . '/../config/db.php';

function homeInfo()
{
    header('Content-Type: application/json');
    echo json_encode(['message'=>'home endpoint (stub)']);
}

if (php_sapi_name()!=='cli') { if(($_REQUEST['action']??null)==='homeInfo') homeInfo(); }

?>
