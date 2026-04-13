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

// Check if already taken
$check = $conn->query("SELECT id FROM results WHERE user_id=$user_id AND exam_id=$exam_id");
if($check->num_rows > 0) {
    echo "<div class='container mt-5'><div class='alert alert-warning text-center py-4'><h4>Exam Already Completed</h4><p>You cannot take an exam twice.</p><a href='student_dashboard.php' class='btn btn-custom mt-2'>Back to Dashboard</a></div></div>";
    include 'footer.php';
    exit;
}

$exam = $conn->query("SELECT * FROM exams WHERE id=$exam_id")->fetch_assoc();
if(!$exam) {
    header("Location: student_dashboard.php");
    exit;
}

$questions = $conn->query("SELECT * FROM questions WHERE exam_id=$exam_id");
?>

<div class="container fade-in mb-5">
    <!-- Header banner -->
    <div class="glass-card mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($exam['title']); ?></h3>
            <span class="text-danger fw-semibold" id="cheatWarningText" style="display: none;"><i class="bi bi-exclamation-triangle-fill"></i> Warning! Do not switch tabs. System will Auto-Submit.</span>
        </div>
        <div class="timer-box fs-5">
            <i class="bi bi-stopwatch"></i> <span id="timeDisplay">--:--</span>
        </div>
    </div>

    <?php if($questions->num_rows > 0): ?>
        <form id="examForm" method="post" action="submit_exam.php">
            <input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">
            <input type="hidden" name="warnings" id="warningCount" value="0">
            
            <?php 
            $qno = 1;
            while($row = $questions->fetch_assoc()): 
            ?>
                <div class="glass-card mb-4 p-4">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <h5 class="fw-bold mb-0">Q<?php echo $qno++; ?>. <?php echo nl2br(htmlspecialchars($row['question'])); ?></h5>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-3" onclick="clearSelection(<?php echo $row['id']; ?>)" title="Clear Answer"><i class="bi bi-eraser-fill"></i></button>
                    </div>
                    
                    <?php if($row['type'] == 'mcq'): ?>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['op1']); ?>"> <?php echo htmlspecialchars($row['op1']); ?>
                        </label>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['op2']); ?>"> <?php echo htmlspecialchars($row['op2']); ?>
                        </label>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['op3']); ?>"> <?php echo htmlspecialchars($row['op3']); ?>
                        </label>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="<?php echo htmlspecialchars($row['op4']); ?>"> <?php echo htmlspecialchars($row['op4']); ?>
                        </label>
                    <?php else: // True False ?>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="True"> True
                        </label>
                        <label class="option-box d-block w-100">
                            <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="False"> False
                        </label>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>

            <div class="text-center mt-5">
                <button type="submit" id="btnSubmit" class="btn btn-custom px-5 py-3 fs-5"><i class="bi bi-send-check"></i> Submit Exam</button>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-danger text-center">This exam contains no questions yet.</div>
    <?php endif; ?>
</div>

<!-- Scripts for Timer & Anti-Cheating -->
<script>
    let timerValue = <?php echo (int)$exam['timer'] * 60; ?>; // Convert to seconds
    const display = document.getElementById('timeDisplay');
    const form = document.getElementById('examForm');

    // Timer Logic
    const timerInterval = setInterval(function () {
        let minutes = parseInt(timerValue / 60, 10);
        let seconds = parseInt(timerValue % 60, 10);

        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        display.textContent = minutes + ":" + seconds;

        if (--timerValue < 0) {
            clearInterval(timerInterval);
            alert("Time is up! Submitting automatically.");
            autoSubmit();
        }
    }, 1000);

    // Anti-Cheating Logic (Master's level implementation)
    let warnings = 0;
    const warningText = document.getElementById('cheatWarningText');
    const warningInput = document.getElementById('warningCount');
    const MAX_WARNINGS = 3;

    function handleCheatAttempt() {
        warnings++;
        warningInput.value = warnings;
        
        warningText.style.display = 'inline-block';
        setTimeout(() => warningText.style.display = 'none', 3000); // Pulse warning

        if(warnings >= MAX_WARNINGS) {
            clearInterval(timerInterval);
            alert("Cheating Detected! You switched windows too many times. Your exam is auto-submitted and flagged.");
            autoSubmit();
        } else {
            alert(`WARNING (${warnings}/${MAX_WARNINGS}): Focus lost or tab switched. Please stay on this tab or your exam will be terminated!`);
        }
    }

    document.addEventListener("visibilitychange", () => {
        if (document.hidden) {
            handleCheatAttempt();
        }
    });

    // Handle blur explicitly for dual-monitor setups where tab might not fully lose visibility but loses focus
    window.onblur = function() {
        // Debounce slightly to avoid triggering on legitimate browser dialogs like 'alert' we just fired
        setTimeout(() => {
            if(document.activeElement !== document.body && document.activeElement !== null) {
                // Ignore if they just clicked within an iframe or something similar (though we have none)
            } else {
                handleCheatAttempt();
            }
        }, 500); 
    };

    function autoSubmit() {
        // Remove Required bounds for auto-submit
        let reqs = document.querySelectorAll('[required]');
        reqs.forEach(el => el.removeAttribute('required'));
        form.submit();
    }
    
    function clearSelection(qid) {
        let radios = document.getElementsByName('ans[' + qid + ']');
        radios.forEach(r => r.checked = false);
    }

    // Advanced Anti-Cheating Defenses (Master's Level)
    
    // 1. Disable Right-Click (Context Menu)
    document.addEventListener('contextmenu', event => {
        event.preventDefault();
        alert("Action restricted: Right-click is not allowed during the exam!");
    });

    // 2. Disable Copy, Cut, and Paste
    ['copy', 'cut', 'paste'].forEach(function(evt) {
        document.addEventListener(evt, function(e) {
            e.preventDefault();
            alert("Action restricted: Copying or Pasting is not allowed during the exam!");
        });
    });

    // 3. Disable specific keyboard shortcuts (F12, Ctrl+Shift+I, Ctrl+C, Ctrl+V)
    document.addEventListener('keydown', function(event) {
        if (event.key === 'F12' || 
           (event.ctrlKey && event.shiftKey && event.key === 'I') || 
           (event.ctrlKey && (event.key === 'c' || event.key === 'v' || event.key === 'x'))) {
            event.preventDefault();
        }
    });

    // 4. Disable Text Selection via JavaScript (along with CSS user-select:none if we add it to body)
    document.onselectstart = function() {
        return false;
    };
</script>

<style>
    /* Prevent text selection across the whole page */
    body {
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }
</style>

<?php include 'footer.php'; ?>
