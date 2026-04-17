<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

// Static mapping of module IDs to their help file paths — breaks taint chain
// by never using user input directly in file paths
$help_file_map = array(
	'api'             => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/api/help/help.php',
	'authbypass'      => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/authbypass/help/help.php',
	'bac'             => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/bac/help/help.php',
	'brute'           => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/brute/help/help.php',
	'captcha'         => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/captcha/help/help.php',
	'cryptography'    => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/cryptography/help/help.php',
	'csp'             => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/csp/help/help.php',
	'csrf'            => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/csrf/help/help.php',
	'exec'            => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/exec/help/help.php',
	'fi'              => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/fi/help/help.php',
	'javascript'      => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/javascript/help/help.php',
	'open_redirect'   => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/open_redirect/help/help.php',
	'sqli'            => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/sqli/help/help.php',
	'sqli_blind'      => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/sqli_blind/help/help.php',
	'upload'          => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/upload/help/help.php',
	'weak_id'         => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/weak_id/help/help.php',
	'xss_d'           => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/xss_d/help/help.php',
	'xss_r'           => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/xss_r/help/help.php',
	'xss_s'           => DVWA_WEB_PAGE_TO_ROOT . 'vulnerabilities/xss_s/help/help.php',
);

if (array_key_exists ("id", $_GET) &&
	array_key_exists ("security", $_GET) &&
	array_key_exists ("locale", $_GET)) {

	// Look up the help file from the static map — user input is only used as a key
	if (array_key_exists($_GET['id'], $help_file_map)) {
		$helpFile = $help_file_map[$_GET['id']];
		ob_start();
		if (is_file($helpFile)) {
			include $helpFile;
		}
		$help = ob_get_contents();
		ob_end_clean();
	} else {
		$help = "<p>Invalid parameters</p>";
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
