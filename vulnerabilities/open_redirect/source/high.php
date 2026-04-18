<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	// Use parse_url to validate: must be relative (no scheme/host) and path must be exactly info.php
	$parsed = parse_url($target);
	$isRelative = !isset($parsed['scheme']) && !isset($parsed['host']);
	$isSafePath = isset($parsed['path']) && $parsed['path'] === 'info.php';

	if ($isRelative && $isSafePath) {
		header ("location: " . $target);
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
