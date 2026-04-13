<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$success = '';

// Handle Exam Creation
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create') {
    $title = sanitize($_POST['title']);
    $timer = (int)$_POST['timer'];
    $stmt = $conn->prepare("INSERT INTO exams (title, timer) VALUES (?, ?)");
    $stmt->bind_param("si", $title, $timer);
    if($stmt->execute()) $success = "Exam created successfully!";
}

// Handle Exam Deletion
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM exams WHERE id = $id");
    header("Location: manage_exams.php");
    exit;
}

$exams = $conn->query("SELECT * FROM exams ORDER BY id DESC");
?>

<div class="container fade-in">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card mb-4">
                <h4 class="fw-bold mb-4">Create Exam</h4>
                <?php if($success): ?>
                    <div class="alert alert-success py-2"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Exam Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Computer Networks" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Timer (in Minutes)</label>
                        <input type="number" name="timer" class="form-control" value="60" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Create Exam</button>
                </form>
            </div>
            
            <a href="add_question.php" class="btn btn-outline-custom w-100 py-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-plus-circle me-2"></i> Add Questions to Exams
            </a>
        </div>
        
        <div class="col-md-8">
            <div class="glass-card">
                <h4 class="fw-bold mb-4">Existing Exams</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Duration</th>
                                <th>Questions</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $exams->fetch_assoc()): 
                                $q_count = $conn->query("SELECT count(*) as c FROM questions WHERE exam_id=".$row['id'])->fetch_assoc()['c'];
                            ?>
                            <tr>
                                <td class="fw-semibold text-primary"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo $row['timer']; ?> mins</td>
                                <td><span class="badge bg-secondary rounded-pill"><?php echo $q_count; ?></span></td>
                                <td>
                                    <a href="add_question.php?exam_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary rounded-pill px-3">Add Qs</a>
                                    <a href="manage_exams.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger rounded-pill px-3 ms-1" onclick="return confirm('Delete this exam and all its questions?');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($exams->num_rows == 0): ?>
                                <tr><td colspan="4" class="text-center text-muted">No exams found. Create one!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
