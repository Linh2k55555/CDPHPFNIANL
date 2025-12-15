<?php
// Simple auth middleware helpers for backendphp
require_once __DIR__ . '/../config/db.php';
session_start();
use MongoDB\BSON\ObjectId;

function jsonExit($code, $msg)
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['message' => $msg]);
    exit;
}

function requireAuth()
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['userId'])) jsonExit(401, 'Unauthorized');
    return true;
}

function requireAdmin()
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    // quick check: role in session
    if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin') return true;
    // fallback: check users collection
    $uid = $_SESSION['userId'] ?? null;
    if (!$uid) jsonExit(401, 'Unauthorized');
    $users = getMongoCollection('users');
    try {
        $filter = null;
        try { $filter = ['_id' => new ObjectId($uid)]; } catch (Exception $e) { $filter = ['_id' => $uid]; }
        $u = $users->findOne($filter);
        if (!$u) jsonExit(403, 'Forbidden');
        if (!empty($u['role']) && $u['role'] === 'admin') return true;
    } catch (Exception $e) {
        // if DB check fails, deny
        jsonExit(500, 'Auth check failed');
    }
    jsonExit(403, 'Forbidden');
}

?>
