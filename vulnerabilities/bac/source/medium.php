<?php
if (!defined('DVWA_WEB_PAGE_TO_ROOT')) {
    define('DVWA_WEB_PAGE_TO_ROOT', '../../../');
}

// Get current user's ID — use prepared statement to prevent SQL injection (CWE-89)
$current_user = dvwaCurrentUser();
$stmt_cu = mysqli_prepare($GLOBALS["___mysqli_ston"], "SELECT user_id FROM users WHERE user = ?");
mysqli_stmt_bind_param($stmt_cu, 's', $current_user);
mysqli_stmt_execute($stmt_cu);
$result_cu = mysqli_stmt_get_result($stmt_cu);
$current_user_id = ($result_cu && mysqli_num_rows($result_cu) > 0) ? mysqli_fetch_assoc($result_cu)['user_id'] : 0;
mysqli_stmt_close($stmt_cu);

// Basic attempt at access control (but easily bypassed)
$html = "";
if (isset($_GET['action']) && isset($_GET['user_id'])) {
    if (!preg_match('/^\d+$/', $_GET['user_id'])) {
        $html .= "<p>Invalid user ID format. Please enter a number.</p>";
    } else {
        $id = $_GET['user_id'];
        $user_exists = false;
        
        // Check if user exists first — use prepared statement (CWE-89)
        $check_stmt = mysqli_prepare($GLOBALS["___mysqli_ston"], "SELECT user_id FROM users WHERE user_id = ?");
        $id_int = intval($id);
        mysqli_stmt_bind_param($check_stmt, 'i', $id_int);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);
        mysqli_stmt_close($check_stmt);
        $user_exists = ($check_result && mysqli_num_rows($check_result) > 0);
        
        // "Secure" check that's easily bypassed
        if (isset($_GET['token']) && $_GET['token'] == 'user_token') {
            if ($user_exists) {
                // Use prepared statement (CWE-89)
                $sel_stmt = mysqli_prepare($GLOBALS["___mysqli_ston"], "SELECT first_name, last_name, user_id, avatar FROM users WHERE user_id = ?");
                $id_int = intval($id);
                mysqli_stmt_bind_param($sel_stmt, 'i', $id_int);
                mysqli_stmt_execute($sel_stmt);
                $result = mysqli_stmt_get_result($sel_stmt);
                mysqli_stmt_close($sel_stmt);
                
                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $html .= "
                        <div class=\"profile-info\">
                            <h3>User Profile</h3>
                            <p>User ID: {$row['user_id']}</p>
                            <p>Name: {$row['first_name']} {$row['last_name']}</p>
                            <p>Avatar: {$row['avatar']}</p>
                            <!-- Hint: This token check isn't very secure... -->
                        </div>";
                }
            } else {
                $html .= "<p>No user found with ID: {$id}</p>";
            }
        } else {
            $html .= "<p>Access denied. Valid token required. <!-- Try using token=user_token --></p>";
        }
        
        // Log access attempts
        try {
            // First check if the bac_log table exists
            $check_table = "SHOW TABLES LIKE 'bac_log'";
            $table_exists = mysqli_query($GLOBALS["___mysqli_ston"], $check_table);
            
            if ($table_exists && mysqli_num_rows($table_exists) == 0) {
                // Create the table if it doesn't exist
                $create_table = "CREATE TABLE IF NOT EXISTS bac_log (
                    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    user_id INT(6) NULL,
                    target_id INT(6) NULL,
                    ip_address VARCHAR(50) NULL,
                    action VARCHAR(50) NULL,
                    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                mysqli_query($GLOBALS["___mysqli_ston"], $create_table);
            }
            
            // Log the access attempt - validate IP and use prepared statement (CWE-89)
            $raw_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
            $ip = filter_var(trim(explode(',', $raw_ip)[0]), FILTER_VALIDATE_IP) ?: '0.0.0.0';
            $target_id = $user_exists ? intval($id) : 0;
            $log_stmt = mysqli_prepare(
                $GLOBALS["___mysqli_ston"],
                "INSERT INTO bac_log (user_id, target_id, ip_address) VALUES (?, ?, ?)"
            );
            $cu_id = intval($current_user_id);
            mysqli_stmt_bind_param($log_stmt, 'iis', $cu_id, $target_id, $ip);
            mysqli_stmt_execute($log_stmt);
            mysqli_stmt_close($log_stmt);
        } catch (Exception $e) {
            // Silently fail if logging doesn't work
        }
    }
}
?>