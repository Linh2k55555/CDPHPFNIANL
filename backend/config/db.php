<?php
// MongoDB connection helpers for backendphp
function loadEnv($path) {
	if (!file_exists($path)) return;
	$lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		if (strpos(trim($line),'#')===0) continue;
		[$name,$val] = array_map('trim', explode('=', $line,2)+[1=>'']);
		if ($name==='') continue;
		if (getenv($name)===false) putenv("$name=$val");
	}
}

$envFile = __DIR__ . '/../../.env';
loadEnv($envFile);

function ensureMongoClient()
{
	if (!class_exists('MongoDB\\Client')) {
		error_log('MongoDB\\Client class not found. Please install mongodb/mongodb via Composer: composer require mongodb/mongodb');
		throw new Exception('MongoDB PHP library not found. Run: composer require mongodb/mongodb');
	}
}

function getMongoClient()
{
	static $client = null;
	if ($client !== null) return $client;
	ensureMongoClient();
	$uri = getenv('DB_URI') ?: 'mongodb://127.0.0.1:27017';
	$client = new MongoDB\\Client($uri);
	return $client;
}

function getMongoDB()
{
	static $db = null;
	if ($db !== null) return $db;
	$client = getMongoClient();
	$uri = getenv('DB_URI') ?: 'mongodb://127.0.0.1:27017';
	$dbName = getenv('DB_NAME') ?: null;
	if (!$dbName) {
		// try to extract from URI (mongodb://host:port/dbname)
		if (preg_match('#/([^/?]+)(\?|$)#', $uri, $m)) {
			$dbName = $m[1];
		} else {
			$dbName = 'test';
		}
	}
	$db = $client->selectDatabase($dbName);
	return $db;
}

function getMongoCollection($name)
{
	$db = getMongoDB();
	return $db->selectCollection($name);
}

?>
