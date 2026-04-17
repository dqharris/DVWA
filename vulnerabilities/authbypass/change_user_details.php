<?php
define( 'DVWA_WEB_PAGE_TO_ROOT', '../../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaDatabaseConnect();

/*
On impossible only the admin is allowed to retrieve the data.
*/

if (dvwaSecurityLevelGet() == "impossible" && dvwaCurrentUser() != "admin") {
	print json_encode (array ("result" => "fail", "error" => "Access denied"));
	exit;
}

if ($_SERVER['REQUEST_METHOD'] != "POST") {
	$result = array (
						"result" => "fail",
						"error" => "Only POST requests are accepted"
					);
	echo json_encode($result);
	exit;
}

try {
	$json = file_get_contents('php://input');
	$data = json_decode($json);
	if (is_null ($data)) {
		$result = array (
							"result" => "fail",
							"error" => 'Invalid format, expecting "{id: {user ID}, first_name: "{first name}", surname: "{surname}"}'

						);
		echo json_encode($result);
		exit;
	}
} catch (Exception $e) {
	$result = array (
						"result" => "fail",
						"error" => 'Invalid format, expecting \"{id: {user ID}, first_name: "{first name}", surname: "{surname}\"}'

					);
	echo json_encode($result);
	exit;
}

// Validate input types before database operation
if (!isset($data->id) || !is_numeric($data->id) ||
    !isset($data->first_name) || !isset($data->surname)) {
    echo json_encode(array("result" => "fail", "error" => "Invalid input data"));
    exit;
}

// Use prepared statement to prevent SQL injection (CWE-89)
$stmt = mysqli_prepare($GLOBALS["___mysqli_ston"],
    "UPDATE users SET first_name = ?, last_name = ? WHERE user_id = ?"
);

if (!$stmt) {
    // Do not expose database error details to the user (CWE-200)
    echo json_encode(array("result" => "fail", "error" => "Database error"));
    exit;
}

$first_name = (string)$data->first_name;
$surname    = (string)$data->surname;
$user_id    = (int)$data->id;

mysqli_stmt_bind_param($stmt, "ssi", $first_name, $surname, $user_id);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    echo json_encode(array("result" => "fail", "error" => "Database error"));
    exit;
}

mysqli_stmt_close($stmt);

print json_encode (array ("result" => "ok"));
exit;
?>
