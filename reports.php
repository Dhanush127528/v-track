<?php
require_once 'auth.php';
requireRole(['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Reports | V-Track</title>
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
                        <li class="nav-item"><a class="nav-link active" href="reports.php">History</a></li>
                        <li class="nav-item"><a class="nav-link" href="risky_visitors.php">Risky Visitors</a></li>
                        <li class="nav-item"><a class="nav-link" href="frequent_visitors.php">Frequent Visitors</a></li>
                    <?php endif; ?>
                    
                    <li class="nav-item ms-2"><a class="btn btn-sm btn-outline-danger" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container animate-fade-in">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Visitor History</h3>
                <form class="d-flex align-items-center gap-2" onsubmit="searchHistory(event)">
                    <input type="date" class="form-control" id="startDate" aria-label="Start Date" title="Start Date">
                    <input type="date" class="form-control" id="endDate" aria-label="End Date" title="End Date">
                    <input class="form-control" type="search" id="searchInput" placeholder="Search name or phone..." aria-label="Search">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <!-- Only Admin can clear history (Double check via PHP session too) -->
                    <?php if($_SESSION['role'] === 'admin'): ?>
                    <button class="btn btn-outline-danger" type="button" onclick="clearHistory()">Clear</button>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Host</th>
                            <th>Entry Time</th>
                            <th>Exit Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        <!-- Data loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Custom script for reports page specific logic
        document.addEventListener('DOMContentLoaded', () => {
             loadHistory();
             // Auto-refresh every 5 seconds to solve "reload" issue
             setInterval(() => {
                 const term = document.getElementById('searchInput').value;
                 // Only refresh if user is not actively typing (optional check could be added, but this is simple)
                 loadHistory(term);
             }, 5000);
        });

        function searchHistory(e) {
            e.preventDefault();
            const term = document.getElementById('searchInput').value;
            loadHistory(term);
        }

        function clearHistory() {
            if(!confirm('Are you sure you want to delete ALL visitor history? This cannot be undone.')) return;

            const formData = new FormData();
            formData.append('action', 'clear_history');

            fetch('ajax_handler.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if(data.status === 'success') {
                    alert('History cleared successfully');
                    loadHistory();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(e => alert('Request failed'));
        }

        function loadHistory(search = '') {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            fetch(`ajax_handler.php?action=get_history&search=${encodeURIComponent(search)}&start_date=${startDate}&end_date=${endDate}`)
            .then(r => r.json())
            .then(data => {
                if(data.status === 'success') {
                    const tbody = document.getElementById('historyTableBody');
                    tbody.innerHTML = '';
                    if (data.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No records found</td></tr>';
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
                    // Row coloring based on status
                    if (row.status === 'active') {
                        tr.className = 'bg-success-soft';
                    } else if (row.status === 'overstayed') {
                        tr.className = 'bg-danger-soft';
                    }

                    tr.innerHTML = `
                        <td>${row.name}<br><small class="text-white-50">${row.phone}</small></td>
                        <td>${row.host_employee}</td>
                        <td>${formatDate(row.entry_time)}</td>
                        <td>${formatDate(row.exit_time)}</td>
                        <td><span class="status-badge ${row.status === 'overstayed' ? 'bg-danger-soft' : ('bg-secondary')}">${row.status}</span></td>
                    `;
                    tbody.appendChild(tr);
                });
                }
            });
        }
    </script>
</body>
</html>
