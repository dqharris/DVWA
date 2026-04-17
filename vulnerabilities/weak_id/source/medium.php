<?php

$html = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	$cookie_value = time();
	setcookie("dvwaSession", $cookie_value, [
		'expires'  => 0,
		'path'     => '/vulnerabilities/weak_id/',
		'secure'   => isset($_SERVER['HTTPS']),
		'httponly'  => true,
		'samesite' => 'Strict',
	]);
}
?>
