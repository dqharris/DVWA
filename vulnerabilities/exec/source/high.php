<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input — use escapeshellarg() to prevent command injection (CWE-78)
	// Replaces incomplete blacklist approach which could be bypassed via bare | pipe
	$target = escapeshellarg( trim( $_REQUEST[ 'ip' ] ) );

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
