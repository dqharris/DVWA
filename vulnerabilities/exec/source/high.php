<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = trim($_REQUEST[ 'ip' ]);

	// Allowlist validation: only permit valid IPv4 or IPv6 addresses.
	if( filter_var( $target, FILTER_VALIDATE_IP ) === false ) {
		$html .= "<pre>ERROR: Invalid IP address.</pre>";
	} else {
		// escapeshellarg() provides defense-in-depth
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
