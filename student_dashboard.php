<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'student') {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$user_id = $_SESSION['user']['id'];

// Get all exams
$exams = $conn->query("SELECT * FROM exams ORDER BY id DESC");

// Get taken exams mapped with results
$taken_query = $conn->query("SELECT id, exam_id, marks, total, warnings, status FROM results WHERE user_id = $user_id");
$taken_exams = [];
while($row = $taken_query->fetch_assoc()) {
    $taken_exams[$row['exam_id']] = $row;
}
?>

<div class="container fade-in">
    <div class="glass-card mb-5 text-center bg-primary text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
        <h2 class="fw-bold text-white mb-2">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h2>
        <p class="mb-0 text-white-50">Select an exam below to begin. Remember, the system is proctored. Do not switch tabs during the exam.</p>
    </div>

    <h4 class="fw-bold mb-4">Available Exams</h4>
    <div class="row">
        <?php if($exams->num_rows > 0): ?>
            <?php while($row = $exams->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="glass-card h-100 d-flex flex-column">
                        <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="text-muted mb-4"><i class="bi bi-clock me-2"></i> Duration: <?php echo $row['timer']; ?> Minutes</p>
                        
                        <div class="mt-auto">
                            <?php if(isset($taken_exams[$row['id']])): 
                                $te = $taken_exams[$row['id']];
                                $pct = ($te['total'] > 0) ? round(($te['marks'] / $te['total']) * 100) : 0;
                            ?>
                                <div class="bg-light p-3 rounded text-center">
                                    <h3 class="fw-bold text-primary mb-0"><?php echo $pct; ?>%</h3>
                                    <small class="text-muted">Score: <?php echo $te['marks']; ?> / <?php echo $te['total']; ?></small>
                                    <?php if($te['status'] == 'flagged'): ?>
                                        <div class="text-danger mt-2 fw-semibold" style="font-size: 0.8rem;">
                                            <i class="bi bi-shield-x"></i> Flagged (<?php echo $te['warnings']; ?> Warnings)
                                        </div>
                                    <?php endif; ?>
                                    <a href="result.php?res=<?php echo $te['id']; ?>" class="btn btn-sm btn-outline-primary w-100 mt-3 rounded-pill"><i class="bi bi-eye"></i> View Question Analysis</a>
                                </div>
                            <?php else: ?>
                                <a href="instructions.php?id=<?php echo $row['id']; ?>" class="btn btn-custom w-100 py-2">Start Exam</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">No exams available right now.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
