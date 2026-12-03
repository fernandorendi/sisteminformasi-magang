// Placeholder JavaScript — logika interaktif ditambahkan setelah backend selesai
console.log('SIMM script.js loaded');

document.addEventListener('DOMContentLoaded', function () {

    // ==========================================================
    // Toggle panel filter (semua halaman yang memakai kotak pencarian + filter)
    // ==========================================================
    const toggleBtn = document.getElementById('filterToggleBtn');
    const panel = document.getElementById('filterPanel');

    if (toggleBtn && panel) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            panel.classList.toggle('is-open');
            toggleBtn.classList.toggle('is-active');
        });

        document.addEventListener('click', function (e) {
            if (!panel.contains(e.target) && !toggleBtn.contains(e.target)) {
                panel.classList.remove('is-open');
                toggleBtn.classList.remove('is-active');
            }
        });

        // Buka otomatis jika ada filter yang sedang aktif (select terisi / checkbox tercentang)
        const adaFilterAktif = Array.from(panel.querySelectorAll('select, input[type="checkbox"]'))
            .some(function (el) {
                return el.type === 'checkbox' ? el.checked : el.value !== '';
            });

        if (adaFilterAktif) {
            panel.classList.add('is-open');
            toggleBtn.classList.add('is-active');
        }
    }

    // ==========================================================
    // Modal Konfirmasi Hapus
    // ==========================================================
    const overlay = document.getElementById('confirmModalOverlay');
    const modalTitle = document.getElementById('confirmModalTitle');
    const modalMessage = document.getElementById('confirmModalMessage');
    const btnCancel = document.getElementById('confirmModalCancel');
    const btnConfirm = document.getElementById('confirmModalConfirm');

    let formToSubmit = null;

    document.querySelectorAll('form.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            formToSubmit = form;

            const itemName = form.getAttribute('data-item') || 'data ini';
            modalTitle.textContent = 'Hapus Data?';
            modalMessage.textContent = 'Anda yakin ingin menghapus ' + itemName ;

            if (overlay) overlay.classList.add('is-open');
        });
    });

    if (btnCancel) {
        btnCancel.addEventListener('click', function () {
            overlay.classList.remove('is-open');
            formToSubmit = null;
        });
    }

    if (btnConfirm) {
        btnConfirm.addEventListener('click', function () {
            if (formToSubmit) {
                formToSubmit.submit();
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('is-open');
                formToSubmit = null;
            }
        });
    }

    // ==========================================================
    // Toast Notification
    // ==========================================================
    const toastContainer = document.getElementById('toastContainer');

    function showToast(type, message) {
        if (!toastContainer) return;

        const toast = document.createElement('div');
        toast.className = 'toast toast-' + type;

        const iconChar = type === 'success' ? '✓' : (type === 'danger' ? '✕' : 'i');

        toast.innerHTML =
            '<span class="toast-icon">' + iconChar + '</span>' +
            '<span>' + message + '</span>' +
            '<button type="button" class="toast-close" aria-label="Tutup">✕</button>';

        toastContainer.appendChild(toast);

        toast.querySelector('.toast-close').addEventListener('click', function () {
            removeToast(toast);
        });

        setTimeout(function () {
            removeToast(toast);
        }, 4000);
    }

    function removeToast(toast) {
        toast.classList.add('toast-hide');
        setTimeout(function () {
            toast.remove();
        }, 250);
    }

    document.querySelectorAll('.alert-flash').forEach(function (el) {
        const type = el.getAttribute('data-type');
        const message = el.getAttribute('data-message');
        if (message) {
            showToast(type, message);
        }
    });
});