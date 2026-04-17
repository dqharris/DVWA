<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$id = $_POST[ 'id' ];
	$exists = false;

	switch ($_DVWA['SQLI_DB']) {
		case MYSQL:
			// Use prepared statement with integer binding to prevent SQL injection (CWE-89)
			// Note: mysqli_real_escape_string is insufficient without quotes around the value
			try {
				$stmt = mysqli_prepare($GLOBALS["___mysqli_ston"], "SELECT first_name, last_name FROM users WHERE user_id = ?");
				$id_int = intval($id);
				mysqli_stmt_bind_param($stmt, 'i', $id_int);
				mysqli_stmt_execute($stmt);
				$result = mysqli_stmt_get_result($stmt);
			} catch (Exception $e) {
				print "There was an error.";
				exit;
			}

			$exists = false;
			if ($result !== false) {
				try {
					$exists = (mysqli_num_rows( $result ) > 0);
				} catch(Exception $e) {
					$exists = false;
				}
			}
			mysqli_stmt_close($stmt);

			break;
		case SQLITE:
			global $sqlite_db_connection;

			// Use prepared statement to prevent SQL injection (CWE-89)
			try {
				$stmt = $sqlite_db_connection->prepare("SELECT first_name, last_name FROM users WHERE user_id = ?");
				$stmt->bindValue(1, intval($id), SQLITE3_INTEGER);
				$results = $stmt->execute();
				$row = $results ? $results->fetchArray() : false;
				$exists = $row !== false;
			} catch(Exception $e) {
				$exists = false;
			}
			break;
	}

	if ($exists) {
		// Feedback for end user
		$html .= '<pre>User ID exists in the database.</pre>';
	} else {
		// Feedback for end user
		$html .= '<pre>User ID is MISSING from the database.</pre>';
	}
}

?>
