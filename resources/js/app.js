import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// ===== DARK MODE TOGGLE =====
document.addEventListener('DOMContentLoaded', function () {
    const htmlRoot      = document.getElementById('htmlRoot');
    const toggleBtn     = document.getElementById('darkModeToggle');
    const savedTheme    = localStorage.getItem('theme') || 'light';

    // Terapkan tema tersimpan saat halaman dibuka
    htmlRoot.setAttribute('data-bs-theme', savedTheme);
    toggleBtn.textContent = savedTheme === 'dark' ? '☀️' : '🌙';

    // Saat tombol diklik
    toggleBtn.addEventListener('click', function () {
        const current   = htmlRoot.getAttribute('data-bs-theme');
        const newTheme  = current === 'dark' ? 'light' : 'dark';

        htmlRoot.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    });
});
