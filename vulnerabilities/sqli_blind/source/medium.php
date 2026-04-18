<?php

if( isset( $_POST[ 'Submit' ]  ) ) {
	// Get input
	$id = $_POST[ 'id' ];
	$exists = false;

	switch ($_DVWA['SQLI_DB']) {
		case MYSQL:
			// Use prepared statement — mysqli_real_escape_string does not protect unquoted numeric columns
			$stmt = mysqli_prepare($GLOBALS["___mysqli_ston"],
				"SELECT first_name, last_name FROM users WHERE user_id = ?");
			if ($stmt) {
				$id_int = intval($id);
				mysqli_stmt_bind_param($stmt, "i", $id_int);
				mysqli_stmt_execute($stmt);
				$result = mysqli_stmt_get_result($stmt);
				$exists = ($result !== false && mysqli_num_rows($result) > 0);
				mysqli_stmt_close($stmt);
			}

			break;
		case SQLITE:
			global $sqlite_db_connection;

			try {
				$stmt = $sqlite_db_connection->prepare(
					"SELECT first_name, last_name FROM users WHERE user_id = :id");
				$stmt->bindValue(':id', intval($id), SQLITE3_INTEGER);
				$results = $stmt->execute();
				$row = $results->fetchArray();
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
