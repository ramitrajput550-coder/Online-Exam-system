<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student') {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$exam_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user']['id'];

// Prevent taking it twice
$check = $conn->query("SELECT id FROM results WHERE user_id=$user_id AND exam_id=$exam_id");
if($check->num_rows > 0) {
    header("Location: student_dashboard.php");
    exit;
}

$exam = $conn->query("SELECT * FROM exams WHERE id=$exam_id")->fetch_assoc();
if(!$exam) {
    header("Location: student_dashboard.php");
    exit;
}
?>

<div class="container fade-in py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card text-center mb-4 border-bottom-0 pb-2">
                <i class="bi bi-file-earmark-ruled display-4 text-primary"></i>
                <h2 class="fw-bold mt-3">Exam Instructions</h2>
                <h4 class="text-muted"><?php echo htmlspecialchars($exam['title']); ?></h4>
            </div>

            <div class="glass-card">
                <h5 class="fw-bold mb-3 text-danger"><i class="bi bi-exclamation-triangle-fill"></i> Read carefully before proceeding:</h5>
                
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent">⏱️ <b>Time Limit:</b> You will have exactly <b><?php echo $exam['timer']; ?> minutes</b> to complete this exam. The exam will submit automatically when time runs out.</li>
                    <li class="list-group-item bg-transparent">🖱️ <b>No Right Click/Copy-Paste:</b> Right-clicking, copying, or pasting text is strictly prohibited and disabled in the browser environment.</li>
                    <li class="list-group-item bg-transparent">👁️ <b>Strict Proctoring:</b> Do not switch tabs, minimize the browser, or open other applications. If you lose focus from the exam screen, it will be logged as a warning.</li>
                    <li class="list-group-item bg-transparent text-danger fw-semibold">🛑 <b>Three-Strike Rule:</b> If you trigger 3 proctoring warnings, your exam will be immediately terminated, auto-submitted, and flagged for review.</li>
                </ul>

                <div class="text-center mt-5">
                    <p class="text-muted small">By clicking 'Start Test', you agree to the rules above.</p>
                    <a href="take_exam.php?id=<?php echo $exam['id']; ?>" class="btn btn-custom px-5 py-3 fs-5"><i class="bi bi-play-circle me-2"></i>I Agree & Start Test</a>
                    <a href="student_dashboard.php" class="btn btn-outline-secondary px-5 py-3 fs-5 ms-3"><i class="bi bi-x-circle me-2"></i>Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
