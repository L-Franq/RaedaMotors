const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    // Se o elemento estiver visível no ecrã
    if (entry.isIntersecting) {
      const elemento = entry.target;
      const animacao = elemento.dataset.animacao;
      elemento.classList.add('animate__animated', animacao, 'mostrar');
      
      observer.unobserve(elemento);
    }
  });
}, {
  threshold: 0.2 // Só dispara quando 20% do elemento aparecer
});

const elementosParaAnimar = document.querySelectorAll('.hidden');
elementosParaAnimar.forEach((el) => observer.observe(el));