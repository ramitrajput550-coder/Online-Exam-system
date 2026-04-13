<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$success = '';
$exam_id = isset($_GET['exam_id']) ? (int)$_GET['exam_id'] : 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $e_id = (int)$_POST['exam_id'];
    $type = $_POST['type']; // 'mcq' or 'tf'
    $question = sanitize($_POST['question']);
    
    if($type == 'tf') {
        $op1 = 'True';
        $op2 = 'False';
        $op3 = '';
        $op4 = '';
        $answer = sanitize($_POST['answer_tf']);
    } else {
        $op1 = sanitize($_POST['op1']);
        $op2 = sanitize($_POST['op2']);
        $op3 = sanitize($_POST['op3']);
        $op4 = sanitize($_POST['op4']);
        $answer = sanitize($_POST['answer']);
    }

    $stmt = $conn->prepare("INSERT INTO questions (exam_id, type, question, op1, op2, op3, op4, answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $e_id, $type, $question, $op1, $op2, $op3, $op4, $answer);
    
    if($stmt->execute()) {
        $success = "Question successfully added!";
    }
}

$exams = $conn->query("SELECT id, title FROM exams ORDER BY id DESC");
?>

<div class="container fade-in">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Add Question</h4>
                    <a href="manage_exams.php" class="btn btn-outline-custom btn-sm">Back to Exams</a>
                </div>

                <?php if($success): ?>
                    <div class="alert alert-success py-2"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Select Exam</label>
                        <select name="exam_id" class="form-select" required>
                            <?php while($row = $exams->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>" <?php echo ($exam_id == $row['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Question Type</label>
                        <select name="type" id="qType" class="form-select" onchange="toggleType()" required>
                            <option value="mcq">Multiple Choice Question (MCQ)</option>
                            <option value="tf">True / False</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Question Text</label>
                        <textarea name="question" rows="3" class="form-control" required></textarea>
                    </div>

                    <!-- MCQ Section -->
                    <div id="mcqSection">
                        <div class="row">
                            <div class="col-md-6 mb-3"><input type="text" name="op1" class="form-control" placeholder="Option 1"></div>
                            <div class="col-md-6 mb-3"><input type="text" name="op2" class="form-control" placeholder="Option 2"></div>
                            <div class="col-md-6 mb-3"><input type="text" name="op3" class="form-control" placeholder="Option 3"></div>
                            <div class="col-md-6 mb-3"><input type="text" name="op4" class="form-control" placeholder="Option 4"></div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold text-success">Correct Answer (Must match exactly with the correct option text)</label>
                            <input type="text" name="answer" class="form-control" placeholder="Exactly match one of the options above">
                        </div>
                    </div>

                    <!-- True/False Section -->
                    <div id="tfSection" style="display: none;">
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold text-success">Correct Answer</label>
                            <select name="answer_tf" class="form-select">
                                <option value="True">True</option>
                                <option value="False">False</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">Save Question</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleType() {
    let type = document.getElementById('qType').value;
    if(type === 'tf') {
        document.getElementById('mcqSection').style.display = 'none';
        document.getElementById('tfSection').style.display = 'block';
    } else {
        document.getElementById('mcqSection').style.display = 'block';
        document.getElementById('tfSection').style.display = 'none';
    }
}
</script>

<?php include 'footer.php'; ?>
