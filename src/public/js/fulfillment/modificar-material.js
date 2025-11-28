document.addEventListener("DOMContentLoaded", function () {
    function pesoConDecimalesPrecio(obj) {
    $(obj).on("input", function () {
        var enteroLimite = 9;
        var decimalLimite = 2;
        this.value = this.value.replace(/[^0-9,]/g, "");

        if (this.value.includes(",")) {
            let partes = this.value.split(",");
            partes[0] = partes[0].substring(0, enteroLimite);
            partes[1] = (partes[1] || "").substring(0, decimalLimite);
            this.value = partes.join(",");
        } else {
            this.value = this.value.substring(0, enteroLimite);
        }
    });
}
$("#codigo_de_ean").on("input", function () {
    if (this.value.length > 13) {
        this.value = this.value.slice(0, 13);
    }
});
   const normalizar = (valor) => {
        const s = (valor ?? "").toString().trim();
        if (s.includes(",")) {
            return s.replace(/\./g, "").replace(",", ".");
        }
        return s;
    };
        const n = (s) => parseFloat(normalizar(s)) || 0;
        if (typeof pesoConDecimales === "function") {
        pesoConDecimalesPrecio("#precio");
        pesoConDecimales("#peso_neto");
        pesoConDecimales("#largo");
        pesoConDecimales("#ancho");
        pesoConDecimales("#alto");
    }
    let filaEditada = null;
    const btnGuardar = document.getElementById("btnGuardar");
    let sku = null;
    document.querySelectorAll(".botoneditar").forEach(button => {
        button.addEventListener("click", function () {

            let fila = this.closest("tr");
            // console.log('cols:', fila.cells.length);
            // headers = [...fila.closest('table').querySelectorAll('thead th')].map(th => th.textContent.trim());
            // console.log(headers);
            let validadoInput = fila.querySelector('input[id="validado"]');
            let validado = validadoInput ? parseInt(validadoInput.value) : null;
            document.querySelectorAll('.mcr-table input:not([data-keep-disabled]), .mcr-table select, .mcr-table textarea').forEach(el => {
                el.disabled = true;
            });
            if (validado === 1) {
            const precioInput = document.getElementById("precio");
            if (precioInput) {
                precioInput.disabled = false;
            }
            } else {
                document.querySelectorAll('.mcr-table input:not([data-keep-disabled]), .mcr-table select, .mcr-table textarea').forEach(el => {
                    el.disabled = false;
                });
            }
            
            filaEditada = fila;

            // console.log('cols:', fila.cells.length);

            sku = fila.cells[1].textContent.trim();

            let codigo_de_ean = fila.cells[2].textContent.trim();
            let descripcionMaterial = fila.cells[3].textContent.trim();
            let unidadMedidaBase = document.getElementById("unidad_de_medida_base").value;
            let unidadMedidaPeso = document.getElementById("unidad_de_peso").value;
            let pesoNeto = fila.cells[4].textContent.trim();
            let largo = fila.cells[5].textContent.trim();
            let ancho = fila.cells[6].textContent.trim();
            let alto  = fila.cells[7].textContent.trim();
            let unidadVolumen = document.getElementById("unidad_volumen").value;
            let serie = fila.cells[9].querySelector("input").checked ? 1 : 0;
            let precio = fila.cells[10].textContent.trim();

            document.getElementById("codigo_de_material").value = sku;
            document.getElementById("codigo_de_ean").value = codigo_de_ean;
            document.getElementById("descripcion_del_material").value = descripcionMaterial;
            document.getElementById("unidad_de_medida_base").value = unidadMedidaBase;
            document.getElementById("unidad_de_peso").value = unidadMedidaPeso;
            document.getElementById("peso_neto").value = pesoNeto;
            document.getElementById("largo").value = largo;
            document.getElementById("ancho").value = ancho;
            document.getElementById("alto").value = alto;
            if (typeof calcularVolumen === "function") {
                calcularVolumen();
            }
            document.getElementById("unidad_volumen").value = unidadVolumen;
            document.getElementById("serie").checked = serie === 1;
            document.getElementById("precio").value = precio;

            document.getElementById("codigo_de_material").disabled = true;

            document.getElementById("btnAgregar").style.display = 'none';
            btnGuardar.style.display = 'block';
            btnGuardar.classList.remove('btn-disabled');

            const selectUnidadMedidaBase = document.getElementById("unidad_de_medida_base");
            const optionsBase = selectUnidadMedidaBase.querySelectorAll("option");
            optionsBase.forEach(option => {
                if (option.textContent.trim() === unidadMedidaBase) {
                    option.selected = true;
                }
            });

            const selectUnidadMedidaPeso = document.getElementById("unidad_de_peso");
            const optionsPeso = selectUnidadMedidaPeso.querySelectorAll("option");
            optionsPeso.forEach(option => {
                if (option.textContent.trim() === unidadMedidaPeso) {
                    option.selected = true;
                }
            });

            const selectUnidadVolumen = document.getElementById("unidad_volumen");
            const optionsVolumen = selectUnidadVolumen.querySelectorAll("option");
            optionsVolumen.forEach(option => {
                if (option.textContent.trim() === unidadVolumen) {
                    option.selected = true;
                }
            });

            const form = document.getElementById("form-oficio");
            form.action = urlModificar + "/" + sku;
        });
    });
    btnGuardar.addEventListener('click', function (e) {
        e.preventDefault();
        const peso_neto_UI = document.getElementById("peso_neto").value;
        const largo_UI     = document.getElementById("largo").value;
        const ancho_UI     = document.getElementById("ancho").value;
        const alto_UI      = document.getElementById("alto").value;
        const precio_UI    = document.getElementById("precio").value;
        const volNum = +(n(largo_UI) * n(ancho_UI) * n(alto_UI)).toFixed(2);
        let dataModificar = {
            codigo_de_ean: document.getElementById("codigo_de_ean").value,
            codigo_de_material: document.getElementById("codigo_de_material").value,
            descripcion_del_material: document.getElementById("descripcion_del_material").value,
            unidad_de_medida_base: document.getElementById("unidad_de_medida_base").value,
            unidad_de_peso: document.getElementById("unidad_de_peso").value,
            peso_neto: normalizar(peso_neto_UI),
            largo: normalizar(largo_UI),
            ancho: normalizar(ancho_UI),
            alto: normalizar(alto_UI),
            volumen: volNum ,
            unidad_volumen: document.getElementById("unidad_volumen").value,
            serie: document.getElementById("serie").checked ? 1 : 0,
            precio: normalizar(precio_UI)
        }
        console.log(dataModificar);
        $.ajax({
            url: urlModificar + "/" + sku,
            type: 'POST',
            data: dataModificar,
            success: function (response) {
                console.log("respuesta editar:", response);
                let mensajeDiv = $('#mensaje');
                if (response.success) {

                    filaEditada.cells[2].textContent = dataModificar.codigo_de_ean;
                    filaEditada.cells[3].textContent = dataModificar.descripcion_del_material;
                    // filaEditada.cells[2].textContent = dataModificar.unidad_de_medida_base;
                    // filaEditada.cells[3].textContent = dataModificar.unidad_de_peso;
                    filaEditada.cells[4].textContent = peso_neto_UI;
                    filaEditada.cells[5].textContent = largo_UI;
                    filaEditada.cells[6].textContent = ancho_UI;
                    filaEditada.cells[7].textContent = alto_UI;
                    filaEditada.cells[8].textContent = volNum.toFixed(2).replace(".", ",");
                    filaEditada.cells[9].querySelector("input").checked = (dataModificar.serie === 1);
                    filaEditada.cells[10].textContent = precio_UI;

                    location.replace(la_url + "/fulfillment/sku-alta");

                    document.getElementById("btnAgregar").style.display = 'block';
                    btnGuardar.style.display = 'none';
                    btnGuardar.classList.add('btn-disabled');
                } else {
                    mensajeDiv
                        .removeClass('alert-success')
                        .addClass('alert alert-danger')
                        .text(response.error || 'Ocurrió un error.')
                        .show();
                    throw new Error(response.message || 'Error desconocido');
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                on_error_session(XMLHttpRequest, textStatus, errorThrown);
            }
        })
    })
});
