<?php

$allowed_targets = array( 'info.php' );

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	// Exact allowlist match to prevent bypass (CWE-601) - strpos was bypassable with info.php.evil.com
	if (in_array($target, $allowed_targets, true)) {
		header ("location: " . $target);
		exit;
	} else {
		http_response_code (400);
		?>
		<p>You can only redirect to the info page.</p>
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
