import './bootstrap';

// Theme Persistence (Light Bento default per Section 1 EduWay, toggleable to Dark Charcoal)
function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('simbira_bento_theme', theme);

    document.querySelectorAll('[data-theme-label]').forEach((el) => {
        el.textContent = theme === 'light' ? '☀ Light Bento' : '☾ Dark Charcoal';
    });

    document.querySelectorAll('[data-theme-pill]').forEach((btn) => {
        const target = btn.getAttribute('data-theme-pill');
        btn.classList.toggle('active', target === theme);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('simbira_bento_theme') || 'light';
    applyTheme(savedTheme);

    document.querySelectorAll('[data-toggle-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            applyTheme(current === 'light' ? 'dark' : 'light');
        });
    });

    document.querySelectorAll('[data-set-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyTheme(btn.getAttribute('data-set-theme'));
        });
    });

    // Mobile & Tablet Drawer Sidebar
    const sidebar = document.getElementById('bentoSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openMenuBtn = document.getElementById('mobileMenuBtn');
    const closeMenuBtn = document.getElementById('mobileCloseBtn');

    function setSidebarOpen(isOpen) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('open', isOpen);
        backdrop.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    if (openMenuBtn) {
        openMenuBtn.addEventListener('click', () => setSidebarOpen(true));
    }
    if (closeMenuBtn) {
        closeMenuBtn.addEventListener('click', () => setSidebarOpen(false));
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => setSidebarOpen(false));
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setSidebarOpen(false);
    });

    // Notification Dropdown
    const bellBtn = document.getElementById('notifBellBtn');
    const bellMenu = document.getElementById('notifDropdown');
    if (bellBtn && bellMenu) {
        bellBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            bellMenu.classList.toggle('open');
        });
        document.addEventListener('click', () => bellMenu.classList.remove('open'));
    }

    // Password Toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!target) return;
            const isHidden = target.type === 'password';
            target.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    // Multi-Select Expertise Pills
    document.querySelectorAll('[data-chip-toggle]').forEach((chip) => {
        chip.addEventListener('click', () => {
            chip.classList.toggle('active');
            const name = chip.getAttribute('data-chip-name');
            const isActive = chip.classList.contains('active');
            chip.textContent = isActive ? `✓  ${name}` : `+  ${name}`;
        });
    });

    // Day Chips Toggle
    document.querySelectorAll('[data-day-chip]').forEach((chip) => {
        chip.addEventListener('click', () => {
            chip.classList.toggle('active');
        });
    });

    // Session Pills Toggle (Booking Modal)
    document.querySelectorAll('[data-session-pill]').forEach((pill) => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('[data-session-pill]').forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
        });
    });

    // Toast Helper
    window.showSimbiraToast = (message) => {
        const toast = document.getElementById('simbiraToast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(window.__simbiraToastTimer);
        window.__simbiraToastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    };

    document.querySelectorAll('[data-demo-toast]').forEach((el) => {
        el.addEventListener('click', (e) => {
            if (el.tagName === 'BUTTON' && el.type === 'submit') {
                e.preventDefault();
            }
            window.showSimbiraToast(el.getAttribute('data-demo-toast'));
        });
    });

    // Dosen Filter Pills
    document.querySelectorAll('[data-status-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-status-filter]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const val = btn.getAttribute('data-status-filter');
            document.querySelectorAll('[data-student-row]').forEach((row) => {
                const status = row.getAttribute('data-student-status');
                row.style.display = (val === 'all' || status === val) ? '' : 'none';
            });
        });
    });

    // Kaprodi Angkatan Filter
    document.querySelectorAll('[data-filter-angkatan]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-angkatan]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const val = btn.getAttribute('data-filter-angkatan');
            document.querySelectorAll('[data-angkatan-row]').forEach((row) => {
                const rowAngk = row.getAttribute('data-angkatan-row');
                row.style.display = (val === 'all' || rowAngk === val) ? '' : 'none';
            });
        });
    });
});
