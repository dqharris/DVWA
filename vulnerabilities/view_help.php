<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

$allowed_ids = array(
	'api', 'authbypass', 'bac', 'brute', 'captcha', 'cryptography',
	'csp', 'csrf', 'exec', 'fi', 'javascript', 'open_redirect',
	'sqli', 'sqli_blind', 'upload', 'weak_id', 'xss_d', 'xss_r', 'xss_s'
);
$allowed_locales = array( 'en' );

if (array_key_exists ("id", $_GET) &&
	array_key_exists ("security", $_GET) &&
	array_key_exists ("locale", $_GET)) {

	$id_raw     = $_GET[ 'id' ];
	$locale_raw = $_GET[ 'locale' ];

	// Validate $id against known vulnerability directory names (CWE-94, CWE-23)
	if ( !in_array( $id_raw, $allowed_ids, true ) ) {
		$help = "<p>Not Found</p>";
	} else {
		$id = $id_raw;
		$locale = in_array( $locale_raw, $allowed_locales, true ) ? $locale_raw : 'en';

		if ( $locale === 'en' ) {
			$help_file = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.php" );
		} else {
			$help_file = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.{$locale}.php" );
		}

		// Defence-in-depth: confirm resolved path is inside expected directory
		$allowed_base = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/" );

		if ( $help_file === false || $allowed_base === false ||
		     strpos( $help_file, $allowed_base ) !== 0 ) {
			$help = "<p>Not Found</p>";
		} else {
			ob_start();
			include $help_file;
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
