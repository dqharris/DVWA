<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	// Block absolute URLs (http://, https://) AND protocol-relative URLs (//)
	if (preg_match ("/^(https?:\/\/|\/\/)/i", $target)) {
		http_response_code (500);
		?>
		<p>Absolute and protocol-relative URLs not allowed.</p>
		<?php
		exit;
	} else {
		// Additional check: ensure no host component via parse_url
		$parsed = parse_url($target);
		if (isset($parsed['host'])) {
			http_response_code (500);
			echo "<p>External redirects not allowed.</p>";
			exit;
		}
		header ("location: " . $target);
		exit;
	}
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
