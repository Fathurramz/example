document.addEventListener('DOMContentLoaded', () => {
  const scrollLinks = document.querySelectorAll('a[href^="#"]');
  scrollLinks.forEach(a => a.addEventListener('click', (e) => {
    const href = a.getAttribute('href');
    if (href && href.length > 1) {
      const el = document.querySelector(href);
      if (el) {
        e.preventDefault();
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }));

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.transform = 'translateY(0)';
        entry.target.style.opacity = '1';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('[data-reveal]').forEach(el => {
    el.style.transform = 'translateY(10px)';
    el.style.opacity = '0';
    el.style.transition = 'all .6s ease';
    observer.observe(el);
  });
});

function openWhatsAppPrefilled(message) {
  const phone = document.body.dataset.wa || '';
  const url = `https://wa.me/${encodeURIComponent(phone)}?text=${encodeURIComponent(message)}`;
  window.open(url, '_blank');
}


