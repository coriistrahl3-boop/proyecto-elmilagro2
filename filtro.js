const filtros = document.querySelectorAll(".filtro, .zona");
const cards = document.querySelectorAll(".card");

filtros.forEach(f => {
  f.addEventListener("change", filtrar);
});

function filtrar() {
  const tiposSeleccionados = Array.from(document.querySelectorAll(".filtro:checked")).map(el => el.value);
  const zonasSeleccionadas = Array.from(document.querySelectorAll(".zona:checked")).map(el => el.value);

  cards.forEach(card => {
    const tipo = card.dataset.tipo;
    const zona = card.dataset.zona;

    const coincideTipo = tiposSeleccionados.length === 0 || tiposSeleccionados.includes(tipo);
    const coincideZona = zonasSeleccionadas.length === 0 || zonasSeleccionadas.includes(zona);

    if (coincideTipo && coincideZona) {
      card.classList.remove("hidden");
    } else {
      card.classList.add("hidden");
    }
  });
}

