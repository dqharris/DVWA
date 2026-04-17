<?php

$allowed_targets = array( 'info.php' );

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	// Allowlist check to prevent open redirect (CWE-601)
	if (in_array($target, $allowed_targets, true)) {
		header ("location: " . $target);
		exit;
	} else {
		http_response_code (400);
		?>
		<p>Invalid redirect target.</p>
		<?php
		exit;
	}
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
