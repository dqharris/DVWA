<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = $_REQUEST[ 'ip' ];

	// Validate input: only allow valid IP addresses
	if( filter_var( $target, FILTER_VALIDATE_IP ) === false ) {
		$html .= "<pre>ERROR: Invalid IP address.</pre>";
	} else {
		// Use escapeshellarg() for defense-in-depth
		$safeTarget = escapeshellarg( $target );

		// Determine OS and execute the ping command.
		if( stristr( php_uname( 's' ), 'Windows NT' ) ) {
			// Windows
			$cmd = shell_exec( 'ping  ' . $safeTarget );
		}
		else {
			// *nix
			$cmd = shell_exec( 'ping  -c 4 ' . $safeTarget );
		}

		// Feedback for the end user
		$html .= "<pre>{$cmd}</pre>";
	}
}

?>
