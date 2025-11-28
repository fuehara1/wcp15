document.addEventListener("DOMContentLoaded", function () {
    const STORAGE_KEY = 'cantidades_sku_retiro';

    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function () {
            localStorage.removeItem(STORAGE_KEY);
        });
    }

    function guardarCantidadRetiroEnStorage(sku, cantidad) {
        let cantidades = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        cantidades[sku] = cantidad;
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cantidades));
    }

    function restaurarCantidadesRetiroDesdeStorage() {
        let cantidades = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        const tablaProductos = document.getElementById("TablaListadoRetiro");
        if (!tablaProductos) return;
        tablaProductos.querySelectorAll('.counter').forEach(counter => {
            const row = counter.closest('tr');
            const sku = row.children[1].innerText.trim();
            if (cantidades[sku] !== undefined) {
                counter.querySelector('.counter-input').value = cantidades[sku];
            }
        });
    }

    function inicializarControlesDeCantidad() {
        const tablaProductos = document.getElementById("TablaListadoRetiro");
        if (!tablaProductos) return;

        tablaProductos.addEventListener("click", function (event) {
            const target = event.target;

            if (target.classList.contains("btn-decrease") || target.classList.contains("btn-increase")) {
                const counter = target.closest(".counter");
                const input = counter.querySelector(".counter-input");
                const row = target.closest("tr");
                const sku = row.children[1].innerText.trim();
                const disponible = parseInt(row.querySelector(".cantidad").innerText.trim(), 10) || 0;
                let value = parseInt(input.value, 10) || 0;

                if (target.classList.contains("btn-decrease") && value > 0) value--;
                if (target.classList.contains("btn-increase") && value < disponible) value++;

                input.value = value;
                guardarCantidadRetiroEnStorage(sku, value);
            }
        });

        tablaProductos.addEventListener("input", function (event) {
            if (event.target.classList.contains("counter-input")) {
                const input = event.target;
                const row = input.closest("tr");
                const sku = row.children[1].innerText.trim();
                const disponible = parseInt(row.querySelector(".cantidad").innerText.trim(), 10) || 0;
                let value = parseInt(input.value, 10) || 0;

                if (value > disponible) value = disponible;
                if (value < 0) value = 0;

                input.value = value;
                guardarCantidadRetiroEnStorage(sku, value);
            }
        });

        restaurarCantidadesRetiroDesdeStorage();
    }

    inicializarControlesDeCantidad();

    window.inicializarControlesDeCantidad = inicializarControlesDeCantidad;
});