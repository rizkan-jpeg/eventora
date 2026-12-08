import './bootstrap';

// Mobile sidebar toggle (starter kit).
const sidebar = document.getElementById('sidebar');
const scrim = document.getElementById('scrim');
const toggle = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    if (scrim) scrim.hidden = !open;
};
document.getElementById('menu-btn')?.addEventListener('click', () => toggle(true));
scrim?.addEventListener('click', () => toggle(false));

// Confirm destructive actions: <form data-confirm="...">
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// <select data-autosubmit> submits its form on change.
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form.requestSubmit();
});
