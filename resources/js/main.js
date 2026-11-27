// ==========================================================================
// Manipulación del DOM y Scripts Interactivos - Hotel Villa Primavera (main.js)
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {
    console.log('Portal Hotel Villa Primavera iniciado correctamente.');

    // 1. Filtrado dinámico de habitaciones / reservaciones / usuarios en el DOM
    const filterInput = document.getElementById('filter-items');
    const itemCards = document.querySelectorAll('.item-card');

    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase().trim();

            itemCards.forEach((card) => {
                const nombre = (card.getAttribute('data-nombre') || '').toLowerCase();
                // '' devuelve el display original (sirve para tarjetas y filas de tabla)
                card.style.display = nombre.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // 2. Botones "Ver": muestran el detalle del elemento seleccionado
    document.querySelectorAll('.btn-item-info').forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.getAttribute('data-item');
            const detalle = btn.getAttribute('data-detalle');
            alert(`Has seleccionado: ${item}\n${detalle}`);
        });
    });

    // 3. Confirmación antes de eliminar (formularios con data-confirm)
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // 4. Formulario de reservación: la salida no puede ser anterior a la llegada
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');

    if (checkIn && checkOut) {
        const syncDates = () => {
            if (checkIn.value) {
                const next = new Date(checkIn.value + 'T00:00:00');
                next.setDate(next.getDate() + 1);
                checkOut.min = next.toISOString().split('T')[0];
            }
        };
        checkIn.addEventListener('change', syncDates);
        syncDates();
    }

    // 5. Inserción dinámica de contenido en el DOM (novedades adicionales)
    const btnToggleNoticias = document.getElementById('btn-toggle-noticias');
    const contenedorNoticias = document.getElementById('contenedor-noticias');

    if (btnToggleNoticias && contenedorNoticias) {
        btnToggleNoticias.addEventListener('click', () => {
            const nuevaNoticia = document.createElement('div');
            nuevaNoticia.className = 'col-lg-12 mt-3';
            nuevaNoticia.innerHTML = `
                <article class="card shadow-sm border-0 bg-light">
                    <div class="card-body p-3">
                        <span class="badge bg-secondary mb-1">Evento</span>
                        <h3 class="h6 fw-bold mb-1"><a href="#" class="text-decoration-none text-dark">Festival gastronómico de primavera en el restaurante del hotel</a></h3>
                        <p class="small text-muted mb-0">Publicado por: Gerencia el <time datetime="2026-10-25">25 de octubre de 2026</time></p>
                    </div>
                </article>
            `;
            contenedorNoticias.appendChild(nuevaNoticia);
            btnToggleNoticias.disabled = true;
            btnToggleNoticias.innerText = 'No hay más novedades por mostrar';
        });
    }
});
