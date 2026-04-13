<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

// Fetch Analytics
$exam_count = $conn->query("SELECT COUNT(*) as c FROM exams")->fetch_assoc()['c'];
$student_count = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='student'")->fetch_assoc()['c'];
$total_attempts = $conn->query("SELECT COUNT(*) as c FROM results")->fetch_assoc()['c'];

// Chart Data (Scores grouped by Exam)
$chart_res = $conn->query("SELECT e.title, AVG(r.marks/r.total*100) as avg_score FROM results r JOIN exams e ON r.exam_id = e.id GROUP BY e.id LIMIT 5");
$labels = [];
$data = [];
while($row = $chart_res->fetch_assoc()) {
    $labels[] = $row['title'];
    $data[] = round($row['avg_score'], 1);
}
?>

<div class="container fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Admin Analytics</h2>
        <a href="manage_exams.php" class="btn btn-custom">Create New Exam</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="glass-card text-center py-4">
                <i class="bi bi-journal-text fs-1 text-primary"></i>
                <h3 class="mt-3 fw-bold"><?php echo $exam_count; ?></h3>
                <p class="text-muted mb-0">Total Exams</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center py-4">
                <i class="bi bi-people fs-1 text-success"></i>
                <h3 class="mt-3 fw-bold"><?php echo $student_count; ?></h3>
                <p class="text-muted mb-0">Registered Students</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card text-center py-4">
                <i class="bi bi-check2-circle fs-1 text-warning"></i>
                <h3 class="mt-3 fw-bold"><?php echo $total_attempts; ?></h3>
                <p class="text-muted mb-0">Total Exam Attempts</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="glass-card">
                <h5 class="fw-bold mb-4">Average Scores by Exam</h5>
                <canvas id="scoreChart" height="100"></canvas>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card">
                <h5 class="fw-bold mb-4">Recent Activity</h5>
                <?php
                $recent = $conn->query("SELECT u.name, e.title, r.marks, r.total, r.warnings FROM results r JOIN users u ON r.user_id=u.id JOIN exams e ON r.exam_id=e.id ORDER BY r.id DESC LIMIT 4");
                if($recent->num_rows > 0):
                    while($act = $recent->fetch_assoc()):
                ?>
                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                        <i class="bi bi-person-circle fs-3 text-secondary me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($act['name']); ?></h6>
                            <small class="text-muted">Completed <b><?php echo htmlspecialchars($act['title']); ?></b></small><br>
                            <?php if($act['warnings'] > 0): ?>
                                <small class="text-danger"><i class="bi bi-exclamation-triangle"></i> Flagged (Cheat warnings: <?php echo $act['warnings']; ?>)</small>
                            <?php else: ?>
                                <small class="text-success"><i class="bi bi-shield-check"></i> Clean Session</small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else:
                ?>
                    <p class="text-muted text-center mt-4">No recent activity found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('scoreChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Average Score (%)',
                data: <?php echo json_encode($data); ?>,
                backgroundColor: 'rgba(67, 24, 255, 0.7)',
                borderRadius: 5
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
</script>

<?php include 'footer.php'; ?>
