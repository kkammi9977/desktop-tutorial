document.addEventListener('DOMContentLoaded', () => {
  const targets = document.querySelectorAll('.text-animation');
  
  targets.forEach(target => {
    const text = target.textContent;
    target.textContent = '';
    
    [...text].forEach((char, i) => {
      const span = document.createElement('span');
      span.textContent = char === ' ' ? '\u00A0' : char;
      span.style.animationDelay = `${i * 0.08}s`;
      target.appendChild(span);
    });
  });
  
  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-show');
        obs.unobserve(entry.target);
      }});
    }, {
      threshold: 0.2
    });
    targets.forEach(target => observer.observe(target));
  });
