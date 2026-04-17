<?php
require("vendor/autoload.php");

$openapi = \OpenApi\Generator::scan(['./src']);

// Restrict CORS to trusted origins instead of wildcard (CWE-942)
$allowed_origins = array( 'https://localhost', 'https://127.0.0.1' );
$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
if ( in_array($origin, $allowed_origins, true) ) {
	header("Access-Control-Allow-Origin: " . $origin);
	header("Vary: Origin");
} else {
	header("Access-Control-Allow-Origin: null");
}
header("Access-Control-Allow-Methods: OPTIONS,GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header('Content-Type: application/x-yaml');
echo $openapi->toYaml();
