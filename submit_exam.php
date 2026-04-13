<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] != 'POST' || !$conn) {
    header("Location: student_dashboard.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$exam_id = (int)$_POST['exam_id'];
$answers = isset($_POST['ans']) ? $_POST['ans'] : [];
$warnings = isset($_POST['warnings']) ? (int)$_POST['warnings'] : 0;

$marks = 0;
$total = 0;

// Gather correct answers and save to cache for later
$questions_data = [];
$q_res = $conn->query("SELECT id, answer FROM questions WHERE exam_id=$exam_id");
if($q_res) {
    $total = $q_res->num_rows;
    while($row = $q_res->fetch_assoc()) {
        $qid = $row['id'];
        $correct = $row['answer'];
        $is_correct = 0;
        $student_ans = isset($answers[$qid]) ? $answers[$qid] : '';
        
        if($student_ans !== '' && trim(strtolower($student_ans)) == trim(strtolower($correct))) {
            $marks++;
            $is_correct = 1;
        }
        
        $questions_data[] = [
            'question_id' => $qid,
            'student_answer' => $student_ans,
            'is_correct' => $is_correct
        ];
    }
}

// Logic: if warnings >= 3, flag it.
$status = ($warnings >= 3) ? 'flagged' : 'completed';

// Prevent duplicate submission
$check = $conn->query("SELECT id FROM results WHERE user_id=$user_id AND exam_id=$exam_id");
if($check->num_rows == 0 && $total > 0) {
    $stmt = $conn->prepare("INSERT INTO results (user_id, exam_id, marks, total, warnings, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiiis", $user_id, $exam_id, $marks, $total, $warnings, $status);
    $stmt->execute();
    $result_id = $stmt->insert_id;
    
    // Insert individual answers
    $ans_stmt = $conn->prepare("INSERT INTO student_answers (result_id, question_id, student_answer, is_correct) VALUES (?, ?, ?, ?)");
    foreach($questions_data as $qd) {
        $ans_stmt->bind_param("iisi", $result_id, $qd['question_id'], $qd['student_answer'], $qd['is_correct']);
        $ans_stmt->execute();
    }
} else if ($check->num_rows > 0) {
    $result_id = $check->fetch_assoc()['id'];
} else {
    // Zero total questions edge case
    header("Location: student_dashboard.php");
    exit;
}

header("Location: result.php?res=" . $result_id);
exit;
?>
