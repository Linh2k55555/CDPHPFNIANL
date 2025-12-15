<?php
require_once __DIR__ . '/../config/db.php';
use MongoDB\BSON\ObjectId;
session_start();

function updateUser()
{
    try {
        $users = getMongoCollection('users');
        $id = $_SESSION['userId'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        if (!$id && empty($data['id'])) { http_response_code(400); echo json_encode(['message' => 'Missing id']); return; }
        $idToUse = $id ?: $data['id'];
        $update = [];
        foreach (['username','email','phone','address'] as $f) { if (isset($data[$f])) $update[$f] = $data[$f]; }
        if (empty($update)) { http_response_code(400); echo json_encode(['message' => 'No fields to update']); return; }
        try { $filter = ['_id' => new ObjectId($idToUse)]; }
        catch (Exception $e) { $filter = ['_id' => $idToUse]; }
        $update['updatedAt'] = new MongoDB\BSON\UTCDateTime();
        $res = $users->updateOne($filter, ['$set' => $update]);
        if ($res->getModifiedCount() === 0) { echo json_encode(['message' => 'No changes made or user not found']); return; }
        echo json_encode(['message' => 'User updated']);
    } catch (Exception $e) { http_response_code(500); echo json_encode(['message' => $e->getMessage()]); }
}

if (php_sapi_name() !== 'cli') { if (($_REQUEST['action'] ?? null) === 'updateUser') updateUser(); }

?>
