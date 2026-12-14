import './bootstrap';

// Theme Persistence (Light Verdana default, toggleable to Dark Navy)
function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('mokrib_verdana_theme', theme);

    document.querySelectorAll('[data-theme-label]').forEach((el) => {
        el.textContent = theme === 'light' ? '☀' : '☾';
        el.setAttribute('aria-label', theme === 'light' ? 'Tema terang' : 'Tema gelap');
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('mokrib_verdana_theme') || 'light';
    applyTheme(savedTheme);

    document.querySelectorAll('[data-toggle-theme]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            applyTheme(current === 'light' ? 'dark' : 'light');
        });
    });

    document.querySelectorAll('[data-student-menu-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const menu = btn.parentElement.querySelector('[data-student-menu]');
            const arrow = btn.querySelector('[data-student-menu-arrow]');
            const isOpen = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            if (menu) menu.style.display = isOpen ? 'none' : 'block';
            if (arrow) arrow.textContent = isOpen ? '▼' : '▲';
        });
    });

    // Mobile & Tablet Drawer Sidebar
    const sidebar = document.getElementById('verdanaSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const openMenuBtn = document.getElementById('mobileMenuBtn');
    const closeMenuBtn = document.getElementById('mobileCloseBtn');

    function setSidebarOpen(isOpen) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('open', isOpen);
        backdrop.classList.toggle('open', isOpen);
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }

    if (openMenuBtn) openMenuBtn.addEventListener('click', () => setSidebarOpen(true));
    if (closeMenuBtn) closeMenuBtn.addEventListener('click', () => setSidebarOpen(false));
    if (backdrop) backdrop.addEventListener('click', () => setSidebarOpen(false));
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

    // Chat: scroll ke pesan terakhir saat halaman dibuka
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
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

    // Verdana 18x18 Checkboxes
    document.querySelectorAll('[data-checkbox-toggle]').forEach((chip) => {
        chip.addEventListener('click', () => {
            chip.classList.toggle('active');
            const box = chip.querySelector('.v-checkbox-box');
            if (box) {
                box.classList.toggle('checked', chip.classList.contains('active'));
                box.textContent = chip.classList.contains('active') ? '✓' : '';
            }
            if (chip.id === 'modePertemuanToggle') {
                const modeInput = document.getElementById('bookingModeInput');
                if (modeInput) {
                    modeInput.value = chip.classList.contains('active') ? 'tatap_muka' : 'online';
                }
            }
        });
    });

    // Booking: Select Dosen & Session Time
    document.querySelectorAll('[data-select-booking-dosen]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dosenIdInput = document.getElementById('bookingDosenId');
            const jadwalIdInput = document.getElementById('bookingJadwalId');
            const modalDosenSub = document.getElementById('modalDosenSub');
            if (dosenIdInput) dosenIdInput.value = btn.getAttribute('data-dosen-id') || '';
            if (jadwalIdInput) jadwalIdInput.value = btn.getAttribute('data-jadwal-id') || '';
            if (modalDosenSub) modalDosenSub.textContent = btn.getAttribute('data-dosen-label') || '';
            window.showSimbiraToast('Dosen tujuan booking diperbarui.');
        });
    });

    document.querySelectorAll('[data-session-pill]').forEach((pill) => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('[data-session-pill]').forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            const jamInput = document.getElementById('bookingJamInput');
            if (jamInput) jamInput.value = pill.getAttribute('data-jam') || '09:30';
        });
    });

    // Free-form Editable Bidang Keahlian (Edit Profil Dosen)
    const expInput = document.getElementById('expertiseInput');
    const expAddBtn = document.getElementById('addExpertiseBtn');
    const expList = document.getElementById('expertiseTagList');
    const expHidden = document.getElementById('expertiseHiddenInput');

    function syncExpertiseHidden() {
        if (!expList || !expHidden) return;
        const vals = Array.from(expList.querySelectorAll('[data-expertise-tag]'))
            .map((el) => el.getAttribute('data-expertise-tag'));
        expHidden.value = vals.join(', ');
    }

    function createExpertiseTag(label) {
        const tag = document.createElement('span');
        tag.className = 'v-custom-tag';
        tag.setAttribute('data-expertise-tag', label);

        const textSpan = document.createElement('span');
        textSpan.className = 'v-custom-tag-text';
        textSpan.title = 'Klik untuk ubah';
        textSpan.textContent = label;

        const rmBtn = document.createElement('button');
        rmBtn.type = 'button';
        rmBtn.className = 'v-custom-tag-remove';
        rmBtn.setAttribute('aria-label', `Hapus ${label}`);
        rmBtn.textContent = '×';

        tag.appendChild(textSpan);
        tag.appendChild(rmBtn);
        return tag;
    }

    function addExpertiseFromInput() {
        if (!expInput || !expList) return;
        const raw = expInput.value.trim();
        if (!raw) {
            window.showSimbiraToast('Ketik nama bidang keahlian terlebih dahulu.');
            return;
        }
        const exists = Array.from(expList.querySelectorAll('[data-expertise-tag]'))
            .some((el) => el.getAttribute('data-expertise-tag').toLowerCase() === raw.toLowerCase());
        if (exists) {
            window.showSimbiraToast(`Bidang "${raw}" sudah ada dalam daftar.`);
            expInput.value = '';
            return;
        }
        expList.appendChild(createExpertiseTag(raw));
        expInput.value = '';
        syncExpertiseHidden();
    }

    if (expAddBtn && expInput && expList) {
        expAddBtn.addEventListener('click', addExpertiseFromInput);
        expInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                addExpertiseFromInput();
            }
        });
        expList.addEventListener('click', (e) => {
            const rm = e.target.closest('.v-custom-tag-remove');
            if (rm) {
                rm.closest('[data-expertise-tag]')?.remove();
                syncExpertiseHidden();
                return;
            }
            const txt = e.target.closest('.v-custom-tag-text');
            if (txt) {
                const tag = txt.closest('[data-expertise-tag]');
                if (tag) {
                    expInput.value = tag.getAttribute('data-expertise-tag');
                    expInput.focus();
                    tag.remove();
                    syncExpertiseHidden();
                }
            }
        });
    }

    // Toast Helper
    window.showSimbiraToast = (message) => {
        const toast = document.getElementById('mokribToast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(window.__mokribToastTimer);
        window.__mokribToastTimer = setTimeout(() => {
            toast.classList.remove('show');
        }, 3200);
    };

    // Mahasiswa Stage Filter Chips
    document.querySelectorAll('[data-stage-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-stage-filter]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const val = btn.getAttribute('data-stage-filter');
            document.querySelectorAll('[data-stage-row]').forEach((row) => {
                const st = row.getAttribute('data-stage-row');
                row.style.display = (val === 'all' || st === val) ? '' : 'none';
            });
        });
    });

    // Dosen Status Filter Chips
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
    let activeAngkatan = 'all';

    function applyKaprodiFilters() {
        document.querySelectorAll('[data-angkatan-row]').forEach((row) => {
            const rowAngk = row.getAttribute('data-angkatan-row');
            const matchAngk = activeAngkatan === 'all' || rowAngk === activeAngkatan;
            row.style.display = matchAngk ? '' : 'none';
        });
    }

    document.querySelectorAll('[data-filter-angkatan]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-filter-angkatan]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            activeAngkatan = btn.getAttribute('data-filter-angkatan');
            applyKaprodiFilters();
        });
    });


    // Admin DB Form Mode Switcher + Edit / Delete Wiring
    const adminForm = document.getElementById('adminDbUserForm');
    const adminMethod = document.getElementById('adminFormMethod');
    const adminCancelBtn = document.getElementById('adminCancelEditBtn');
    const adminSubmitBtn = document.getElementById('adminSubmitUserBtn');
    const adminBannerTitle = document.getElementById('adminFormBannerTitle');
    const adminDosenFields = document.getElementById('adminDosenFields');
    const adminMhsFields = document.getElementById('adminMhsFields');
    const lblNewCode = document.getElementById('lblNewCode');
    const lblNewName = document.getElementById('lblNewName');
    const newRoleInput = document.getElementById('newRole');
    const adminRoleField = document.getElementById('adminRoleField');
    const dosenRole1Input = document.getElementById('newDosenRole1');
    const dosenRole2Input = document.getElementById('newDosenRole2');
    const newNipInput = document.getElementById('newNip');
    const newNameInput = document.getElementById('newName');
    const newEmailInput = document.getElementById('newEmail');
    const newWaInput = document.getElementById('newWa');
    const newPasswordInput = document.getElementById('newPassword');
    const newExpInput = document.getElementById('newExpertise');
    const newQuotaInput = document.getElementById('newQuota');
    const newAngkatanInput = document.getElementById('newAngkatan');
    const newProdiInput = document.getElementById('newProdi');
    const newWaliInput = document.getElementById('newWali');

    let isEditMode = false;

    function setAdminFormType(type) {
        if (!newRoleInput) return;
        newRoleInput.value = type;
        document.querySelectorAll('[data-admin-type]').forEach((b) => {
            b.classList.toggle('active', b.getAttribute('data-admin-type') === type);
        });

        const isMhs = type === 'mahasiswa';
        const isDosenOrKaprodi = type === 'dosen' || type === 'kaprodi';

        if (adminRoleField) adminRoleField.style.display = type === 'dosen' ? '' : 'none';
        if (adminDosenFields) adminDosenFields.style.display = isDosenOrKaprodi ? 'grid' : 'none';
        if (adminMhsFields) adminMhsFields.style.display = isMhs ? 'grid' : 'none';
        if (lblNewCode) lblNewCode.textContent = isMhs ? 'NIM Mahasiswa (Akun SSO UPI)' : 'NIP Pegawai (Akun SSO UPI)';
        if (lblNewName) lblNewName.textContent = isMhs ? 'Nama Lengkap Mahasiswa' : 'Nama Lengkap & Gelar';

        if (!isEditMode && adminSubmitBtn) {
            adminSubmitBtn.textContent = isMhs
                ? 'Simpan Data Mahasiswa'
                : type === 'dosen'
                    ? 'Simpan Data Dosen'
                    : 'Simpan Akun';
        }
    }

    function resetAdminForm() {
        if (!adminForm) return;
        isEditMode = false;
        adminForm.action = adminForm.getAttribute('data-store-url');
        if (adminMethod) adminMethod.value = 'POST';
        if (adminCancelBtn) adminCancelBtn.style.display = 'none';
        if (adminBannerTitle) adminBannerTitle.textContent = 'INPUT DATA DOSEN / MAHASISWA BARU';
        adminForm.reset();
        if (newPasswordInput) {
            newPasswordInput.value = '';
            newPasswordInput.placeholder = 'Kosongkan jika menggunakan NIM/NIP';
        }
        setAdminFormType('dosen');
        if (newRoleInput) newRoleInput.value = '';
        if (dosenRole1Input) dosenRole1Input.value = '';
        if (dosenRole2Input) dosenRole2Input.value = '';
    }

    document.querySelectorAll('[data-admin-type]').forEach((btn) => {
        btn.addEventListener('click', () => setAdminFormType(btn.getAttribute('data-admin-type')));
    });

    if (adminForm) {
        const activeMasterView = adminForm.getAttribute('data-active-master-view');
        const initialRole = newRoleInput ? newRoleInput.value : '';
        if (activeMasterView === 'mahasiswa') {
            setAdminFormType('mahasiswa');
        } else if (activeMasterView === 'koordinator') {
            setAdminFormType('koordinator');
        } else if (activeMasterView === 'dosen') {
            setAdminFormType('dosen');
        }
        if (newRoleInput) newRoleInput.value = initialRole;
    }

    if (adminCancelBtn) {
        adminCancelBtn.addEventListener('click', resetAdminForm);
    }

    document.querySelectorAll('[data-admin-edit-db]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!adminForm) return;
            isEditMode = true;
            const id = btn.getAttribute('data-id');
            const role = btn.getAttribute('data-role') || 'dosen';

            adminForm.action = adminForm.getAttribute('data-update-template').replace('__ID__', id);
            if (adminMethod) adminMethod.value = 'PUT';
            setAdminFormType(role);

            const savedRoles = (btn.getAttribute('data-dosen-roles') || '').split(',').filter(Boolean);
            if (dosenRole1Input) dosenRole1Input.value = savedRoles[0] || '';
            if (dosenRole2Input) dosenRole2Input.value = savedRoles[1] || '';

            if (newNipInput) newNipInput.value = btn.getAttribute('data-code') || '';
            if (newNameInput) newNameInput.value = btn.getAttribute('data-name') || '';
            if (newEmailInput) newEmailInput.value = btn.getAttribute('data-email') || '';
            if (newWaInput) newWaInput.value = btn.getAttribute('data-wa') || '';
            if (newPasswordInput) {
                newPasswordInput.value = '';
                newPasswordInput.placeholder = 'Kosongkan jika tidak ingin mengubah password';
            }
            if (newExpInput) newExpInput.value = btn.getAttribute('data-expertise') || '';
            if (newQuotaInput) newQuotaInput.value = btn.getAttribute('data-quota') || '14';
            if (newAngkatanInput) newAngkatanInput.value = btn.getAttribute('data-angkatan') || '2023';
            if (newProdiInput) newProdiInput.value = btn.getAttribute('data-prodi') || 'Pendidikan Ilmu Komputer';
            if (newWaliInput) newWaliInput.value = btn.getAttribute('data-wali') || '';

            if (adminCancelBtn) adminCancelBtn.style.display = 'inline-flex';
            if (adminBannerTitle) adminBannerTitle.textContent = `EDIT DATA: ${newNameInput?.value || ''}`;
            if (adminSubmitBtn) adminSubmitBtn.textContent = 'Simpan Perubahan Data';

            adminForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    document.querySelectorAll('[data-admin-delete-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const form = btn.closest('form');
            if (!form) return;

            if (btn.getAttribute('data-confirm') !== '1') {
                btn.setAttribute('data-confirm', '1');
                btn.textContent = 'Yakin Hapus?';
                btn.classList.remove('v-btn-err-outline');
                btn.classList.add('v-btn-danger');
                setTimeout(() => {
                    if (btn.isConnected && btn.getAttribute('data-confirm') === '1') {
                        btn.removeAttribute('data-confirm');
                        btn.textContent = 'Hapus';
                        btn.classList.add('v-btn-err-outline');
                        btn.classList.remove('v-btn-danger');
                    }
                }, 3000);
                return;
            }

            form.submit();
        });
    });

    document.querySelectorAll('[data-master-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-master-filter]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const val = btn.getAttribute('data-master-filter');
            document.querySelectorAll('[data-master-row]').forEach((row) => {
                const r = row.getAttribute('data-master-row');
                row.style.display = (val === 'all' || r === val) ? '' : 'none';
            });
        });
        const activeAdminMasterView = document.querySelector('[data-admin-master-view]');
        if (activeAdminMasterView) {
            const initialView = activeAdminMasterView.getAttribute('data-admin-master-view');
            if (initialView) {
                const initialFilter = document.querySelector(`[data-master-filter="${initialView}"]`);
                if (initialFilter) initialFilter.click();
            }
        }
    });
});
