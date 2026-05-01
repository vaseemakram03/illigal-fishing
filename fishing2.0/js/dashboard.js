// ============================================
// FISHGUARD - DASHBOARD JAVASCRIPT
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts if on statistics page
    if (document.getElementById('statusChart')) {
        initCharts();
    }
    
    // Initialize report filters
    initReportFilters();
    
    // Initialize export buttons
    initExportButtons();
    
    // Initialize delete confirmations
    initDeleteConfirmations();
});

// Initialize Charts
function initCharts() {
    // Status Chart
    const statusCtx = document.getElementById('statusChart')?.getContext('2d');
    if (statusCtx && window.Chart) {
        const statusData = JSON.parse(document.getElementById('statusData')?.value || '{}');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Verified', 'In Progress', 'Solved', 'Rejected'],
                datasets: [{
                    data: [
                        statusData.pending || 0,
                        statusData.verified || 0,
                        statusData.in_progress || 0,
                        statusData.solved || 0,
                        statusData.rejected || 0
                    ],
                    backgroundColor: ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Monthly Trends Chart
    const trendsCtx = document.getElementById('trendsChart')?.getContext('2d');
    if (trendsCtx && window.Chart) {
        const trendsData = JSON.parse(document.getElementById('trendsData')?.value || '{"labels":[],"data":[]}');
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: trendsData.labels || [],
                datasets: [{
                    label: 'Reports',
                    data: trendsData.data || [],
                    borderColor: '#2e9c4a',
                    backgroundColor: 'rgba(46, 156, 74, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
}

// Initialize Report Filters
function initReportFilters() {
    const filterSelect = document.getElementById('filterStatus');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            const status = this.value;
            const rows = document.querySelectorAll('.report-row');
            
            rows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    const searchInput = document.getElementById('searchReports');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.report-row');
            
            rows.forEach(row => {
                const title = row.querySelector('.report-title')?.textContent.toLowerCase() || '';
                const location = row.querySelector('.report-location')?.textContent.toLowerCase() || '';
                
                if (title.includes(searchTerm) || location.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
}

// Initialize Export Buttons
function initExportButtons() {
    const exportBtn = document.getElementById('exportReports');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            exportToCSV();
        });
    }
    
    const printBtn = document.getElementById('printReports');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            window.print();
        });
    }
}

// Export to CSV
function exportToCSV() {
    const table = document.querySelector('.data-table');
    if (!table) return;
    
    const rows = table.querySelectorAll('tr');
    const csvData = [];
    
    rows.forEach(row => {
        const rowData = [];
        const cells = row.querySelectorAll('th, td');
        cells.forEach(cell => {
            rowData.push('"' + cell.textContent.replace(/"/g, '""') + '"');
        });
        csvData.push(rowData.join(','));
    });
    
    const blob = new Blob([csvData.join('\n')], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'reports_export.csv';
    a.click();
    URL.revokeObjectURL(url);
    
    showToast('Reports exported successfully!', 'success');
}

// Initialize Delete Confirmations
function initDeleteConfirmations() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

// Load Report Details
function loadReportDetails(reportId) {
    fetch(`api/get-report.php?id=${reportId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayReportDetails(data.report);
            } else {
                showToast('Failed to load report details', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred', 'error');
        });
}

// Display Report Details in Modal
function displayReportDetails(report) {
    const modal = document.getElementById('reportModal');
    if (modal) {
        modal.querySelector('.report-title').textContent = report.title;
        modal.querySelector('.report-description').textContent = report.description;
        modal.querySelector('.report-location').textContent = report.location;
        modal.querySelector('.report-date').textContent = formatDate(report.created_at);
        modal.querySelector('.report-status').innerHTML = getStatusBadge(report.status);
        modal.style.display = 'flex';
    }
}

// Update Report Status
function updateReportStatus(reportId, newStatus) {
    const formData = new FormData();
    formData.append('report_id', reportId);
    formData.append('status', newStatus);
    
    fetch('api/update-status.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Status updated successfully!', 'success');
            location.reload();
        } else {
            showToast(data.message || 'Failed to update status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred', 'error');
    });
}

// Get Status Badge HTML
function getStatusBadge(status) {
    const badges = {
        pending: '<span class="badge badge-pending">⏳ Pending</span>',
        verified: '<span class="badge badge-verified">✓ Verified</span>',
        'in-progress': '<span class="badge badge-progress">🔄 In Progress</span>',
        solved: '<span class="badge badge-solved">✅ Solved</span>',
        rejected: '<span class="badge badge-rejected">✗ Rejected</span>'
    };
    return badges[status] || '<span class="badge">' + status + '</span>';
}

// Refresh Dashboard Data
function refreshDashboard() {
    const loader = showLoading();
    
    fetch('api/dashboard-stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStats(data.stats);
                updateRecentReports(data.reports);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            hideLoading(loader);
        });
}

// Update Statistics Display
function updateStats(stats) {
    const statsContainer = document.querySelector('.stats-row');
    if (statsContainer) {
        // Update stat numbers dynamically
        Object.keys(stats).forEach(key => {
            const statElement = document.getElementById(`stat-${key}`);
            if (statElement) {
                statElement.textContent = stats[key];
            }
        });
    }
}

// Update Recent Reports Table
function updateRecentReports(reports) {
    const tableBody = document.querySelector('.reports-table tbody');
    if (tableBody && reports) {
        tableBody.innerHTML = '';
        reports.forEach(report => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${report.report_id}</td>
                <td>${escapeHtml(report.title)}</td>
                <td>${formatDate(report.created_at)}</td>
                <td>${getStatusBadge(report.status)}</td>
                <td><a href="view-report.php?id=${report.report_id}" class="btn-sm">View</a></td>
            `;
            tableBody.appendChild(row);
        });
    }
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}