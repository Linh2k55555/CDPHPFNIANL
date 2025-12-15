<?php
require_once __DIR__ . '/../config/db.php';
session_start();

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

function signup()
{
	try {
		$users = getMongoCollection('users');
		$username = $_POST['username'] ?? '';
		$password = $_POST['password'] ?? '';
		$confirmPassword = $_POST['confirmPassword'] ?? '';
		$email = $_POST['email'] ?? '';
		$age = isset($_POST['age']) ? (int)$_POST['age'] : 0;

		if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
			http_response_code(400);
			echo json_encode(['errors' => ['Mật khẩu chỉ được chứa chữ và số.']]);
			return;
		}
		if ($password !== $confirmPassword) {
			http_response_code(400);
			echo json_encode(['errors' => ['Mật khẩu và Xác nhận mật khẩu không khớp.']]);
			return;
		}

		$existing = $users->findOne(['$or' => [['username' => $username], ['email' => $email]]]);
		if ($existing) {
			http_response_code(400);
			echo json_encode(['errors' => ['Tên người dùng hoặc email đã tồn tại.']]);
			return;
		}

		$hash = password_hash($password, PASSWORD_DEFAULT);
		$now = new UTCDateTime();
		$res = $users->insertOne([
			'username' => $username,
			'email' => $email,
			'password' => $hash,
			'age' => $age,
			'role' => 'user',
			'createdAt' => $now,
			'updatedAt' => $now,
		]);

		http_response_code(201);
		echo json_encode(['message' => 'Đăng ký thành công! Vui lòng đăng nhập.']);
	} catch (Exception $e) {
		error_log('Signup error: ' . $e->getMessage());
		http_response_code(500);
		echo json_encode(['errors' => ['Đã xảy ra lỗi, vui lòng thử lại sau.']]);
	}
}

function signin()
{
	try {
		$users = getMongoCollection('users');
		$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
		$email = $data['email'] ?? '';
		$password = $data['password'] ?? '';

		if (!$email || !$password) {
			http_response_code(400);
			echo json_encode(['message' => 'Email và mật khẩu không được để trống.']);
			return;
		}

		$user = $users->findOne(['email' => $email]);
		if (!$user) {
			http_response_code(400);
			echo json_encode(['message' => 'Email không tồn tại.']);
			return;
		}

		if (!password_verify($password, $user['password'])) {
			http_response_code(400);
			echo json_encode(['message' => 'Mật khẩu không chính xác.']);
			return;
		}

		$_SESSION['userId'] = (string)$user['_id'];
		$_SESSION['username'] = $user['username'];
		$_SESSION['role'] = $user['role'] ?? 'user';

		echo json_encode(['message' => 'Đăng nhập thành công!', 'redirectUrl' => ($_SESSION['role'] === 'admin' ? '/admin' : '/home2')]);
	} catch (Exception $e) {
		error_log('Signin error: ' . $e->getMessage());
		http_response_code(500);
		echo json_encode(['message' => 'Đã xảy ra lỗi, vui lòng thử lại sau.']);
	}
}

function updatePassword()
{
	try {
		if (empty($_SESSION['userId'])) {
			http_response_code(401);
			echo json_encode(['message' => 'Bạn chưa đăng nhập.']);
			return;
		}

		$users = getMongoCollection('users');
		$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
		$oldPassword = $data['oldPassword'] ?? '';
		$password = $data['password'] ?? '';
		$confirmPassword = $data['confirmPassword'] ?? '';
		if ($password !== $confirmPassword) { http_response_code(400); echo json_encode(['message'=>'Mật khẩu mới và xác nhận mật khẩu không khớp.']); return; }

		$id = new ObjectId($_SESSION['userId']);
		$user = $users->findOne(['_id' => $id]);
		if (!$user) { http_response_code(404); echo json_encode(['message'=>'Không tìm thấy người dùng.']); return; }
		if (!password_verify($oldPassword, $user['password'])) { http_response_code(400); echo json_encode(['message'=>'Mật khẩu cũ không chính xác.']); return; }

		$hash = password_hash($password, PASSWORD_DEFAULT);
		$users->updateOne(['_id' => $id], ['$set' => ['password' => $hash, 'updatedAt' => new UTCDateTime()]]);
		echo json_encode(['message' => 'Cập nhật mật khẩu thành công!']);
	} catch (Exception $e) { error_log('UpdatePassword: '.$e->getMessage()); http_response_code(500); echo json_encode(['message'=>'Đã xảy ra lỗi, vui lòng thử lại sau.']); }
}

function logout()
{
	$_SESSION = [];
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	session_destroy();
	echo json_encode(['message' => 'Bạn đã đăng xuất thành công!']);
}

if (php_sapi_name() !== 'cli') {
	$action = $_REQUEST['action'] ?? null;
	switch ($action) {
		case 'signup': signup(); break;
		case 'signin': signin(); break;
		case 'updatePassword': updatePassword(); break;
		case 'logout': logout(); break;
		default:
			if ($action === 'getUserById') {
				$id = $_GET['id'] ?? $_REQUEST['id'] ?? null;
				if ($id) {
					$users = getMongoCollection('users');
					try {
						$doc = $users->findOne(['_id' => new ObjectId($id)]);
						if ($doc) {
							$doc['_id'] = (string)$doc['_id'];
							echo json_encode($doc);
						} else { http_response_code(404); echo json_encode(['message'=>'Not found']); }
					} catch (Exception $e) { http_response_code(400); echo json_encode(['message'=>'Invalid id']); }
				}
			}
	}
}

?>
