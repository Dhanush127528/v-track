<?php
require_once 'auth.php';

// Smart Routing: Redirect based on role if not a receptionist
if ($_SESSION['role'] === 'security') {
    header("Location: dashboard.php");
    exit();
}
if ($_SESSION['role'] === 'admin') {
    header("Location: reports.php");
    exit();
}

// Only Receptionists stay on this page
requireRole(['receptionist']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Entry | V-Track</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Splash Screen (Only show on first load) -->
    <div id="splash-screen">
        <img src="assets/images/logo.png" alt="V-Track Logo" class="splash-logo">
        <div class="splash-text">V-TRACK</div>
        <div class="spinner-border text-primary mt-4" role="status" style="width: 2rem; height: 2rem;">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="bi bi-shield-check me-2"></i>V-Track</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if($_SESSION['role'] === 'receptionist'): ?>
                        <li class="nav-item"><a class="nav-link active" href="index.php">Reception Entry</a></li>
                        <li class="nav-item"><a class="nav-link" href="exit.php">Visitor Exit</a></li>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] === 'security'): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Live Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="alerts.php">Security Alerts</a></li>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="reports.php">History</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container animate-fade-in">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="glass-card p-4 p-md-5 mt-4">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Visitor Entry</h2>
                        <p class="text-muted">Log new visitor details below</p>
                    </div>

                    <form id="entryForm">
                        <div class="mb-3">
                            <label for="visitorName" class="form-label">Visitor Name</label>
                            <input type="text" class="form-control" id="visitorName" name="name" required placeholder="Enter Name">
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Enter Phone Number" pattern="\d{10}" maxlength="10" inputmode="numeric" title="Please enter exactly 10 digits">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="host" class="form-label">Meeting Host</label>
                                <input type="text" class="form-control" id="host" name="host" required placeholder="Employee Name">
                            </div>
                            <div class="col-md-6">
                                <label for="duration" class="form-label">Duration (Mins)</label>
                                <select class="form-select" id="duration" name="duration" required>
                                    <option value="1">1 Minute</option>
                                    <option value="2" selected>2 Minutes</option>
                                    <option value="3">3 Minutes</option>
                                    <option value="5">5 Minutes</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="purpose" class="form-label">Purpose of Visit</label>
                            <select class="form-select" id="purpose" name="purpose" required>
                                <option value="" selected disabled>Select Purpose...</option>
                                <option value="Meeting">Meeting</option>
                                <option value="Interview">Interview</option>
                                <option value="Delivery">Delivery</option>
                                <option value="Personal">Personal</option>
                                <option value="Official Work">Official Work</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Log Entry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
