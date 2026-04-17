<?php

if (array_key_exists ("redirect", $_GET) && $_GET['redirect'] != "") {
	// Block absolute URLs AND protocol-relative URLs to prevent open redirect (CWE-601)
	if (preg_match ("/^(https?:)?\/\//i", $_GET['redirect'])) {
		http_response_code (500);
		?>
		<p>Absolute or protocol-relative URLs not allowed.</p>
		<?php
		exit;
	} else {
		header ("location: " . $_GET['redirect']);
		exit;
	}
}

http_response_code (500);
?>
<p>Missing redirect target.</p>
<?php
exit;
?>
