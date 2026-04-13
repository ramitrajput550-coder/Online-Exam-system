<?php
$c = new mysqli('localhost', 'root', '', 'smart_exam_system');
$res=$c->query('SHOW TABLES LIKE "student_answers"');
if($res->num_rows > 0) {
    echo 'Table exists!';
    // Check columns
    $cols = $c->query('SHOW COLUMNS FROM student_answers');
    while($row = $cols->fetch_assoc()) echo $row['Field'] . " ";
}
else {
    echo 'Table missing!';
}
?>
