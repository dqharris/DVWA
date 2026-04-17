<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$target = trim($_REQUEST[ 'ip' ]);
	$target = stripslashes( $target );

	// Validate: split on '.' and confirm exactly 4 numeric octets (CWE-78 fix)
	$octet = explode( ".", $target );

	if(
		( sizeof( $octet ) == 4 ) &&
		( is_numeric( $octet[0] ) ) &&
		( is_numeric( $octet[1] ) ) &&
		( is_numeric( $octet[2] ) ) &&
		( is_numeric( $octet[3] ) )
	) {
		// Reassemble from validated parts - no attacker-controlled string reaches the shell
		$target = $octet[0] . '.' . $octet[1] . '.' . $octet[2] . '.' . $octet[3];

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
	} else {
		$html .= '<pre>ERROR: You have entered an invalid IP.</pre>';
	}
}

?>
