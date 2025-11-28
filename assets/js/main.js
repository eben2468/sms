/**
 * School Management System - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const closeMobileMenuButton = document.querySelector('.close-mobile-menu');
    const mobileSidebar = document.querySelector('.mobile-sidebar');
    
    if (mobileMenuButton && mobileSidebar) {
        mobileMenuButton.addEventListener('click', function() {
            mobileSidebar.classList.remove('hidden');
        });
    }
    
    if (closeMobileMenuButton && mobileSidebar) {
        closeMobileMenuButton.addEventListener('click', function() {
            mobileSidebar.classList.add('hidden');
        });
    }
    
    // Flash messages auto-dismiss
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(message) {
        setTimeout(function() {
            message.classList.add('opacity-0');
            setTimeout(function() {
                message.remove();
            }, 300);
        }, 5000);
    });
    
    // Initialize datepickers
    const datepickers = document.querySelectorAll('.datepicker');
    if (datepickers.length > 0 && typeof flatpickr !== 'undefined') {
        datepickers.forEach(function(picker) {
            flatpickr(picker, {
                dateFormat: "Y-m-d",
                allowInput: true
            });
        });
    }
    
    // Initialize select2 dropdowns
    const enhancedSelects = document.querySelectorAll('.select2');
    if (enhancedSelects.length > 0 && typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        jQuery(enhancedSelects).select2({
            width: '100%'
        });
    }
    
    // Form validation
    const forms = document.querySelectorAll('form.needs-validation');
    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });
    
    // Initialize tooltips
    initTooltips();
    
    // Initialize charts if they exist
    initCharts();
    
    // Initialize file upload previews
    initFileUploads();
    
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-persistent)');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.style.display = 'none';
            }, 500);
        });
    }, 5000);
});

/**
 * Initialize tooltips
 */
function initTooltips() {
    const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
    tooltipTriggers.forEach(trigger => {
        trigger.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
            tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
            tooltip.style.opacity = '1';
            
            this.addEventListener('mouseleave', function() {
                tooltip.remove();
            });
        });
    });
}

/**
 * Initialize charts if they exist
 */
function initCharts() {
    // Dashboard charts
    const attendanceChartEl = document.getElementById('attendanceChart');
    if (attendanceChartEl) {
        new Chart(attendanceChartEl, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Student Attendance',
                    data: [95, 92, 90, 85, 87, 82, 80, 91, 89, 88, 86, 90],
                    borderColor: '#3B82F6',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    const feeChartEl = document.getElementById('feeCollectionChart');
    if (feeChartEl) {
        new Chart(feeChartEl, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Fee Collection',
                    data: [12000, 19000, 15000, 14000, 22000, 30000, 15000, 21000, 18000, 19000, 23000, 25000],
                    backgroundColor: '#3B82F6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    const gradeChartEl = document.getElementById('gradeDistributionChart');
    if (gradeChartEl) {
        new Chart(gradeChartEl, {
            type: 'pie',
            data: {
                labels: ['A', 'B', 'C', 'D', 'F'],
                datasets: [{
                    data: [30, 40, 15, 10, 5],
                    backgroundColor: ['#10B981', '#3B82F6', '#F59E0B', '#6366F1', '#EF4444']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
}

/**
 * Initialize file upload previews
 */
function initFileUploads() {
    const fileInputs = document.querySelectorAll('.custom-file-input');
    
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const label = this.nextElementSibling;
            const files = this.files;
            
            if (files.length === 0) {
                label.textContent = 'Choose file';
                return;
            }
            
            if (files.length === 1) {
                label.textContent = files[0].name;
            } else {
                label.textContent = `${files.length} files selected`;
            }
            
            // Image preview
            const preview = this.parentElement.querySelector('.file-preview');
            if (preview && files[0] && files[0].type.startsWith('image/')) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                
                reader.readAsDataURL(files[0]);
            }
        });
    });
}

/**
 * Show confirmation dialog
 * @param {string} message 
 * @param {function} callback 
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

/**
 * Format currency
 * @param {number} amount 
 * @param {string} currency 
 * @returns {string}
 */
function formatCurrency(amount, currency = 'USD') {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency
    }).format(amount);
}

/**
 * Format date
 * @param {string} dateString 
 * @returns {string}
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

/**
 * Print element
 * @param {string} elementId 
 */
function printElement(elementId) {
    const element = document.getElementById(elementId);
    const originalContents = document.body.innerHTML;
    
    document.body.innerHTML = element.innerHTML;
    window.print();
    document.body.innerHTML = originalContents;
    
    // Reinitialize scripts after printing
    document.dispatchEvent(new Event('DOMContentLoaded'));
}

/**
 * Export table to CSV
 * @param {string} tableId 
 * @param {string} filename 
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    for (let i = 0; i < rows.length; i++) {
        const row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length; j++) {
            // Replace any commas in the cell with a space to avoid CSV issues
            let text = cols[j].innerText.replace(/,/g, ' ');
            // Wrap in quotes to handle any special characters
            row.push('"' + text + '"');
        }
        
        csv.push(row.join(','));
    }
    
    downloadCSV(csv.join('\n'), filename);
}

/**
 * Download CSV file
 * @param {string} csv 
 * @param {string} filename 
 */
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], {type: 'text/csv'});
    const downloadLink = document.createElement('a');
    
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
} 