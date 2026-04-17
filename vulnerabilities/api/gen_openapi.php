<?php
require("vendor/autoload.php");

$openapi = \OpenApi\Generator::scan(['./src']);

// Origin allowlist to prevent CWE-942 (wildcard CORS)
$allowed_origins = array(
	'http://localhost',
	'http://127.0.0.1',
);
$request_origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
if (in_array($request_origin, $allowed_origins, true)) {
	header("Access-Control-Allow-Origin: " . $request_origin);
	header("Vary: Origin");
}
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: OPTIONS,GET,POST,PUT,DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header('Content-Type: application/x-yaml');
echo $openapi->toYaml();
