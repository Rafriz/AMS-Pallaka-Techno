import './bootstrap';

const password = document.querySelector('#password');
const passwordToggle = document.querySelector('[data-password-toggle]');

passwordToggle?.addEventListener('click', () => {
    const showing = password.type === 'text';
    password.type = showing ? 'password' : 'text';
    passwordToggle.setAttribute('aria-pressed', String(!showing));
    passwordToggle.setAttribute('aria-label', showing ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
});

document.querySelector('[data-menu-toggle]')?.addEventListener('click', () => {
    document.querySelector('#dashboard-sidebar')?.classList.toggle('sidebar-open');
});

document.querySelector('[data-file-name]')?.addEventListener('change', (event) => {
    const file = event.currentTarget.files?.[0];
    document.querySelector('#upload-filename').textContent = file?.name ?? 'Tidak ada file dipilih';
});

