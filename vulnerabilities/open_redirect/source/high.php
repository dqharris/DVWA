<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	// Use strict equality instead of substring match to prevent bypass (CWE-601)
	$allowed_target = 'info.php';
	if ($_GET['redirect'] === $allowed_target) {
		header ("location: " . $allowed_target);
		exit;
	} else {
		http_response_code (500);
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
