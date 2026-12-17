const targets = document.querySelectorAll('.fadein');

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-show');
      observer.unobserve(entry.target); // 1回だけなら監視解除
    }
  });
}, {
  threshold: 0.2 // 20%見えたら発火
});

targets.forEach((el) => observer.observe(el));

