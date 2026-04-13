<?php
// init_db.php
$host = 'localhost';
$user = 'root';
$pass = ''; 
$db_name = 'smart_exam_system';

$initConn = new mysqli($host, $user, $pass);
if ($initConn->connect_error) {
    die("Connection failed: " . $initConn->connect_error);
}

$logs = [];

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS $db_name";
if ($initConn->query($sql) === TRUE) {
    $logs[] = "Database '$db_name' created or already exists.";
} else {
    die("Error creating database: " . $initConn->error);
}

$initConn->select_db($db_name);

// 1. Users Table
$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($initConn->query($users_sql) === TRUE) $logs[] = "Table 'users' ready.";

// Insert default Admin if none exists
$admin_email = 'admin@mastersexam.com';
$check_admin = $initConn->query("SELECT id FROM users WHERE email='$admin_email'");
if($check_admin->num_rows == 0) {
    $hashed_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $ins = "INSERT INTO users (name, email, password, role) VALUES ('Master Admin', '$admin_email', '$hashed_pass', 'admin')";
    if($initConn->query($ins) === TRUE) {
        $logs[] = "Default Admin built. Email: <b>admin@mastersexam.com</b> | Pass: <b>admin123</b>";
    }
}

// 2. Exams Table
$exams_sql = "CREATE TABLE IF NOT EXISTS exams (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    timer INT(11) NOT NULL DEFAULT 60,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($initConn->query($exams_sql) === TRUE) $logs[] = "Table 'exams' ready.";

// 3. Questions Table (Supports MCQ and True/False)
$questions_sql = "CREATE TABLE IF NOT EXISTS questions (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    exam_id INT(11) NOT NULL,
    type ENUM('mcq', 'tf') NOT NULL DEFAULT 'mcq',
    question TEXT NOT NULL,
    op1 VARCHAR(255) NOT NULL,
    op2 VARCHAR(255) NOT NULL,
    op3 VARCHAR(255) NULL,
    op4 VARCHAR(255) NULL,
    answer VARCHAR(255) NOT NULL,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
)";
if ($initConn->query($questions_sql) === TRUE) $logs[] = "Table 'questions' ready.";

// 4. Results Table (With Anti-Cheating Logs)
$results_sql = "CREATE TABLE IF NOT EXISTS results (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    exam_id INT(11) NOT NULL,
    marks INT(11) NOT NULL,
    total INT(11) NOT NULL,
    warnings INT(11) DEFAULT 0,
    status ENUM('completed', 'flagged') DEFAULT 'completed',
    date_taken TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
)";
if ($initConn->query($results_sql) === TRUE) $logs[] = "Table 'results' ready.";

// 5. Student Answers Table (To show correct/incorrect after exam)
$student_answers_sql = "CREATE TABLE IF NOT EXISTS student_answers (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    result_id INT(11) NOT NULL,
    question_id INT(11) NOT NULL,
    student_answer VARCHAR(255) NOT NULL,
    is_correct TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (result_id) REFERENCES results(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
)";
if ($initConn->query($student_answers_sql) === TRUE) $logs[] = "Table 'student_answers' ready.";

$initConn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Initialization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { width: 500px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: none; }
    </style>
</head>
<body>
    <div class="card p-4">
        <h3 class="text-center mb-4 text-primary">System Initialization Complete</h3>
        <ul class="list-group list-group-flush mb-4">
            <?php foreach($logs as $log): ?>
                <li class="list-group-item"><i class="text-success">✔</i> <?php echo $log; ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="index.php" class="btn btn-primary w-100 py-2 rounded-pill">Confirm & Go to Login</a>
    </div>
</body>
</html>
