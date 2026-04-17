<?php

$allowed_redirects = [
	'info.php',
];

if ( array_key_exists( 'redirect', $_GET ) && $_GET['redirect'] != "" ) {
	$target = $_GET['redirect'];
	if ( in_array( $target, $allowed_redirects, true ) ) {
		header( "location: " . $target );
		exit;
	}
	http_response_code( 403 );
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
