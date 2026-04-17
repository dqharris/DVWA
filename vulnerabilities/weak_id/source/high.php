<?php

$html = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
	if (!isset ($_SESSION['last_session_id_high'])) {
		$_SESSION['last_session_id_high'] = 0;
	}
	$_SESSION['last_session_id_high']++;
	$cookie_value = md5($_SESSION['last_session_id_high']);
	setcookie("dvwaSession", $cookie_value, [
		'expires'  => time()+3600,
		'path'     => '/vulnerabilities/weak_id/',
		'domain'   => $_SERVER['HTTP_HOST'],
		'secure'   => isset($_SERVER['HTTPS']),
		'httponly'  => true,
		'samesite' => 'Strict',
	]);
}

?>
