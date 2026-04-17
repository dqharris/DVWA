<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

// Allowlist of known valid vulnerability module IDs
$allowed_ids = [
	'api', 'authbypass', 'bac', 'brute', 'captcha', 'cryptography',
	'csp', 'csrf', 'exec', 'fi', 'javascript', 'open_redirect',
	'sqli', 'sqli_blind', 'upload', 'weak_id', 'xss_d', 'xss_r', 'xss_s'
];
$allowed_locales = [ 'en' ];

if (
	array_key_exists( 'id', $_GET ) &&
	array_key_exists( 'security', $_GET ) &&
	array_key_exists( 'locale', $_GET ) &&
	in_array( $_GET['id'], $allowed_ids, true ) &&
	in_array( $_GET['locale'], $allowed_locales, true )
) {
	$id       = $_GET['id'];
	$security = $_GET['security'];
	$locale   = $_GET['locale'];

	$base_dir = realpath( DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities' );

	if ( $locale === 'en' ) {
		$help_file = realpath( $base_dir . '/' . $id . '/help/help.php' );
	} else {
		$help_file = realpath( $base_dir . '/' . $id . '/help/help.' . $locale . '.php' );
	}

	if ( $help_file !== false && strpos( $help_file, $base_dir . DIRECTORY_SEPARATOR ) === 0 && is_file( $help_file ) ) {
		ob_start();
		include $help_file;
		$help = ob_get_contents();
		ob_end_clean();
	} else {
		$help = "<p>Not Found</p>";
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
