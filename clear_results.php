<?php
$c = new mysqli('localhost', 'root', '', 'smart_exam_system');
$c->query('DELETE FROM results');
$c->query('DELETE FROM student_answers');
echo 'Database results cleared.';
?>
