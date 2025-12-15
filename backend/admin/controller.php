<?php
require_once __DIR__ . '/../config/db.php';
session_start();
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

function addProduct()
{
	try {
		$products = getMongoCollection('products');
		$name = $_POST['name'] ?? '';
		$price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
		$description = $_POST['description'] ?? '';
		$imageBase64 = '';
		if (!empty($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
			$imageBase64 = base64_encode(file_get_contents($_FILES['image']['tmp_name']));
		}
		$now = new UTCDateTime();
		$products->insertOne(['name'=>$name,'price'=>$price,'description'=>$description,'image'=>$imageBase64,'createdAt'=>$now,'updatedAt'=>$now]);
		echo json_encode(['message'=>'Sản phẩm đã được thêm thành công']);
	} catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

function updateProduct()
{
	try {
		$products = getMongoCollection('products');
		$id = $_REQUEST['id'] ?? null;
		if (!$id) { http_response_code(400); echo json_encode(['message'=>'Missing id']); return; }
		$name = $_POST['name'] ?? '';
		$price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
		$description = $_POST['description'] ?? '';
		$imageBase64 = null;
		if (!empty($_FILES['image']) && is_uploaded_file($_FILES['image']['tmp_name'])) {
			$imageBase64 = base64_encode(file_get_contents($_FILES['image']['tmp_name']));
		}
		$set = ['name'=>$name,'price'=>$price,'description'=>$description,'updatedAt'=>new UTCDateTime()];
		if ($imageBase64 !== null) $set['image'] = $imageBase64;
		$products->updateOne(['_id'=>new ObjectId($id)], ['$set'=>$set]);
		echo json_encode(['message'=>'Sản phẩm đã được cập nhật']);
	} catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

function deleteProduct()
{
	try {
		$products = getMongoCollection('products');
		$id = $_REQUEST['id'] ?? null;
		if (!$id) { http_response_code(400); echo json_encode(['message'=>'Missing id']); return; }
		$res = $products->deleteOne(['_id'=>new ObjectId($id)]);
		if ($res->getDeletedCount() === 0) { http_response_code(404); echo json_encode(['message'=>'Sản phẩm không tồn tại']); return; }
		echo json_encode(['message'=>'Sản phẩm đã được xóa']);
	} catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

function getAdminOrders()
{
	try {
		$transactions = getMongoCollection('transactions');
		$users = getMongoCollection('users');
		$cursor = $transactions->find([], ['sort'=>['createdAt'=>-1]]);
		$out = [];
		foreach ($cursor as $doc) {
			$item = (array)$doc;
			$item['_id'] = (string)$doc['_id'];
			if (isset($doc['userId'])) {
				try {
					$uid = is_string($doc['userId']) ? new ObjectId($doc['userId']) : $doc['userId'];
					$u = $users->findOne(['_id'=>$uid]);
					$item['userEmail'] = $u['email'] ?? null;
				} catch (Exception $e) { $item['userEmail'] = null; }
			}
			// convert UTCDateTime fields if present
			if (isset($doc['createdAt']) && $doc['createdAt'] instanceof UTCDateTime) {
				$item['createdAt'] = $doc['createdAt']->toDateTime()->format(DATE_ATOM);
			}
			$out[] = $item;
		}
		header('Content-Type: application/json'); echo json_encode(['orders'=>$out]);
	} catch (Exception $e) { http_response_code(500); echo json_encode(['message'=>$e->getMessage()]); }
}

if (php_sapi_name() !== 'cli') {
	$action = $_REQUEST['action'] ?? null;
	switch ($action) {
		case 'addProduct': addProduct(); break;
		case 'updateProduct': updateProduct(); break;
		case 'deleteProduct': deleteProduct(); break;
		case 'getAdminOrders': getAdminOrders(); break;
		default: http_response_code(400); echo json_encode(['message'=>'Action không hợp lệ']);
	}
}

?>
