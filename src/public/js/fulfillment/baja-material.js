document.addEventListener("DOMContentLoaded", function () {
    const btnEliminar = document.querySelectorAll(".botoneliminar");
    btnEliminar.forEach((btn) => {
        const fila = btn.closest("tr");
        const habilitado = fila.querySelector("#habilitado");
        const btnEditar = fila.querySelector(".botoneditar");

        const estado = parseInt(habilitado.value);

        if (estado === 0) {
            btn.textContent = "Habilitar";
            btnEditar.disabled = true;
        } else {
            btn.textContent = "Inhabilitar";
            btnEditar.disabled = false;
        }
    });
    btnEliminar.forEach((btn) => {
        btn.addEventListener("click", function () {
            const fila = this.closest("tr");
            const habilitado = fila.querySelector("#habilitado");
            const btnEditar = fila.querySelector(".botoneditar");
            sku = fila.cells[1].textContent.trim();

            console.log("SKU obtenido:", sku);
            console.log("Estado obtenido:", habilitado.value);

            let estadoActual = parseInt(habilitado.value);
            estadoActual = estadoActual === 1 ? 0 : 1;
            habilitado.value = estadoActual;

            //console.log("Nuevo estado en la fila:", estadoActual);

            if (estadoActual === 0) {
                this.textContent = "Habilitar";
                btnEditar.disabled = true;
            } else {
                this.textContent = "Inhabilitar";
                btnEditar.disabled = false;
            }
            updateMaterialStatus(sku, estadoActual, fila);
        });
    });

    function updateMaterialStatus(sku, habilitado, fila) {
        const dataToSend = {
            sku: sku,
            habilitado: habilitado,
            _token: '{{ csrf_token() }}'
        };
        //console.log('datos:', dataToSend);
        console.log('URL de la solicitud:', urlBaja + "/" + sku);
        $.ajax({
            url: urlBaja + "/" + sku,
            type: 'POST',
            data: dataToSend,
            success: function(response) {
                let mensajeDiv = $('#mensaje');
                
                if (response.success) {
                    actualizarEstadoFila(fila, habilitado);
                    mensajeDiv
                        .removeClass('alert-danger')
                        .addClass('alert alert-success')
                        .text(response.message)
                        .show();
                } else {
                    mensajeDiv
                        .removeClass('alert-success')
                        .addClass('alert alert-danger')
                        .text(response.error || 'Ocurrió un error.')
                        .show();
                }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
                console.log('Error en la solicitud:', textStatus, errorThrown);
                if (XMLHttpRequest.responseText) {
                    console.log('Detalles de la respuesta del servidor:', XMLHttpRequest.responseText);
                }
                on_error_session(XMLHttpRequest, textStatus, errorThrown);
            }
        });
    }

    function actualizarEstadoFila(fila, habilitado) {
        const btnEditar = fila.querySelector(".botoneditar");
        if (habilitado === 0) {
            fila.classList.add('tr-disabled');
            btnEditar.disabled = true;
        } else {
            fila.classList.remove('tr-disabled');
            btnEditar.disabled = false;
        }
    }
});