import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const progress = document.getElementById('reading-progress');
const articleBody = document.getElementById('article-body');
if (progress && articleBody) {
    let pending = false;
    const update = () => {
        const rect = articleBody.getBoundingClientRect();
        const start = rect.top + window.scrollY;
        const distance = Math.max(1, rect.height);
        const percent = Math.round(Math.max(0, Math.min(100, (window.scrollY + window.innerHeight - start) / distance * 100)));
        progress.value = percent;
        progress.textContent = percent + '%';
        pending = false;
    };
    const schedule = () => { if (!pending) { pending = true; requestAnimationFrame(update); } };
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    window.addEventListener('load', schedule);
    update();
}

// Match each server-side error to its field without inserting unsafe HTML.
document.querySelectorAll('.hp-admin input[id], .hp-admin textarea[id], .hp-admin select[id]').forEach(field => {
    const error = field.parentElement.querySelector('.text-red-700');
    if (!error) return;
    error.id ||= field.id + '-error';
    field.setAttribute('aria-invalid', 'true');
    field.setAttribute('aria-describedby', [field.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
});
