document.addEventListener("DOMContentLoaded", function () {

    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function () {
            localStorage.removeItem('cantidades_sku');
        });
    }
    function restaurarCantidadesDesdeStorage() {
        let cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};
        document.querySelectorAll('.counter').forEach(counter => {
            const row = counter.closest('tr');
            const sku = row.children[1].innerText.trim();
            if (cantidades[sku] !== undefined) {
                counter.querySelector('.counter-input').value = cantidades[sku];
            }
        });
    }

    function guardarCantidadEnStorage(sku, cantidad) {
        let cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};
        cantidades[sku] = cantidad;
        localStorage.setItem('cantidades_sku', JSON.stringify(cantidades));
    }

    document.body.addEventListener("click", function (event) {
        const target = event.target;

        if (target.classList.contains("btn-decrease") || target.classList.contains("btn-increase")) {
            const counter = target.closest(".counter");
            const input = counter.querySelector(".counter-input");
            const row = counter.closest('tr');
            const sku = row.children[1].innerText.trim();
            let value = parseInt(input.value, 10) || 0;

            if (target.classList.contains("btn-decrease") && value > 0) {
                value -= 1;
            }

            if (target.classList.contains("btn-increase") && value < 999) {
                value += 1;
            }

            input.value = value;
            guardarCantidadEnStorage(sku, value);
        }
    });

    document.body.addEventListener('input', function (event) {
        if (event.target.classList.contains('counter-input')) {
            const input = event.target;
            const row = input.closest('tr');
            const sku = row.children[1].innerText.trim();
            input.value = input.value.replace(/\D/g, '').slice(0, 3);
            const value = parseInt(input.value, 10) || 0;
            guardarCantidadEnStorage(sku, value);
        }
    });

    restaurarCantidadesDesdeStorage();
});
