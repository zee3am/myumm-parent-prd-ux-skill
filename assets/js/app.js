// Mengaktifkan state loading dan mencegah klik ganda sesuai INTERACTION-SPEC.md
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.setAttribute('aria-busy', 'true');
        if (!btn.classList.contains('btn-sim-trigger')) {
          btn.dataset.originalText = btn.textContent;
          btn.textContent = 'Memproses...';
        }
      }
    });
  });
});
