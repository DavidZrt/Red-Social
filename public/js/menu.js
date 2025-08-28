document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".menu-btn").forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.stopPropagation(); // evita que se cierre inmediatamente
      const container = btn.closest(".menu-container");

      // cerrar otros menús antes de abrir este
      document.querySelectorAll(".menu-container").forEach(c => {
        if (c !== container) c.classList.remove("show");
      });

      container.classList.toggle("show");
    });
  });

  // cerrar menú si se hace clic fuera
  document.addEventListener("click", () => {
    document.querySelectorAll(".menu-container").forEach(c => c.classList.remove("show"));
  });
});
