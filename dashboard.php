<?php
require_once 'auth.php';
requireRole(['security']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Dashboard | V-Track</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">V-Track</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <?php if($_SESSION['role'] === 'receptionist'): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php">Reception Entry</a></li>
                        <li class="nav-item"><a class="nav-link" href="exit.php">Visitor Exit</a></li>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] === 'security'): ?>
                        <li class="nav-item"><a class="nav-link active" href="dashboard.php">Live Dashboard</a></li>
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
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Active Visitors</h3>
                <span class="badge bg-primary">Live Monitor</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Visitor Details</th>
                            <th>Host</th>
                            <th>Entry Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <!-- Action column removed -->
                        </tr>
                    </thead>
                    <tbody id="visitorsTableBody">
                        <!-- Data loaded via AJAX -->
                        <tr><td colspan="5" class="text-center text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
