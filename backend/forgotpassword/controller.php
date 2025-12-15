<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../utils/email.php';
use MongoDB\BSON\UTCDateTime;

function sendReset()
{
    $data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $email = $data['email'] ?? null;
    if (!$email) { http_response_code(400); echo json_encode(['message' => 'Missing email']); return; }
    $token = bin2hex(random_bytes(16));
    $users = getMongoCollection('users');
    $expires = new UTCDateTime((int)(microtime(true)*1000) + 60*60*1000);
    $res = $users->updateOne(['email' => $email], ['$set' => ['resetPasswordToken' => $token, 'resetPasswordExpires' => $expires]]);
    // send email (stub or actual)
    $body = "Link reset: /reset?token=$token";
    sendEmail($email, 'Reset password', $body);
    echo json_encode(['message' => 'Reset email sent (if user exists)']);
}

if (php_sapi_name() !== 'cli') { if (($_REQUEST['action'] ?? null) === 'sendReset') sendReset(); }

?>
