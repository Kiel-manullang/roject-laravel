// ==========================================
// MAKAN YUK - RESTORAN HORAS
// Main JavaScript - FINAL VERSION
// ==========================================

document.addEventListener('DOMContentLoaded', function() {

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => navMenu.classList.toggle('active'));
        document.addEventListener('click', e => {
            if (!e.target.closest('.navbar')) navMenu.classList.remove('active');
        });
    }

    // Auto hide flash messages
    setTimeout(() => {
        document.querySelectorAll('.flash-message').forEach(el => {
            el.style.animation = 'slideOutRight 0.3s ease forwards';
            setTimeout(() => el.remove(), 300);
        });
    }, 4000);

});

// Global Toast
function showToast(message, type = 'success', duration = 4000) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = {
        success: 'fa-circle-check',
        error: 'fa-circle-xmark',
        warning: 'fa-triangle-exclamation',
        info: 'fa-circle-info'
    };

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.info}"></i>
        <span style="flex:1">${message}</span>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;opacity:0.7;margin-left:8px;">
            <i class="fas fa-xmark"></i>
        </button>`;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// Format Rupiah
function formatRupiah(amount) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
}