<?php

define('DVWA_WEB_PAGE_TO_ROOT', '../');
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup(array('authenticated'));

$page = dvwaPageNewGrab();
$page['title'] = 'Source' . $page['title_separator'] . $page['title'];

// Static mapping of module IDs to source directory paths — breaks taint chain
$source_dir_map = array(
	'api'             => './api/source/',
	'authbypass'      => './authbypass/source/',
	'bac'             => './bac/source/',
	'brute'           => './brute/source/',
	'captcha'         => './captcha/source/',
	'cryptography'    => './cryptography/source/',
	'csp'             => './csp/source/',
	'csrf'            => './csrf/source/',
	'exec'            => './exec/source/',
	'fi'              => './fi/source/',
	'javascript'      => './javascript/source/',
	'open_redirect'   => './open_redirect/source/',
	'sqli'            => './sqli/source/',
	'sqli_blind'      => './sqli_blind/source/',
	'upload'          => './upload/source/',
	'weak_id'         => './weak_id/source/',
	'xss_d'           => './xss_d/source/',
	'xss_r'           => './xss_r/source/',
	'xss_s'           => './xss_s/source/',
);

if (array_key_exists("id", $_GET)) {
	$id = $_GET['id'];

	if (!array_key_exists($id, $source_dir_map)) {
		$page['body'] = "<p>Invalid vulnerability ID</p>";
		dvwaSourceHtmlEcho($page);
		exit;
	}

	// Use the static path from the map — user input is only used as a lookup key
	$sourceDir = $source_dir_map[$id];

	$lowsrc = @file_get_contents($sourceDir . "low.php");
	$lowsrc = str_replace(array('$html .='), array('echo'), $lowsrc);
	$lowsrc = highlight_string($lowsrc, true);

	$medsrc = @file_get_contents($sourceDir . "medium.php");
	$medsrc = str_replace(array('$html .='), array('echo'), $medsrc);
	$medsrc = highlight_string($medsrc, true);

	$highsrc = @file_get_contents($sourceDir . "high.php");
	$highsrc = str_replace(array('$html .='), array('echo'), $highsrc);
	$highsrc = highlight_string($highsrc, true);

	$impsrc = @file_get_contents($sourceDir . "impossible.php");
	$impsrc = str_replace(array('$html .='), array('echo'), $impsrc);
	$impsrc = highlight_string($impsrc, true);

	switch ($id) {
		case "javascript":
			$vuln = 'JavaScript';
			break;
		case "fi":
			$vuln = 'File Inclusion';
			break;
		case "brute":
			$vuln = 'Brute Force';
			break;
		case "csrf":
			$vuln = 'CSRF';
			break;
		case "exec":
			$vuln = 'Command Injection';
			break;
		case "sqli":
			$vuln = 'SQL Injection';
			break;
		case "sqli_blind":
			$vuln = 'SQL Injection (Blind)';
			break;
		case "upload":
			$vuln = 'File Upload';
			break;
		case "xss_r":
			$vuln = 'Reflected XSS';
			break;
		case "xss_s":
			$vuln = 'Stored XSS';
			break;
		case "weak_id":
			$vuln = 'Weak Session IDs';
			break;
		case "authbypass":
			$vuln = 'Authorisation Bypass';
			break;
		case "open_redirect":
			$vuln = 'Open HTTP Redirect';
			break;
		case "bac":
			$vuln = 'Vulnerability: Broken Access Control';
			break;
		default:
			$vuln = "Unknown Vulnerability";
	}

	$page['body'] .= "
	<div class=\"body_padded\">
		<h1>{$vuln}</h1>
		<br />

		<h3>Impossible {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$impsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>High {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$highsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>Medium {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$medsrc}</div></td>
			</tr>
		</table>
		<br />

		<h3>Low {$vuln} Source</h3>
		<table width='100%' bgcolor='white' style=\"border:2px #C0C0C0 solid\">
			<tr>
				<td><div id=\"code\">{$lowsrc}</div></td>
			</tr>
		</table>
		<br /> <br />

		<form>
			<input type=\"button\" value=\"<-- Back\" onclick=\"history.go(-1);return true;\">
		</form>

	</div>\n";
} else {
	$page['body'] = "<p>Not found</p>";
}

dvwaSourceHtmlEcho($page);

?>