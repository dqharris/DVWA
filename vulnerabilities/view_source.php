<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] .= 'Source' . $page[ 'title_separator' ].$page[ 'title' ];

// Whitelist of valid security levels
$valid_securities = array('low', 'medium', 'high', 'impossible');

if (array_key_exists ("id", $_GET) && array_key_exists ("security", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];

	// Validate security level against whitelist
	if (!in_array($security, $valid_securities, true)) {
		$page['body'] = "<p>Invalid security level</p>";
	} else {

	switch ($id) {
		case "fi" :
			$vuln = 'File Inclusion';
			break;
		case "brute" :
			$vuln = 'Brute Force';
			break;
		case "csrf" :
			$vuln = 'CSRF';
			break;
		case "exec" :
			$vuln = 'Command Injection';
			break;
		case "sqli" :
			$vuln = 'SQL Injection';
			break;
		case "sqli_blind" :
			$vuln = 'SQL Injection (Blind)';
			break;
		case "upload" :
			$vuln = 'File Upload';
			break;
		case "xss_r" :
			$vuln = 'Reflected XSS';
			break;
		case "xss_s" :
			$vuln = 'Stored XSS';
			break;
		case "weak_id" :
			$vuln = 'Weak Session IDs';
			break;
		case "javascript" :
			$vuln = 'JavaScript';
			break;
		case "authbypass" :
			$vuln = 'Authorisation Bypass';
			break;
		case "open_redirect" :
			$vuln = 'Open HTTP Redirect';
			break;
		case "bac":
			$vuln = 'Vulnerability: Broken Access Control';
			break;
		default:
			$vuln = "Unknown Vulnerability";
	}

	// Reject unknown vulnerability IDs to prevent path traversal
	if ($vuln === "Unknown Vulnerability") {
		$page['body'] = "<p>Invalid vulnerability ID</p>";
	} else {

	// Verify resolved file path stays within the vulnerabilities directory
	$sourcePath = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.php" );
	$allowedBase = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities" );
	if ($sourcePath === false || $allowedBase === false || strpos($sourcePath, $allowedBase) !== 0) {
		$page['body'] = "<p>Source file not found</p>";
	} else {

	$source = @file_get_contents( $sourcePath );
	$source = str_replace( array( '$html .=' ), array( 'echo' ), $source );

	$js_html = "";
	$jsPath = realpath( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.js" );
	if ($jsPath !== false && strpos($jsPath, $allowedBase) === 0) {
		$js_source = @file_get_contents( $jsPath );
		$safeId = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
		$safeSecurity = htmlspecialchars($security, ENT_QUOTES, 'UTF-8');
		$js_html = "
		<h2>vulnerabilities/{$safeId}/source/{$safeSecurity}.js</h2>
		<div id=\"code\">
			<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
				<tr>
					<td><div id=\"code\">" . highlight_string( $js_source, true ) . "</div></td>
				</tr>
			</table>
		</div>
		";
	}

	$safeId = htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
	$safeSecurity = htmlspecialchars($security, ENT_QUOTES, 'UTF-8');
	$safeVuln = htmlspecialchars($vuln, ENT_QUOTES, 'UTF-8');

	$page[ 'body' ] .= "
	<div class=\"body_padded\">
		<h1>{$safeVuln} Source</h1>

		<h2>vulnerabilities/{$safeId}/source/{$safeSecurity}.php</h2>
		<div id=\"code\">
			<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
				<tr>
					<td><div id=\"code\">" . highlight_string( $source, true ) . "</div></td>
				</tr>
			</table>
		</div>
		{$js_html}
		<br /> <br />

		<form>
			<input type=\"button\" value=\"Compare All Levels\" onclick=\"window.location.href='view_source_all.php?id={$safeId}'\">
		</form>
	</div>\n";

	} // end sourcePath validation
	} // end vuln validation
	} // end security validation
} else {
	$page['body'] = "<p>Not found</p>";
}

dvwaSourceHtmlEcho( $page );

?>
