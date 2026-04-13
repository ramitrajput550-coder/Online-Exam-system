<?php
session_start();
if(isset($_SESSION['user'])) {
    header("Location: " . ($_SESSION['user']['role'] == 'admin' ? "admin_dashboard.php" : "student_dashboard.php"));
    exit;
}
include 'header.php';
include 'db.php';

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && $conn) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])) {
            unset($user['password']); // Don't store password in session
            $_SESSION['user'] = $user;
            header("Location: " . ($user['role'] == 'admin' ? "admin_dashboard.php" : "student_dashboard.php"));
            exit;
        } else {
            $error = "Invalid credentials!";
        }
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<div class="container fade-in">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5">
            <div class="glass-card">
                <div class="text-center mb-4">
                    <i class="bi bi-person-circle display-4 text-primary"></i>
                    <h2 class="mt-2 fw-bold">Student & Admin Login</h2>
                    <p class="text-muted">Access your exam dashboard</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger py-2 rounded-3"><i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">Login</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Don't have an account? </span>
                    <a href="register.php" class="text-primary text-decoration-none fw-semibold">Register here</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
