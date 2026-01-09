<?php
require_once 'auth.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frequent Visitors | V-Track</title>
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
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Live Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="alerts.php">Security Alerts</a></li>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="reports.php">History</a></li>
                        <li class="nav-item"><a class="nav-link" href="risky_visitors.php">Risky Visitors</a></li>
                        <li class="nav-item"><a class="nav-link active" href="frequent_visitors.php">Frequent Visitors</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container animate-fade-in">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0 text-primary">🔁 Frequent Visitors</h3>
                <small class="text-muted">3+ visits in last 30 days</small>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Visitor Name</th>
                            <th>Phone</th>
                            <th>Recent Visits (30 Days)</th>
                            <th>First Recent Visit</th>
                            <th>Last Recent Visit</th>
                        </tr>
                    </thead>
                    <tbody id="frequentTableBody">
                        <!-- Data loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            fetch('ajax_handler.php?action=get_frequent_visitors')
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById('frequentTableBody');
                tbody.innerHTML = '';
                if(data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No frequent visitors found</td></tr>';
                    return;
                }
                function formatDate(dateTimeStr) {
                    if (!dateTimeStr) return '-';
                    const [date, time] = dateTimeStr.split(' ');
                    const [y, m, d] = date.split('-');
                    return `${d}-${m}-${y}<br>${time}`;
                }

                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="fw-bold text-primary">${row.name}</td>
                        <td>${row.phone}</td>
                        <td><span class="badge bg-primary">${row.recent_visits} Visits</span></td>
                        <td>${formatDate(row.first_recent_visit)}</td>
                        <td>${formatDate(row.last_recent_visit)}</td>
                    `;
                    tbody.appendChild(tr);
                });
            });
        });
    </script>
</body>
</html>
