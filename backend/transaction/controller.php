<?php
require_once __DIR__ . '/../config/db.php';
use MongoDB\BSON\UTCDateTime;

function listTransactions()
{
    try {
        $col = getMongoCollection('transactions');
        $cursor = $col->find([], ['sort' => ['createdAt' => -1]]);
        $out = [];
        foreach ($cursor as $doc) {
            $d = json_decode(json_encode($doc), true);
            if (isset($d['createdAt']) && is_array($d['createdAt']) && isset($d['createdAt']['$date'])) {
                $d['createdAt'] = $d['createdAt']['$date'];
            }
            $out[] = $d;
        }
        header('Content-Type: application/json');
        echo json_encode(['transactions' => $out]);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message' => $e->getMessage()]); }
}

if (php_sapi_name() !== 'cli') { if (($_REQUEST['action'] ?? null) === 'listTransactions') listTransactions(); }

?>
