/**
 * Custom JavaScript untuk Aplikasi Manajemen Pegawai
 * Author: Kejuruan (WH)
 * Version: 1.0.0
 */

// ===========================================
// GLOBAL VARIABLES & CONFIGURATION
// ===========================================

const APP_CONFIG = {
    animationDuration: 300,
    toastDuration: 3000,
    autoSaveInterval: 30000, // 30 seconds
    maxFileSize: 2097152, // 2MB
    allowedFileTypes: ['image/jpeg', 'image/jpg', 'image/png', 'image/gif']
};

// ===========================================
// DOCUMENT READY
// ===========================================

$(document).ready(function() {
    
    // Initialize all components
    initializeComponents();
    
    // Setup event listeners
    setupEventListeners();
    
    // Initialize tooltips
    initTooltips();
    
    // Initialize DataTables
    initDataTables();
    
    // Auto-hide alerts after 5 seconds
    autoHideAlerts();
    
    // Form validation
    setupFormValidation();
    
    // Image preview
    setupImagePreview();
    
    // Confirm dialogs
    setupConfirmDialogs();
    
    // Auto logout warning
    setupAutoLogout();
    
    // Print functionality
    setupPrintHandlers();
    
    console.log('✓ Aplikasi Manajemen Pegawai loaded successfully!');
});

// ===========================================
// INITIALIZATION FUNCTIONS
// ===========================================

/**
 * Initialize all components
 */
function initializeComponents() {
    // Animate cards on page load
    $('.card').addClass('animate__animated animate__fadeIn');
    
    // Add loading overlay functionality
    createLoadingOverlay();
    
    // Initialize select2 if available
    if ($.fn.select2) {
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%'
        });
    }
    
    // Initialize date picker
    if ($.fn.datepicker) {
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
    }
}

/**
 * Setup all event listeners
 */
function setupEventListeners() {
    // Search functionality
    $('#searchInput').on('keyup', debounce(handleSearch, 300));
    
    // Export buttons
    $('.btn-export-excel').on('click', exportToExcel);
    $('.btn-export-csv').on('click', exportToCSV);
    
    // Print buttons
    $('.btn-print').on('click', handlePrint);
    
    // Reset form buttons
    $('.btn-reset').on('click', handleResetForm);
    
    // Toggle password visibility
    $('.toggle-password').on('click', togglePasswordVisibility);
    
    // Sidebar toggle
    $('#sidebarToggle').on('click', toggleSidebar);
    
    // Modal events
    $('.modal').on('show.bs.modal', onModalShow);
    $('.modal').on('hidden.bs.modal', onModalHide);
}

/**
 * Initialize tooltips
 */
function initTooltips() {
    $('[data-toggle="tooltip"]').tooltip({
        delay: { show: 500, hide: 100 },
        animation: true
    });
}

/**
 * Initialize DataTables
 */
function initDataTables() {
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
            },
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            initComplete: function() {
                console.log('✓ DataTables initialized');
            }
        });
    }
}

// ===========================================
// ALERT & NOTIFICATION FUNCTIONS
// ===========================================

/**
 * Show sweet alert notification
 */
function showAlert(type, title, message, timer = 3000) {
    Swal.fire({
        icon: type,
        title: title,
        text: message,
        timer: timer,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        timerProgressBar: true
    });
}

/**
 * Show confirmation dialog
 */
function showConfirm(title, message, confirmCallback, cancelCallback = null) {
    Swal.fire({
        title: title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed && confirmCallback) {
            confirmCallback();
        } else if (!result.isConfirmed && cancelCallback) {
            cancelCallback();
        }
    });
}

/**
 * Auto hide Bootstrap alerts
 */
function autoHideAlerts() {
    $('.alert:not(.alert-permanent)').each(function() {
        const $alert = $(this);
        setTimeout(function() {
            $alert.fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    });
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    const bgColor = {
        'success': '#28a745',
        'error': '#dc3545',
        'warning': '#ffc107',
        'info': '#17a2b8'
    }[type] || '#17a2b8';
    
    Toastify({
        text: message,
        duration: 3000,
        gravity: "top",
        position: "right",
        backgroundColor: bgColor,
        stopOnFocus: true,
        onClick: function(){}
    }).showToast();
}

// ===========================================
// FORM VALIDATION & HANDLING
// ===========================================

/**
 * Setup form validation
 */
function setupFormValidation() {
    // Validate on submit
    $('form.needs-validation').on('submit', function(e) {
        const form = this;
        
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            showAlert('error', 'Validasi Gagal', 'Mohon lengkapi semua field yang required!');
        }
        
        form.classList.add('was-validated');
    });
    
    // Real-time validation
    $('.form-control').on('blur', function() {
        validateField($(this));
    });
}

/**
 * Validate single field
 */
function validateField($field) {
    const value = $field.val().trim();
    const type = $field.attr('type');
    const required = $field.prop('required');
    
    let isValid = true;
    let errorMessage = '';
    
    // Required validation
    if (required && !value) {
        isValid = false;
        errorMessage = 'Field ini wajib diisi';
    }
    
    // Email validation
    if (type === 'email' && value) {
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(value)) {
            isValid = false;
            errorMessage = 'Format email tidak valid';
        }
    }
    
    // Phone validation
    if ($field.hasClass('phone-input') && value) {
        const phonePattern = /^[0-9]{10,15}$/;
        if (!phonePattern.test(value)) {
            isValid = false;
            errorMessage = 'Format telepon tidak valid (10-15 digit)';
        }
    }
    
    // NIP validation
    if ($field.hasClass('nip-input') && value) {
        if (value.length < 5) {
            isValid = false;
            errorMessage = 'NIP minimal 5 karakter';
        }
    }
    
    // Display validation result
    if (isValid) {
        $field.removeClass('is-invalid').addClass('is-valid');
        $field.siblings('.invalid-feedback').text('');
    } else {
        $field.removeClass('is-valid').addClass('is-invalid');
        $field.siblings('.invalid-feedback').text(errorMessage);
    }
    
    return isValid;
}

/**
 * Reset form
 */
function handleResetForm(e) {
    e.preventDefault();
    const $form = $(this).closest('form');
    
    showConfirm(
        'Reset Form',
        'Apakah Anda yakin ingin mereset form ini?',
        function() {
            $form[0].reset();
            $form.removeClass('was-validated');
            $('.form-control').removeClass('is-valid is-invalid');
            showToast('Form berhasil direset', 'info');
        }
    );
}

// ===========================================
// IMAGE & FILE HANDLING
// ===========================================

/**
 * Setup image preview
 */
function setupImagePreview() {
    $('input[type="file"].image-input').on('change', function(e) {
        const file = e.target.files[0];
        const $preview = $(this).data('preview') ? $($(this).data('preview')) : $(this).siblings('.image-preview');
        
        if (file) {
            // Validate file type
            if (!APP_CONFIG.allowedFileTypes.includes(file.type)) {
                showAlert('error', 'Tipe File Salah', 'Hanya file gambar (JPG, PNG, GIF) yang diperbolehkan!');
                $(this).val('');
                return;
            }
            
            // Validate file size
            if (file.size > APP_CONFIG.maxFileSize) {
                showAlert('error', 'File Terlalu Besar', 'Ukuran file maksimal 2MB!');
                $(this).val('');
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                $preview.attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        }
    });
}

/**
 * Validate file upload
 */
function validateFileUpload(file) {
    // Check file type
    if (!APP_CONFIG.allowedFileTypes.includes(file.type)) {
        return {
            valid: false,
            message: 'Tipe file tidak valid. Hanya JPG, PNG, dan GIF yang diperbolehkan.'
        };
    }
    
    // Check file size
    if (file.size > APP_CONFIG.maxFileSize) {
        return {
            valid: false,
            message: 'Ukuran file terlalu besar. Maksimal 2MB.'
        };
    }
    
    return { valid: true };
}

// ===========================================
// SEARCH & FILTER FUNCTIONS
// ===========================================

/**
 * Handle search
 */
function handleSearch() {
    const keyword = $(this).val().toLowerCase();
    const $table = $(this).closest('.card').find('table tbody');
    
    $table.find('tr').each(function() {
        const text = $(this).text().toLowerCase();
        $(this).toggle(text.indexOf(keyword) > -1);
    });
}

/**
 * Advanced search with multiple filters
 */
function advancedSearch(filters) {
    const $table = $('.data-table tbody');
    
    $table.find('tr').each(function() {
        let show = true;
        const $row = $(this);
        
        $.each(filters, function(key, value) {
            if (value && $row.find(`[data-${key}]`).text().toLowerCase().indexOf(value.toLowerCase()) === -1) {
                show = false;
                return false;
            }
        });
        
        $row.toggle(show);
    });
}

// ===========================================
// EXPORT FUNCTIONS
// ===========================================

/**
 * Export to Excel
 */
function exportToExcel() {
    const $table = $(this).closest('.card').find('table');
    const filename = 'Data_Pegawai_' + getTimestamp() + '.xlsx';
    
    showLoading('Generating Excel...');
    
    // Using TableExport library if available
    if (typeof TableExport !== 'undefined') {
        const table = new TableExport($table[0], {
            formats: ['xlsx'],
            filename: filename.replace('.xlsx', ''),
            bootstrap: true
        });
        
        const exportData = table.getExportData();
        const xlsxData = exportData[$table[0].id].xlsx;
        table.export2file(xlsxData.data, xlsxData.mimeType, xlsxData.filename, xlsxData.fileExtension);
        
        hideLoading();
        showAlert('success', 'Berhasil!', 'Data berhasil diexport ke Excel');
    } else {
        // Fallback to CSV
        exportToCSV.call(this);
    }
}

/**
 * Export to CSV
 */
function exportToCSV() {
    const $table = $(this).closest('.card').find('table');
    const filename = 'Data_Pegawai_' + getTimestamp() + '.csv';
    
    let csv = [];
    const rows = $table.find('tr');
    
    rows.each(function() {
        const row = [];
        $(this).find('td, th').each(function() {
            const text = $(this).text().replace(/"/g, '""');
            row.push('"' + text + '"');
        });
        csv.push(row.join(','));
    });
    
    downloadCSV(csv.join('\n'), filename);
    showAlert('success', 'Berhasil!', 'Data berhasil diexport ke CSV');
}

/**
 * Download CSV file
 */
function downloadCSV(csv, filename) {
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    
    if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// ===========================================
// PRINT FUNCTIONS
// ===========================================

/**
 * Setup print handlers
 */
function setupPrintHandlers() {
    // Print button
    $('.btn-print').on('click', function(e) {
        e.preventDefault();
        printPage();
    });
    
    // Print table
    $('.btn-print-table').on('click', function(e) {
        e.preventDefault();
        printTable($(this).closest('.card').find('table'));
    });
}

/**
 * Handle print
 */
function handlePrint(e) {
    e.preventDefault();
    window.print();
}

/**
 * Print specific table
 */
function printTable($table) {
    const printWindow = window.open('', '_blank');
    const tableHtml = $table[0].outerHTML;
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Print Laporan</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
            <style>
                body { padding: 20px; }
                table { width: 100%; margin-top: 20px; }
                @media print {
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <h2 class="text-center">LAPORAN DATA PEGAWAI</h2>
            <p class="text-center">Tanggal Cetak: ${getCurrentDateTime()}</p>
            ${tableHtml}
            <script>
                window.onload = function() {
                    window.print();
                    window.onafterprint = function() {
                        window.close();
                    };
                };
            </script>
        </body>
        </html>
    `);
    
    printWindow.document.close();
}

/**
 * Print page
 */
function printPage() {
    window.print();
}

// ===========================================
// UI UTILITY FUNCTIONS
// ===========================================

/**
 * Show loading overlay
 */
function showLoading(message = 'Loading...') {
    const $overlay = $('#loadingOverlay');
    $overlay.find('.loading-text').text(message);
    $overlay.fadeIn(200);
}

/**
 * Hide loading overlay
 */
function hideLoading() {
    $('#loadingOverlay').fadeOut(200);
}

/**
 * Create loading overlay
 */
function createLoadingOverlay() {
    if ($('#loadingOverlay').length === 0) {
        const overlay = `
            <div id="loadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center;">
                <div class="text-center text-white">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="loading-text mt-2">Loading...</p>
                </div>
            </div>
        `;
        $('body').append(overlay);
    }
}

/**
 * Toggle sidebar
 */
function toggleSidebar() {
    $('body').toggleClass('sidebar-collapse');
    
    // Save preference to localStorage
    const isCollapsed = $('body').hasClass('sidebar-collapse');
    localStorage.setItem('sidebarCollapsed', isCollapsed);
}

/**
 * Toggle password visibility
 */
function togglePasswordVisibility() {
    const $input = $(this).siblings('input');
    const type = $input.attr('type') === 'password' ? 'text' : 'password';
    $input.attr('type', type);
    
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
}

// ===========================================
// MODAL FUNCTIONS
// ===========================================

/**
 * On modal show
 */
function onModalShow(e) {
    const $modal = $(this);
    
    // Reset form if exists
    $modal.find('form').removeClass('was-validated');
    $modal.find('.form-control').removeClass('is-valid is-invalid');
    
    // Auto focus first input
    setTimeout(function() {
        $modal.find('input:not([type="hidden"]):first').focus();
    }, 500);
}

/**
 * On modal hide
 */
function onModalHide(e) {
    const $modal = $(this);
    
    // Reset form
    $modal.find('form')[0]?.reset();
}

// ===========================================
// CONFIRM DIALOG FUNCTIONS
// ===========================================

/**
 * Setup confirm dialogs
 */
function setupConfirmDialogs() {
    // Delete confirmation
    $(document).on('click', '.btn-delete, .delete-confirm', function(e) {
        e.preventDefault();
        const url = $(this).attr('href') || $(this).data('url');
        const message = $(this).data('message') || 'Apakah Anda yakin ingin menghapus data ini?';
        
        showConfirm('Konfirmasi Hapus', message, function() {
            window.location.href = url;
        });
    });
    
    // Logout confirmation
    $(document).on('click', '.logout-confirm', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        
        showConfirm('Konfirmasi Logout', 'Apakah Anda yakin ingin keluar?', function() {
            window.location.href = url;
        });
    });
}

// ===========================================
// AUTO LOGOUT FUNCTIONS
// ===========================================

/**
 * Setup auto logout
 */
function setupAutoLogout() {
    let idleTime = 0;
    const maxIdleTime = 30; // 30 minutes
    
    // Increment idle time
    const idleInterval = setInterval(function() {
        idleTime++;
        
        if (idleTime >= maxIdleTime) {
            showAlert('warning', 'Session Timeout', 'Anda akan logout otomatis karena tidak aktif!', 5000);
            
            setTimeout(function() {
                window.location.href = 'logout.php';
            }, 5000);
            
            clearInterval(idleInterval);
        }
        
        // Warning at 25 minutes
        if (idleTime === maxIdleTime - 5) {
            showToast('Anda akan logout dalam 5 menit jika tidak ada aktivitas', 'warning');
        }
    }, 60000); // Every minute
    
    // Reset idle time on activity
    $(document).on('mousemove keypress', function() {
        idleTime = 0;
    });
}

// ===========================================
// UTILITY FUNCTIONS
// ===========================================

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func.apply(this, args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Get current timestamp
 */
function getTimestamp() {
    const now = new Date();
    return now.getFullYear() + 
           ('0' + (now.getMonth() + 1)).slice(-2) + 
           ('0' + now.getDate()).slice(-2) + '_' +
           ('0' + now.getHours()).slice(-2) + 
           ('0' + now.getMinutes()).slice(-2) + 
           ('0' + now.getSeconds()).slice(-2);
}

/**
 * Get current date time formatted
 */
function getCurrentDateTime() {
    const now = new Date();
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return now.toLocaleDateString('id-ID', options);
}

/**
 * Format currency (IDR)
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

/**
 * Format date
 */
function formatDate(dateString, format = 'dd-mm-yyyy') {
    const date = new Date(dateString);
    const day = ('0' + date.getDate()).slice(-2);
    const month = ('0' + (date.getMonth() + 1)).slice(-2);
    const year = date.getFullYear();
    
    switch(format) {
        case 'dd-mm-yyyy':
            return `${day}-${month}-${year}`;
        case 'yyyy-mm-dd':
            return `${year}-${month}-${day}`;
        case 'dd/mm/yyyy':
            return `${day}/${month}/${year}`;
        default:
            return `${day}-${month}-${year}`;
    }
}

/**
 * Copy to clipboard
 */
function copyToClipboard(text) {
    const $temp = $('<input>');
    $('body').append($temp);
    $temp.val(text).select();
    document.execCommand('copy');
    $temp.remove();
    
    showToast('Berhasil disalin ke clipboard!', 'success');
}

/**
 * Scroll to top
 */
function scrollToTop() {
    $('html, body').animate({ scrollTop: 0 }, 'smooth');
}

/**
 * Get URL parameter
 */
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    const results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// ===========================================
// ANIMATION FUNCTIONS
// ===========================================

/**
 * Animate counter
 */
function animateCounter($element, target, duration = 1000) {
    const start = parseInt($element.text()) || 0;
    const increment = (target - start) / (duration / 16);
    let current = start;
    
    const timer = setInterval(function() {
        current += increment;
        if ((increment > 0 && current >= target) || (increment < 0 && current <= target)) {
            current = target;
            clearInterval(timer);
        }
        $element.text(Math.floor(current));
    }, 16);
}

/**
 * Animate progress bar
 */
function animateProgressBar($bar, target, duration = 1000) {
    $bar.css('width', '0%');
    setTimeout(function() {
        $bar.css({
            'width': target + '%',
            'transition': `width ${duration}ms ease`
        });
    }, 100);
}

// ===========================================
// CUSTOM FEATURES
// ===========================================

/**
 * Auto save form (draft)
 */
function setupAutoSave(formSelector, storageKey) {
    const $form = $(formSelector);
    
    // Load saved data
    const savedData = localStorage.getItem(storageKey);
    if (savedData) {
        const data = JSON.parse(savedData);
        $.each(data, function(name, value) {
            $form.find(`[name="${name}"]`).val(value);
        });
    }
    
    // Auto save on change
    $form.on('change input', debounce(function() {
        const formData = {};
        $form.serializeArray().forEach(function(item) {
            formData[item.name] = item.value;
        });
        localStorage.setItem(storageKey, JSON.stringify(formData));
    }, 1000));
    
    // Clear on submit
    $form.on('submit', function() {
        localStorage.removeItem(storageKey);
    });
}

/**
 * Back to top button
 */
$(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
        $('#backToTop').fadeIn();
    } else {
        $('#backToTop').fadeOut();
    }
});

$('#backToTop').on('click', function(e) {
    e.preventDefault();
    scrollToTop();
});

// ===========================================
// AJAX HELPER FUNCTIONS
// ===========================================

/**
 * AJAX request wrapper
 */
function ajaxRequest(url, method, data, successCallback, errorCallback) {
    showLoading('Processing...');
    
    $.ajax({
        url: url,
        method: method,
        data: data,
        dataType: 'json',
        success: function(response) {
            hideLoading();
            if (successCallback) successCallback(response);
        },
        error: function(xhr, status, error) {
            hideLoading();
            showAlert('error', 'Error!', 'Terjadi kesalahan: ' + error);
            if (errorCallback) errorCallback(xhr, status, error);
        }
    });
}

/**
 * Load content via AJAX
 */
function loadContent(url, targetSelector, callback) {
    showLoading('Loading content...');
    
    $(targetSelector).load(url, function(response, status, xhr) {
        hideLoading();
        
        if (status === 'error') {
            showAlert('error', 'Error!', 'Gagal memuat konten');
        } else {
            if (callback) callback();
        }
    });
}

// ===========================================
// EXPORT PUBLIC API
// ===========================================

window.AppUtils = {
    showAlert: showAlert,
    showConfirm: showConfirm,
    showToast: showToast,
    showLoading: showLoading,
    hideLoading: hideLoading,
    validateField: validateField,
    formatCurrency: formatCurrency,
    formatDate: formatDate,
    copyToClipboard: copyToClipboard,
    exportToExcel: exportToExcel,
    exportToCSV: exportToCSV,
    printTable: printTable,
    animateCounter: animateCounter,
    ajaxRequest: ajaxRequest,
    loadContent: loadContent
};

console.log('✓ AppUtils API available globally');