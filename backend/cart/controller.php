<?php
require_once __DIR__ . '/../config/db.php';
session_start();
use MongoDB\BSON\ObjectId;

function findCartDoc($userId)
{
    $carts = getMongoCollection('carts');
    try {
        return $carts->findOne(['userId' => new ObjectId($userId)]);
    } catch (Exception $e) {
        // fallback if userId stored as string
        return $carts->findOne(['userId' => $userId]);
    }
}

function getCart()
{
    try {
        $userId = $_SESSION['userId'] ?? null;
        if (!$userId) {
            $cart = $_SESSION['cart'] ?? ['items' => []];
            header('Content-Type: application/json'); echo json_encode($cart); return;
        }
        $doc = findCartDoc($userId);
        if (!$doc) { echo json_encode(['items' => []]); return; }
        $items = isset($doc['items']) ? $doc['items'] : [];
        header('Content-Type: application/json'); echo json_encode(['items' => $items]);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message' => $e->getMessage()]); }
}

function updateCart()
{
    try {
        $carts = getMongoCollection('carts');
        $userId = $_SESSION['userId'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $items = $data['items'] ?? null;
        if (!$items || !is_array($items)) { http_response_code(400); echo json_encode(['message' => 'Dữ liệu sản phẩm không hợp lệ']); return; }
        if (!$userId) { $_SESSION['cart'] = ['items' => $items]; echo json_encode(['message' => 'Cập nhật giỏ hàng thành công', 'cart' => $_SESSION['cart']]); return; }
        try { $res = $carts->updateOne(['userId' => new ObjectId($userId)], ['$set' => ['items' => $items, 'updatedAt' => new MongoDB\BSON\UTCDateTime()]], ['upsert' => true]); }
        catch (Exception $e) { $res = $carts->updateOne(['userId' => $userId], ['$set' => ['items' => $items, 'updatedAt' => new MongoDB\BSON\UTCDateTime()]], ['upsert' => true]); }
        echo json_encode(['message' => 'Cập nhật giỏ hàng thành công']);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message' => $e->getMessage()]); }
}

function removeFromCart()
{
    try {
        $carts = getMongoCollection('carts');
        $userId = $_SESSION['userId'] ?? null;
        $productId = $_REQUEST['productId'] ?? null;
        if (!$productId) { http_response_code(400); echo json_encode(['message' => 'Missing productId']); return; }
        if (!$userId) {
            if (isset($_SESSION['cart'])) { $_SESSION['cart']['items'] = array_values(array_filter($_SESSION['cart']['items'], function($it) use($productId){ return ($it['productId']??null) !== $productId; })); echo json_encode(['message'=>'Sản phẩm đã được xoá khỏi giỏ hàng.']); return; }
            http_response_code(404); echo json_encode(['message'=>'Giỏ hàng không tồn tại.']); return;
        }
        $doc = findCartDoc($userId);
        if (!$doc) { http_response_code(404); echo json_encode(['message'=>'Giỏ hàng không tồn tại.']); return; }
        $items = isset($doc['items']) ? $doc['items'] : [];
        $new = array_values(array_filter($items, function($it) use($productId){ return ($it['productId']??null) !== $productId; }));
        $carts->updateOne(['_id' => $doc['_id']], ['$set' => ['items' => $new, 'updatedAt' => new MongoDB\BSON\UTCDateTime()]]);
        echo json_encode(['message'=>'Sản phẩm đã được xoá khỏi giỏ hàng.']);
    } catch(Exception $e){ http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

function addToCart()
{
    try {
        $carts = getMongoCollection('carts');
        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $productId = $data['productId'] ?? null; $price = $data['price'] ?? null;
        $userId = $_SESSION['userId'] ?? null;
        if (!$productId) { http_response_code(400); echo json_encode(['message'=>'Missing productId']); return; }
        if (!$userId) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = ['items'=>[]]; $found=false; foreach($_SESSION['cart']['items'] as &$it){ if(($it['productId']??null)===$productId){ $it['quantity']=($it['quantity']??1)+1; $found=true; break; } } if(!$found) $_SESSION['cart']['items'][]=['productId'=>$productId,'price'=>$price,'quantity'=>1]; echo json_encode(['message'=>'Sản phẩm đã được thêm vào giỏ hàng tạm thời!']); return;
        }
        $doc = findCartDoc($userId);
        $items = $doc ? (isset($doc['items']) ? $doc['items'] : []) : [];
        $found = false; foreach ($items as &$it) { if (($it['productId']??null) === $productId) { $it['quantity'] = ($it['quantity']??1) + 1; $found = true; break; } }
        if (!$found) $items[] = ['productId'=>$productId, 'price'=>$price, 'quantity'=>1];
        if ($doc) { $carts->updateOne(['_id'=>$doc['_id']], ['$set'=>['items'=>$items, 'updatedAt'=>new MongoDB\BSON\UTCDateTime()]]); }
        else { try { $carts->insertOne(['userId'=>new ObjectId($userId), 'items'=>$items, 'createdAt'=>new MongoDB\BSON\UTCDateTime(), 'updatedAt'=>new MongoDB\BSON\UTCDateTime()]); } catch (Exception $e) { $carts->insertOne(['userId'=>$userId, 'items'=>$items, 'createdAt'=>new MongoDB\BSON\UTCDateTime(), 'updatedAt'=>new MongoDB\BSON\UTCDateTime()]); } }
        echo json_encode(['message'=>'Thêm sản phẩm vào giỏ hàng thành công']);
    } catch(Exception $e){ http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

if(php_sapi_name()!=='cli'){
    $action = $_REQUEST['action'] ?? null;
    switch($action){ case 'getCart': getCart(); break; case 'updateCart': updateCart(); break; case 'removeFromCart': removeFromCart(); break; case 'addToCart': addToCart(); break; }
}

?>
