<?php
require("vendor/autoload.php");

$openapi = \OpenApi\Generator::scan(['./src']);

// CORS: restrict to same-origin instead of wildcard
$allowedOrigins = array('https://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($requestOrigin, $allowedOrigins, true)) {
	header("Access-Control-Allow-Origin: " . $requestOrigin);
	header("Vary: Origin");
} else {
	header("Access-Control-Allow-Origin: " . $allowedOrigins[0]);
}
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header('Content-Type: application/x-yaml');
echo $openapi->toYaml();
