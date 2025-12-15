<?php
require_once __DIR__ . '/../config/db.php';
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

function listProducts()
{
    try {
        $products = getMongoCollection('products');
        $cursor = $products->find([], ['sort' => ['createdAt' => -1]]);
        $out = [];
        foreach ($cursor as $doc) {
            $item = (array)$doc;
            $item['_id'] = (string)$doc['_id'];
            if (isset($doc['createdAt']) && $doc['createdAt'] instanceof UTCDateTime) $item['createdAt'] = $doc['createdAt']->toDateTime()->format(DATE_ATOM);
            $out[] = $item;
        }
        header('Content-Type: application/json');
        echo json_encode(['products' => $out]);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

function getProduct()
{
    try {
        $products = getMongoCollection('products');
        $id = $_GET['id'] ?? $_REQUEST['id'] ?? null;
        if (!$id) { http_response_code(400); echo json_encode(['message' => 'Missing id']); return; }
        try { $doc = $products->findOne(['_id' => new ObjectId($id)]); } catch (Exception $e) { http_response_code(400); echo json_encode(['message'=>'Invalid id']); return; }
        if (!$doc) { http_response_code(404); echo json_encode(['message' => 'Not found']); return; }
        $row = (array)$doc; $row['_id'] = (string)$doc['_id'];
        echo json_encode($row);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

if (php_sapi_name() !== 'cli') {
    $action = $_REQUEST['action'] ?? null;
    if ($action === 'listProducts') listProducts();
    if ($action === 'getProduct') getProduct();
}

?>
