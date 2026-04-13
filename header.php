<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Exam System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">Online<span>Exam</span></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <?php if(isset($_SESSION['user'])): ?>
                    <li class="nav-item me-3">
                        <span class="text-secondary">Hello, <b class="text-dark"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></b></span>
                    </li>
                    <?php if($_SESSION['user']['role'] == 'admin'): ?>
                        <li class="nav-item me-2"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
                        <li class="nav-item me-2"><a class="nav-link" href="manage_exams.php">Manage Exams</a></li>
                    <?php else: ?>
                        <li class="nav-item me-2"><a class="nav-link" href="student_dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-danger rounded-pill px-4 ms-2">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item me-2"><a class="nav-link" href="index.php">Login</a></li>
                    <li class="nav-item"><a href="register.php" class="btn btn-custom">Get Started</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
