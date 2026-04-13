<?php
session_start();
if(isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
include 'header.php';
include 'db.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && $conn) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $role = 'student'; // Force student role on open registration for security

    // Check email
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if($check->get_result()->num_rows > 0) {
        $error = "Email is already registered!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed, $role);
        
        if($stmt->execute()) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<div class="container fade-in">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-5">
            <div class="glass-card">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Create Account</h2>
                    <p class="text-muted">Join the online exam platform</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-danger py-2 rounded-3"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success py-2 rounded-3"><?php echo $success; ?> <a href="index.php" class="alert-link">Login</a></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6" placeholder="Min 6 characters">
                    </div>
                    <button type="submit" class="btn btn-custom w-100 py-2 fs-5">Register</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Already have an account? </span>
                    <a href="index.php" class="text-primary text-decoration-none fw-semibold">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
