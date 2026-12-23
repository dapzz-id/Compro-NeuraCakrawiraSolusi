import './bootstrap';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
window.Swal = Swal;

const isDarkMode = () => document.documentElement.classList.contains('dark') || localStorage.getItem('color-theme') === 'dark';

// Localized string resolver supporting server-side translations and built-in fallbacks (id, en, ja, zh_CN)
const getI18n = (category, field, fallback = '') => {
    if (window.__swalI18n && window.__swalI18n[category] && window.__swalI18n[category][field]) {
        return window.__swalI18n[category][field];
    }

    const htmlLang = (document.documentElement.lang || 'id').toLowerCase();
    const lang = htmlLang.startsWith('zh') ? 'zh_CN' : htmlLang.substring(0, 2);

    const dictionary = {
        logout: {
            title: { id: 'Konfirmasi Keluar', en: 'Confirm Logout', ja: 'ログアウトの確認', zh_CN: '确认退出' },
            text: { id: 'Apakah Anda yakin ingin keluar dari akun Anda?', en: 'Are you sure you want to log out of your account?', ja: 'アカウントからログアウトしてもよろしいですか？', zh_CN: '您确定要退出登录吗？' },
            confirmBtn: { id: 'Ya, Keluar', en: 'Yes, Log Out', ja: 'はい、ログアウト', zh_CN: '是，退出' },
            cancelBtn: { id: 'Batal', en: 'Cancel', ja: 'キャンセル', zh_CN: '取消' }
        },
        delete: {
            title: { id: 'Konfirmasi Penghapusan', en: 'Confirm Deletion', ja: '削除の確認', zh_CN: '确认删除' },
            text: { id: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.', en: 'Are you sure you want to delete this data? This action cannot be undone.', ja: 'このデータを削除してもよろしいですか？この操作は元に戻せません。', zh_CN: '您确定要删除此数据吗？此操作无法撤消。' },
            confirmBtn: { id: 'Ya, Hapus', en: 'Yes, Delete', ja: 'はい、削除します', zh_CN: '是，删除' },
            cancelBtn: { id: 'Batal', en: 'Cancel', ja: 'キャンセル', zh_CN: '取消' }
        },
        edit: {
            title: { id: 'Konfirmasi Perubahan Data', en: 'Confirm Changes', ja: '変更の確認', zh_CN: '确认更改' },
            text: { id: 'Apakah Anda yakin ingin menyimpan perubahan pada data ini?', en: 'Are you sure you want to save changes to this data?', ja: 'このデータの変更を保存してもよろしいですか？', zh_CN: '您确定要保存对此数据的更改吗？' },
            confirmBtn: { id: 'Ya, Simpan Perubahan', en: 'Yes, Save Changes', ja: 'はい、変更を保存', zh_CN: '是，保存更改' },
            cancelBtn: { id: 'Batal', en: 'Cancel', ja: 'キャンセル', zh_CN: '取消' }
        },
        generic: {
            title: { id: 'Konfirmasi Tindakan', en: 'Confirm Action', ja: '操作の確認', zh_CN: '确认操作' },
            text: { id: 'Apakah Anda yakin ingin melanjutkan tindakan ini?', en: 'Are you sure you want to proceed with this action?', ja: 'この操作を続行してもよろしいですか？', zh_CN: '您确定要继续此操作吗？' },
            confirmBtn: { id: 'Ya, Lanjutkan', en: 'Yes, Proceed', ja: 'はい、続行します', zh_CN: '是，继续' },
            cancelBtn: { id: 'Batal', en: 'Cancel', ja: 'キャンセル', zh_CN: '取消' },
            notice: { id: 'Pemberitahuan', en: 'Notification', ja: '通知', zh_CN: '通知' },
            ok: { id: 'OK', en: 'OK', ja: 'OK', zh_CN: '确定' }
        }
    };

    if (dictionary[category] && dictionary[category][field]) {
        return dictionary[category][field][lang] || dictionary[category][field]['id'] || fallback;
    }
    return fallback;
};

// Custom SweetAlert2 Mixin matching Neura styling
const getNeuraSwal = () => {
    const dark = isDarkMode();
    return Swal.mixin({
        customClass: {
            popup: 'swal-neura-popup',
            title: 'swal-neura-title',
            htmlContainer: 'swal-neura-content',
            confirmButton: 'swal-neura-confirm-btn',
            cancelButton: 'swal-neura-cancel-btn',
            actions: 'swal-neura-actions'
        },
        buttonsStyling: false,
        background: dark ? '#0f172a' : '#ffffff',
        color: dark ? '#f8fafc' : '#0f172a',
    });
};

window.getNeuraSwal = getNeuraSwal;

// Override native window.alert completely with active multilingual support
window.alert = function(message) {
    return getNeuraSwal().fire({
        title: getI18n('generic', 'notice', 'Pemberitahuan'),
        text: typeof message === 'object' ? JSON.stringify(message) : String(message),
        icon: 'info',
        confirmButtonText: getI18n('generic', 'ok', 'OK'),
    });
};

// Global confirm helper with active multilingual support
window.showConfirm = function(options = {}) {
    const isDanger = options.isDanger ?? false;

    const defaultTitle = isDanger
        ? getI18n('delete', 'title', 'Konfirmasi Tindakan')
        : getI18n('generic', 'title', 'Konfirmasi');

    const defaultConfirmBtn = isDanger
        ? getI18n('delete', 'confirmBtn', 'Ya, Lanjutkan')
        : getI18n('generic', 'confirmBtn', 'Ya, Lanjutkan');

    return getNeuraSwal().fire({
        title: options.title || defaultTitle,
        text: options.text || getI18n('generic', 'text', 'Apakah Anda yakin ingin melanjutkan tindakan ini?'),
        icon: options.icon || (isDanger ? 'warning' : 'question'),
        showCancelButton: true,
        confirmButtonText: options.confirmButtonText || defaultConfirmBtn,
        cancelButtonText: options.cancelButtonText || getI18n('generic', 'cancelBtn', 'Batal'),
        reverseButtons: true,
        customClass: {
            popup: 'swal-neura-popup',
            title: 'swal-neura-title',
            htmlContainer: 'swal-neura-content',
            confirmButton: isDanger ? 'swal-neura-confirm-btn swal-neura-danger-btn' : 'swal-neura-confirm-btn',
            cancelButton: 'swal-neura-cancel-btn',
            actions: 'swal-neura-actions'
        }
    });
};

// Global toast notification helper
window.showToast = function(message, icon = 'success') {
    const dark = isDarkMode();
    return Swal.fire({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        icon: icon,
        title: message,
        background: dark ? '#1e293b' : '#ffffff',
        color: dark ? '#f8fafc' : '#0f172a',
        customClass: {
            popup: 'swal-neura-toast'
        }
    });
};

// Listen to direct click on logout buttons/links to prevent unconfirmed submissions
document.addEventListener('click', function(e) {
    const logoutTarget = e.target.closest('a[href*="logout"], button[form*="logout"], form[action*="logout"] button, form[action*="logout"] a');
    if (logoutTarget) {
        const form = logoutTarget.closest('form') || document.querySelector('form[action*="logout"]');
        if (form && form.dataset.confirmed !== 'true') {
            e.preventDefault();
            e.stopImmediatePropagation();

            window.showConfirm({
                title: getI18n('logout', 'title', 'Konfirmasi Keluar'),
                text: getI18n('logout', 'text', 'Apakah Anda yakin ingin keluar dari akun Anda?'),
                icon: 'question',
                confirmButtonText: getI18n('logout', 'confirmBtn', 'Ya, Keluar'),
                cancelButtonText: getI18n('logout', 'cancelBtn', 'Batal'),
                isDanger: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        }
    }
}, true);

// Intelligent submit event interceptor for all sensitive operations (Logout, Delete, Edit/Update)
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (!form || form.tagName !== 'FORM') return;

    if (form.dataset.confirmed === 'true' || form.dataset.noConfirm === 'true' || form.classList.contains('no-confirm')) {
        return; // already confirmed or explicitly opted out
    }

    const action = (form.getAttribute('action') || '').toLowerCase();
    const methodInput = form.querySelector('input[name="_method"]');
    const methodValue = methodInput ? methodInput.value.toUpperCase() : form.method.toUpperCase();

    // 1. SENSITIVE: Logout Form
    if (action.includes('/logout') || action.endsWith('logout')) {
        e.preventDefault();
        e.stopImmediatePropagation();

        window.showConfirm({
            title: getI18n('logout', 'title', 'Konfirmasi Keluar'),
            text: getI18n('logout', 'text', 'Apakah Anda yakin ingin keluar dari akun Anda?'),
            icon: 'question',
            confirmButtonText: getI18n('logout', 'confirmBtn', 'Ya, Keluar'),
            cancelButtonText: getI18n('logout', 'cancelBtn', 'Batal'),
            isDanger: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
        return;
    }

    // 2. SENSITIVE: Delete Data (DELETE method, /destroy, /delete, or marked danger)
    const isDelete = methodValue === 'DELETE' || action.includes('/destroy') || action.includes('/delete') || form.dataset.confirmDanger === 'true';
    if (isDelete) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const title = form.dataset.confirmTitle || getI18n('delete', 'title', 'Konfirmasi Penghapusan');
        const text = form.dataset.confirm || getI18n('delete', 'text', 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.');
        const btnText = form.dataset.confirmBtn || getI18n('delete', 'confirmBtn', 'Ya, Hapus');

        window.showConfirm({
            title: title,
            text: text,
            icon: 'warning',
            confirmButtonText: btnText,
            cancelButtonText: getI18n('delete', 'cancelBtn', 'Batal'),
            isDanger: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
        return;
    }

    // 3. SENSITIVE: Explicit data-confirm attribute on form
    if (form.dataset.confirm) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const title = form.dataset.confirmTitle || getI18n('generic', 'title', 'Konfirmasi Tindakan');
        const text = form.dataset.confirm;
        const btnText = form.dataset.confirmBtn || getI18n('generic', 'confirmBtn', 'Ya, Lanjutkan');

        window.showConfirm({
            title: title,
            text: text,
            icon: 'question',
            confirmButtonText: btnText,
            cancelButtonText: getI18n('generic', 'cancelBtn', 'Batal'),
            isDanger: false
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
        return;
    }

    // 4. SENSITIVE: Edit/Update Data (PUT or PATCH method, /update, /edit)
    const isUpdate = (methodValue === 'PUT' || methodValue === 'PATCH' || action.includes('/update') || form.dataset.confirmEdit === 'true');
    // Exclude non-sensitive forms (e.g. search, filters, auth, or explicit no-confirm)
    const isExcluded = form.closest('[data-no-confirm]') || form.classList.contains('no-confirm') || action.includes('/login') || action.includes('/password');

    if (isUpdate && !isExcluded) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const title = form.dataset.confirmTitle || getI18n('edit', 'title', 'Konfirmasi Perubahan Data');
        const text = form.dataset.confirm || getI18n('edit', 'text', 'Apakah Anda yakin ingin menyimpan perubahan pada data ini?');
        const btnText = form.dataset.confirmBtn || getI18n('edit', 'confirmBtn', 'Ya, Simpan Perubahan');

        window.showConfirm({
            title: title,
            text: text,
            icon: 'question',
            confirmButtonText: btnText,
            cancelButtonText: getI18n('edit', 'cancelBtn', 'Batal'),
            isDanger: false
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
        return;
    }
}, true);

// Listen to buttons with data-confirm inside forms
document.addEventListener('click', function(e) {
    const btn = e.target.closest('[data-confirm]');
    if (!btn || btn.tagName === 'FORM') return;

    const form = btn.closest('form');
    if (form) {
        form.dataset.confirm = btn.dataset.confirm;
        if (btn.dataset.confirmTitle) form.dataset.confirmTitle = btn.dataset.confirmTitle;
        if (btn.dataset.confirmBtn) form.dataset.confirmBtn = btn.dataset.confirmBtn;
        if (btn.dataset.confirmDanger) form.dataset.confirmDanger = btn.dataset.confirmDanger;
    }
});

Alpine.start();
