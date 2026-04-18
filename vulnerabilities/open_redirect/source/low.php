<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	// Validate redirect target: only allow known safe relative paths
	$allowlist = array( 'info.php' );
	if (in_array($_GET['redirect'], $allowlist, true)) {
		header ("location: " . $_GET['redirect']);
		exit;
	} else {
		http_response_code (400);
		echo "<p>Invalid redirect target.</p>";
		exit;
	}
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
