<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	$target = $_GET['redirect'];
	$parsed = parse_url($target);
	// Block absolute URLs, protocol-relative URLs, and URLs with host component (CWE-601)
	if ( $parsed === false
		|| isset($parsed['scheme'])
		|| isset($parsed['host'])
		|| strpos(ltrim($target), '//') === 0 ) {
		http_response_code (400);
		?>
		<p>External or protocol-relative URLs are not allowed.</p>
		<?php
		exit;
	} else {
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
