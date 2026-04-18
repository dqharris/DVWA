<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

if (array_key_exists ("id", $_GET) &&
	array_key_exists ("security", $_GET) &&
	array_key_exists ("locale", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];
	$locale = $_GET[ 'locale' ];

	// Whitelist valid vulnerability IDs to prevent path traversal
	$valid_ids = array( 'fi', 'brute', 'csrf', 'exec', 'sqli', 'sqli_blind', 'upload',
		'xss_r', 'xss_s', 'weak_id', 'javascript', 'authbypass', 'open_redirect',
		'bac', 'captcha', 'api', 'cryptography' );
	// Whitelist valid locales to prevent path traversal
	$valid_locales = array( 'en', 'zh' );

	if ( !in_array( $id, $valid_ids, true ) || !in_array( $locale, $valid_locales, true ) ) {
		$help = "<p>Not Found</p>";
	} else {
		ob_start();
		if ($locale == 'en') {
			$help_path = DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.php";
		} else {
			$help_path = DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.{$locale}.php";
		}
		if ( file_exists( $help_path ) ) {
			include( $help_path );
		}
		$help = ob_get_contents();
		ob_end_clean();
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
