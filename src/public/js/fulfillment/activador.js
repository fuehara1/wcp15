document.addEventListener('DOMContentLoaded', function() {
    const switchElement = document.getElementById('flexSwitchCheckDefault');
    const label = document.getElementById('servicioLabel');
    const activadorInput = document.getElementById('activador');
    const termsModal = new bootstrap.Modal(document.getElementById('termsModal'));
    const btnModalConfirm = document.getElementById('btnModalConfirm');
    const divListado = document.getElementById('divListado');
    const TablaListado = document.getElementById('TablaListado');
    const inputs = document.querySelectorAll('#form-oficio input');
    const submitButton = document.querySelector('#form-oficio button[type="submit"]');
    const paginador = document.getElementById('paginador');

    let estadoActual = parseInt(activadorInput.value);
    switchElement.checked = estadoActual === 1;
    label.textContent = switchElement.checked ? 'Servicio activado' : 'Servicio desactivado';

    actualizarEstadoTabla(estadoActual);
    toggleInputs(estadoActual);
    let usuarioConfirmo = false;

    if (paginador) {
        paginador.style.display = estadoActual === 1 ? 'block' : 'none';
    }

    switchElement.addEventListener('change', function() {
        const activador = this.checked ? 1 : 0;

        activadorInput.value = activador;
        label.textContent = activador === 1 ? 'Servicio activado' : 'Servicio desactivado';

        if (this.checked) {
            termsModal.show();
        } else {
            updateServiceStatus(activador);
            if (TablaListado) TablaListado.classList.add('tabla-disabled');
            divListado.classList.add('tabla-inactiva');
            toggleInputs(activador);
            if(paginador) paginador.style.display='none';
        }
    });

    btnModalConfirm.addEventListener('click', function() {
        const activador = switchElement.checked ? 1 : 0;
        updateServiceStatus(activador);

        if (TablaListado) TablaListado.classList.remove('tabla-disabled');
        divListado.classList.remove('tabla-inactiva');
        toggleInputs(activador);
        activadorInput.value = activador;
        usuarioConfirmo = true;
        if(paginador) paginador.style.display='block';
    });

    document.querySelector('#termsModal').addEventListener('hidden.bs.modal', function () {
        if (!usuarioConfirmo && switchElement.checked) {
            switchElement.checked = false;
            activadorInput.value = '0';
            label.textContent = 'Servicio desactivado';
        }
        usuarioConfirmo = false;
    });

function updateServiceStatus(activador) {
    // const dataToSend = {
    //     activador: activador,
    //     _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
    // };
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    });
    const dataToSend = { activador: activador };
    console.log("activador post: ",dataToSend);

    $.ajax({
        url: la_url + '/fulfillment/actualizar-activador',
        type: 'POST',
        data: dataToSend,
        success: function(response) {
            console.log("respuesta OK:", response);
            if (response.success) {
                activadorInput.value = activador;
                actualizarEstadoTabla(activador);
                toggleInputs(activador);
                label.textContent = activador === 1 ? 'Servicio activado' : 'Servicio desactivado';
            } else {
                console.log("error en el post:", response);
                alert("Error: " + response.message);

                // Revertir el estado del switch en caso de error
                const switchElement = document.querySelector('#switchElement');
                switchElement.checked = !activador;
                label.textContent = activador === 1 ? 'Servicio desactivado' : 'Servicio activado';
            }
        },
        error: function(xhr, textStatus, errorThrown) {
            console.error("error post:", xhr);
            let msg = "Error inesperado al actualizar el servicio.";
            try {
                const json = JSON.parse(xhr.responseText);
                msg = json.message || msg;
            } catch (e) {}

            alert(msg);

            // Revertir el estado del switch en errores de red/backend
            const switchElement = document.querySelector('#switchElement');
            switchElement.checked = !activador;
            label.textContent = activador === 1 ? 'Servicio desactivado' : 'Servicio activado';
        }
    });
}

    function actualizarEstadoTabla(activador) {
        if (activador === 1) {
            if (TablaListado) TablaListado.classList.remove('tabla-disabled');
            divListado.classList.remove('tabla-inactiva');
        } else {
            if (TablaListado) TablaListado.classList.add('tabla-disabled');
            divListado.classList.add('tabla-inactiva');
        }
    }

    function toggleInputs(activador) {
        if (activador === 1) {
            inputs.forEach(input => {
                input.disabled = false;
                input.classList.remove('input-inactivo');
                input.classList.add('input-activo');
            });
            submitButton.disabled = false;
        } else {
            inputs.forEach(input => {
                input.disabled = true;
                input.classList.remove('input-activo');
                input.classList.add('input-inactivo');
            });
            submitButton.disabled = true;
        }
    }
});
