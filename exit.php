<?php
require_once 'auth.php';
requireRole(['receptionist']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Exit | V-Track</title>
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
                    <li class="nav-item"><a class="nav-link active" href="exit.php">Visitor Exit</a></li>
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
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Visitor Exit</h3>
                <span class="badge bg-warning text-dark">Check-out Mode</span>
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="exitTableBody">
                        <!-- Data loaded via AJAX -->
                        <tr><td colspan="6" class="text-center text-muted">Loading active visitors...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Specific script to load data for exit page
        document.addEventListener('DOMContentLoaded', () => {
             // Reuse dashboard data but trigger different render if needed, 
             // or sticking to 'loadDashboard' but we need to know we are on exit page.
             // Best to have a dedicated function in main.js or a flag.
             // Let's call a specific function we will add to main.js
             loadExitTable();
             setInterval(loadExitTable, 30000);
        });
    </script>
</body>
</html>
