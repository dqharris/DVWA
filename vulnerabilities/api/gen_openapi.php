<?php
require("vendor/autoload.php");

$openapi = \OpenApi\Generator::scan(['./src']);

// Restrict CORS to same-origin only (CWE-942 fix) - no wildcard Access-Control-Allow-Origin
header("Content-Type: application/json; charset=UTF-8");
header('Content-Type: application/x-yaml');
echo $openapi->toYaml();
