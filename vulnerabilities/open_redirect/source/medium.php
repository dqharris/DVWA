<?php

// Allowlist of permitted redirect targets (CWE-601 fix)
$allowed_redirects = array(
	'info.php',
	'index.php',
);

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$redirect = $_GET['redirect'];
	if ( !in_array( $redirect, $allowed_redirects, true ) ) {
		http_response_code (400);
		?>
		<p>Invalid redirect target.</p>
		<?php
		exit;
	}
	header ("location: " . $redirect);
	exit;
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
