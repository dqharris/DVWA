<?php
require("vendor/autoload.php");

$openapi = \OpenApi\Generator::scan(['./src']);

// CORS: validate origin against allowlist instead of wildcard
$allowed_origins = array('https://localhost', 'https://127.0.0.1');
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
if (in_array($origin, $allowed_origins, true)) {
	header("Access-Control-Allow-Origin: " . $origin);
	header("Vary: Origin");
}
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header('Content-Type: application/x-yaml');
echo $openapi->toYaml();
