<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] .= 'Source' . $page[ 'title_separator' ].$page[ 'title' ];

if (array_key_exists ("id", $_GET) && array_key_exists ("security", $_GET)) {
	$id       = $_GET[ 'id' ];
	$security = $_GET[ 'security' ];

	// Whitelist allowed security levels to prevent path traversal
	$allowed_security = array( 'low', 'medium', 'high', 'impossible' );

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
			$id = null; // Prevent file access for unknown IDs
	}

	// Validate security level against whitelist
	if ( $id === null || !in_array( $security, $allowed_security, true ) ) {
		$page['body'] = "<p>Not found</p>";
	} else {
		// Safe to use $id (validated via switch/case) and $security (whitelisted)
		$source = @file_get_contents( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.php" );
		$source = str_replace( array( '$html .=' ), array( 'echo' ), $source );

		$js_html = "";
		if (file_exists (DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.js")) {
			$js_source = @file_get_contents( DVWA_WEB_PAGE_TO_ROOT . "vulnerabilities/{$id}/source/{$security}.js" );
			$safe_id = htmlspecialchars( $id, ENT_QUOTES, 'UTF-8' );
			$safe_security = htmlspecialchars( $security, ENT_QUOTES, 'UTF-8' );
			$js_html = "
			<h2>vulnerabilities/{$safe_id}/source/{$safe_security}.js</h2>
			<div id=\"code\">
				<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
					<tr>
						<td><div id=\"code\">" . highlight_string( $js_source, true ) . "</div></td>
					</tr>
				</table>
			</div>
			";
		}

		$safe_id = htmlspecialchars( $id, ENT_QUOTES, 'UTF-8' );
		$safe_security = htmlspecialchars( $security, ENT_QUOTES, 'UTF-8' );
		$page[ 'body' ] .= "
		<div class=\"body_padded\">
			<h1>{$vuln} Source</h1>

			<h2>vulnerabilities/{$safe_id}/source/{$safe_security}.php</h2>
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
				<input type=\"button\" value=\"Compare All Levels\" onclick=\"window.location.href='view_source_all.php?id={$safe_id}'\">
			</form>
		</div>\n";
	}
} else {
	$page['body'] = "<p>Not found</p>";
}

dvwaSourceHtmlEcho( $page );

?>
