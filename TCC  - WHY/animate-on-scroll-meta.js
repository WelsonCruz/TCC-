const intersectObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        console.log(entry);
        if (entry.isIntersecting) {
            entry.target.classList.add("show"); // Adicione a classe "show" apenas quando estiver na área de interseção
            intersectObserver.unobserve(entry.target); // Pare de observar o elemento após a animação acontecer
        }
    });
});

const elements = document.querySelectorAll(".animate");

elements.forEach(el => intersectObserver.observe(el));
