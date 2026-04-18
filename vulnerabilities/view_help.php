<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

// Allowlist of valid vulnerability IDs (must match actual subdirectory names)
$allowed_ids = array(
	'api', 'authbypass', 'bac', 'brute', 'captcha', 'cryptography',
	'csp', 'csrf', 'exec', 'fi', 'javascript', 'open_redirect',
	'sqli', 'sqli_blind', 'upload', 'weak_id',
	'xss_d', 'xss_r', 'xss_s',
);

// Allowlist of supported locales
$allowed_locales = array( 'en' );

if (array_key_exists ("id", $_GET) &&
	array_key_exists ("security", $_GET) &&
	array_key_exists ("locale", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];
	$locale = $_GET[ 'locale' ];

	// Validate $id against the allowlist to prevent path traversal
	if (!in_array($id, $allowed_ids, true)) {
		$help = "<p>Not Found</p>";
	} else {
		// Validate $locale against allowlist; default to 'en'
		if (!in_array($locale, $allowed_locales, true)) {
			$locale = 'en';
		}

		// Build file path from validated components
		if ($locale == 'en') {
			$help_file = DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.php";
		} else {
			$help_file = DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/help/help.{$locale}.php";
		}

		// Use require instead of eval(file_get_contents()) to eliminate code injection
		if (is_file($help_file)) {
			ob_start();
			require $help_file;
			$help = ob_get_contents();
			ob_end_clean();
		} else {
			$help = "<p>Not Found</p>";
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
