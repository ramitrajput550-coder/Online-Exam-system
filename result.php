<?php
session_start();
if(!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$res_id = isset($_GET['res']) ? (int)$_GET['res'] : 0;
$user_id = $_SESSION['user']['id'];

$result = $conn->query("SELECT r.*, e.title FROM results r JOIN exams e ON r.exam_id=e.id WHERE r.id=$res_id AND r.user_id=$user_id");

if($result->num_rows == 0) {
    header("Location: student_dashboard.php");
    exit;
}

$data = $result->fetch_assoc();
$percentage = ($data['total'] > 0) ? round(($data['marks'] / $data['total']) * 100) : 0;

$color = 'success';
if($percentage < 50) $color = 'danger';
if($percentage >= 50 && $percentage < 80) $color = 'warning';

?>

<div class="container fade-in">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="glass-card mb-4 mt-4">
                <i class="bi bi-award-fill text-<?php echo $color; ?>" style="font-size: 5rem;"></i>
                <h2 class="fw-bold mt-3">Exam Completed!</h2>
                <h5 class="text-muted"><?php echo htmlspecialchars($data['title']); ?></h5>

                <?php if($data['status'] == 'flagged'): ?>
                    <div class="alert alert-danger mt-4 text-start">
                        <h5><i class="bi bi-shield-lock-fill"></i> Cheating Violation</h5>
                        <p class="mb-0">Your exam was flagged by the automated proctoring system due to multiple environment focus losses. Your result has been submitted to your instructors for further review.</p>
                    </div>
                <?php endif; ?>

                <div class="display-3 fw-bold text-<?php echo $color; ?> mt-4 mb-2">
                    <?php echo $percentage; ?>%
                </div>
                <p class="fs-5 text-muted mb-5">You scored <?php echo $data['marks']; ?> out of <?php echo $data['total']; ?></p>
                
                <a href="student_dashboard.php" class="btn btn-custom px-5 py-3 rounded-pill btn-lg mb-3">Return to Dashboard</a>
            </div>
        </div>
    </div>
    
    <!-- Detailed Analysis Section -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card mb-5 p-4">
                <h4 class="fw-bold mb-4"><i class="bi bi-file-earmark-bar-graph"></i> Question Analysis</h4>
                
                <?php 
                $ans_query = $conn->query("SELECT q.question, q.answer AS correct_answer, sa.student_answer, sa.is_correct FROM student_answers sa JOIN questions q ON sa.question_id = q.id WHERE sa.result_id = $res_id");
                
                if($ans_query && $ans_query->num_rows > 0): 
                    $qnum = 1;
                    while($ans = $ans_query->fetch_assoc()):
                ?>
                    <div class="card mb-3 border-0 shadow-sm <?php echo $ans['is_correct'] ? 'border-start border-success border-4' : 'border-start border-danger border-4'; ?>">
                        <div class="card-body">
                            <h6 class="fw-bold">Q<?php echo $qnum++; ?>. <?php echo nl2br(htmlspecialchars($ans['question'])); ?></h6>
                            
                            <div class="mt-3">
                                <?php if($ans['is_correct']): ?>
                                    <p class="text-success mb-1"><i class="bi bi-check-circle-fill"></i> <strong>Your Answer:</strong> <?php echo htmlspecialchars($ans['student_answer']); ?></p>
                                <?php else: ?>
                                    <?php if(empty($ans['student_answer'])): ?>
                                        <p class="text-danger mb-1"><i class="bi bi-x-circle-fill"></i> <strong>Your Answer:</strong> <em>Not Answered</em></p>
                                    <?php else: ?>
                                        <p class="text-danger mb-1"><i class="bi bi-x-circle-fill"></i> <strong>Your Answer:</strong> <del><?php echo htmlspecialchars($ans['student_answer']); ?></del></p>
                                    <?php endif; ?>
                                    <p class="text-success mb-0"><i class="bi bi-check2-all"></i> <strong>Correct Answer:</strong> <?php echo htmlspecialchars($ans['correct_answer']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else:
                ?>
                    <div class="alert alert-info border-0 shadow-sm"><i class="bi bi-info-circle"></i> Detailed analysis is not available for this exam.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    <?php if($percentage >= 50 && $data['status'] != 'flagged'): ?>
        confetti({
            particleCount: 150,
            spread: 80,
            origin: { y: 0.6 }
        });
    <?php endif; ?>
</script>

<?php include 'footer.php'; ?>
