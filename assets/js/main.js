document.addEventListener('DOMContentLoaded', function () {

    // Splash Screen Logic
    const splash = document.getElementById('splash-screen');
    if (splash) {
        if (!sessionStorage.getItem('splashShown')) {
            // First time - show splash then hide
            setTimeout(() => {
                splash.classList.add('hidden');
                sessionStorage.setItem('splashShown', 'true');
            }, 2000);
        } else {
            // Already shown - hide immediately
            splash.classList.add('hidden');
        }
    }

    // Auto-check overstays every minute
    setInterval(checkOverstays, 60000);
    checkOverstays(); // Initial check

    // Add Visitor Form Submission
    const entryForm = document.getElementById('entryForm');
    if (entryForm) {
        entryForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Strict 10-digit phone validation
            const phoneInput = document.getElementById('phone');
            const phoneVal = phoneInput.value.trim();
            if (!/^\d{10}$/.test(phoneVal)) {
                alert('Error: Phone number must be exactly 10 digits.');
                phoneInput.focus();
                return;
            }

            const formData = new FormData(this);
            formData.append('action', 'add_visitor');

            fetch('ajax_handler.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Visitor Logged Successfully!');
                        entryForm.reset();
                        document.getElementById('visitorName').focus(); // Auto-focus
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    }

    // Dashboard Data Fetching
    if (document.getElementById('visitorsTableBody')) {
        loadDashboard();
        setInterval(loadDashboard, 30000); // Refresh every 30s
    }

    // Alerts Data Fetching
    if (document.getElementById('alertsContainer')) {
        loadAlerts();
        setInterval(loadAlerts, 30000);
    }
});

function checkOverstays() {
    fetch('ajax_handler.php?action=check_overstays')
        .then(r => r.json())
        .catch(e => console.error(e));
}

function loadDashboard() {
    fetch('ajax_handler.php?action=get_dashboard_data')
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                const tbody = document.getElementById('visitorsTableBody');
                if (!tbody) return; // Guard clause

                tbody.innerHTML = '';
                if (data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No active visitors</td></tr>';
                    return;
                }

                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    const isOverstay = row.status === 'overstayed';
                    const isActive = row.status === 'active';

                    if (isOverstay) {
                        tr.className = 'bg-danger-soft';
                    } else if (isActive) {
                        tr.className = 'bg-success-soft';
                    }

                    // Risk Logic
                    let nameHtml = row.name;
                    if (row.overstay_history >= 2) {
                        // Prominent Red Badge for Security Awareness
                        nameHtml += ` <span class="badge bg-danger ms-2 animation-blink">⚠️ RISKY VISITOR</span>`;
                    }

                    // Date Formatting
                    const [datePart, timePart] = row.entry_time.split(' ');
                    const formattedDate = datePart.split('-').reverse().join('-');

                    tr.innerHTML = `
                    <td>${nameHtml}<br><small class="text-white-50">${row.phone}</small></td>
                    <td>${row.host_employee}</td>
                    <td>${formattedDate}<br><small class="text-white">${timePart}</small></td>
                    <td>${row.expected_duration_minutes} mins</td>
                    <td>
                        <span class="status-badge ${isOverstay ? 'bg-danger-soft' : (isActive ? 'bg-success-soft' : 'bg-secondary-soft')}">
                            ${row.status}
                        </span>
                    </td>
                    <!-- No Action Column here -->
                `;
                    tbody.appendChild(tr);
                });
            }
        });
}

function loadExitTable() {
    fetch('ajax_handler.php?action=get_dashboard_data') // Reusing same endpoint as it gets active visitors
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                const tbody = document.getElementById('exitTableBody');
                if (!tbody) return;

                tbody.innerHTML = '';
                if (data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No active visitors to exit</td></tr>';
                    return;
                }

                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    const isOverstay = row.status === 'overstayed';
                    const isActive = row.status === 'active';

                    if (isOverstay) {
                        tr.className = 'bg-danger-soft';
                    } else if (isActive) {
                        tr.className = 'bg-success-soft';
                    }

                    // Date Formatting
                    const [datePart, timePart] = row.entry_time.split(' ');
                    const formattedDate = datePart.split('-').reverse().join('-');

                    tr.innerHTML = `
                    <td>${row.name}<br><small class="text-muted">${row.phone}</small></td>
                    <td>${row.host_employee}</td>
                    <td>${formattedDate}<br><small class="text-white">${timePart}</small></td>
                    <td>${row.expected_duration_minutes}m</td>
                    <td>
                        <span class="status-badge ${isOverstay ? 'bg-danger-soft' : (isActive ? 'bg-success-soft' : 'bg-secondary-soft')}">
                            ${row.status}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning" onclick="markExit(${row.visit_id})">Mark Exit</button>
                    </td>
                `;
                    tbody.appendChild(tr);
                });
            }
        });
}

function loadAlerts() {
    fetch('ajax_handler.php?action=get_alerts')
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                const container = document.getElementById('alertsContainer');
                container.innerHTML = '';
                if (data.data.length === 0) {
                    container.innerHTML = '<p class="text-muted text-center py-4">No active alerts. All good!</p>';
                    return;
                }
                data.data.forEach(alert => {
                    const div = document.createElement('div');
                    div.className = 'col-md-4 mb-3';
                    div.innerHTML = `
                    <div class="glass-card p-3 border-danger">
                        <div class="d-flex justify-content-between align-items-start">
                            <h5 class="text-danger mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Overstay Alert</h5>
                            <small class="text-muted text-end">${alert.created_at}</small>
                        </div>
                        <p class="mb-1"><strong>Visitor:</strong> ${alert.name}</p>
                        <p class="mb-2"><strong>Host:</strong> ${alert.host_employee}</p>
                        <a href="dashboard.php" class="btn btn-sm btn-danger w-100">View Details</a>
                    </div>
                `;
                    container.appendChild(div);
                });
            }
        });
}

function markExit(visitId) {
    if (!confirm('Confirm visitor exit?')) return;

    const formData = new FormData();
    formData.append('action', 'mark_exit');
    formData.append('visit_id', visitId);

    fetch('ajax_handler.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                // Refresh table - check which one is active
                if (document.getElementById('exitTableBody')) {
                    loadExitTable();
                } else {
                    loadDashboard();
                }
            } else {
                alert(data.message);
            }
        });
}
