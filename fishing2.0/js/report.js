// Report submission handling
document.addEventListener('DOMContentLoaded', function() {
    const reportForm = document.getElementById('reportForm');
    if(reportForm) {
        reportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Report submitted successfully! Authorities have been notified.');
            window.location.href = 'my-reports.html';
        });
    }
});