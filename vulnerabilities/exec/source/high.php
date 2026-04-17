<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = trim($_REQUEST[ 'ip' ]);

	// Validate input: only accept valid IPv4/IPv6 addresses (CWE-78 fix)
	// Replaces bypassable blacklist (e.g. |cmd without trailing space, newlines)
	if( !filter_var( $target, FILTER_VALIDATE_IP ) ) {
		$html .= '<pre>ERROR: You have entered an invalid IP address.</pre>';
		return;
	}

	// Defence-in-depth: escape the shell argument
	$target = escapeshellarg( $target );

	// Determine OS and execute the ping command.
	if( stristr( php_uname( 's' ), 'Windows NT' ) ) {
		// Windows
		$cmd = shell_exec( 'ping  ' . $target );
	}
	else {
		// *nix
		$cmd = shell_exec( 'ping  -c 4 ' . $target );
	}

	// Feedback for the end user
	$html .= "<pre>{$cmd}</pre>";
}

?>
