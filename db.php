<?php
// db.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password
$db_name = 'smart_exam_system';

try {
    $conn = new mysqli($host, $user, $pass, $db_name);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    // If database doesn't exist, this script will fail gracefully,
    // allowing init_db.php to function without crashing before DB creation.
    if(strpos($e->getMessage(), 'Unknown database') !== false) {
        $conn = null;
    } else {
        die("Database Error: " . $e->getMessage());
    }
}

// Helper function to sanitize inputs
function sanitize($data) {
    global $conn;
    if($conn) {
        return $conn->real_escape_string(htmlspecialchars(trim($data)));
    }
    return htmlspecialchars(trim($data));
}
?>
