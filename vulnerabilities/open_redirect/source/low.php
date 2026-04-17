<?php

// Allowlist of permitted redirect targets to prevent open redirect (CWE-601)
$allowed_redirects = array( 'info.php', 'index.php' );

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	if ( in_array($_GET['redirect'], $allowed_redirects, true) ) {
		header ("location: " . $_GET['redirect']);
		exit;
	}
	http_response_code (403);
	?>
	<p>Redirect target not permitted.</p>
	<?php
	exit;
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
