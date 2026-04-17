<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

// Allowlist of valid vulnerability IDs (derived from actual directories)
$allowedIds = array(
	'api', 'authbypass', 'bac', 'brute', 'captcha', 'cryptography',
	'csp', 'csrf', 'exec', 'fi', 'javascript', 'open_redirect',
	'sqli', 'sqli_blind', 'upload', 'weak_id', 'xss_d', 'xss_r', 'xss_s'
);

// Allowlist of supported locale codes
$allowedLocales = array( 'en' );

if (array_key_exists ("id", $_GET) &&
	array_key_exists ("security", $_GET) &&
	array_key_exists ("locale", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];
	$locale   = $_GET[ 'locale' ];

	// Validate both parameters against allowlists (CWE-94 + CWE-23 fix)
	if (!in_array( $id, $allowedIds, true ) || !in_array( $locale, $allowedLocales, true )) {
		$help = "<p>Not Found</p>";
	} else {
		if ($locale === 'en') {
			$helpFile = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.php" );
		} else {
			$helpFile = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.{$locale}.php" );
		}

		// Verify resolved path stays within the expected directory
		$allowedBase = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/" );

		if ($helpFile === false || strpos( $helpFile, $allowedBase . DIRECTORY_SEPARATOR ) !== 0) {
			$help = "<p>Not Found</p>";
		} else {
			ob_start();
			include $helpFile;
			$help = ob_get_contents();
			ob_end_clean();
		}
	}
} else {
	$help = "<p>Not Found</p>";
}

$page[ 'body' ] .= "
<script src='/vulnerabilities/help.js'></script>
<link rel='stylesheet' type='text/css' href='/vulnerabilities/help.css' />

<div class=\"body_padded\">
	{$help}
</div>\n";

dvwaHelpHtmlEcho( $page );

?>
