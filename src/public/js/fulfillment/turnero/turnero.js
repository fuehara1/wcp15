// turnero.js

$(document).ready(function() {
document.querySelectorAll("#filtrosTablaSku #productoSku, #filtrosTablaSku #sku").forEach(input => {
    input.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            const btn = document.querySelector("#filtrosTablaSku #btnConsultaRetiro");
            if (btn) btn.click();
        }
    });
});
document.querySelectorAll("#filtrosTablaSku:not(#filtrosTablaSkuRetiro) #productoSku, #filtrosTablaSku:not(#filtrosTablaSkuRetiro) #sku").forEach(input => {
    input.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            const btn = document.querySelector("#filtrosTablaSku #btnConsulta");
            if (btn) btn.click();
        }
    });
});
const inputCantidadUnidades  = document.getElementById('cantidaduni');
if (inputCantidadUnidades ) {
  inputCantidadUnidades.addEventListener('input', function () {
    if (this.value.length > 4) {
      this.value = this.value.slice(0, 4);
    }
  });
}
    $('#TipoEntrega').on('change', function () {
    const tipoEntrega = $(this).val();

    fetch(la_url + '/fulfillment/datos-contacto', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.csrfToken
        },
        body: JSON.stringify({
            tipo_entrega: tipoEntrega
        })
    })
    .then(response => response.json())
    .then(data => {
        $('#correoElectronico2').val(data.mail || '');
        $('#celular2').val(data.telefono || '');
    })
    .catch(error => {
        console.error('Error al obtener los datos de contacto:', error);
    });
});
let tipoEntregaAnterior = null;

function toggleCalendarioPorTipoEntrega() {
    const tipoEntrega = $('#TipoEntrega').val();

    if (tipoEntrega !== tipoEntregaAnterior) {
        localStorage.removeItem('cantidades_sku');
        document.querySelectorAll('input.counter-input').forEach(input => {
            input.value = 0;
        });
        localStorage.removeItem('turnoSeleccionado');
        $('#cuando-trae').val('');
        $('#Tipo').val('-1');
        $('#cantidaduni').val('');
    }

    if (tipoEntrega === '1') {
        fetch(la_url + '/novedades-colecta?tipo=3', {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }

            const result = await response.json();
            // console.log("Resultado del GET a Colecta:", result);

            if (!result || result.msg === undefined) {
                const mensaje = "Ocurrió un problema, intentelo nuevamente.";
                $(".mensaje-colecta").text(mensaje).css("color", "red");
                return;
            }

            const estado = result.msg.trim();
            const estaActivo = result.activo == "1";

            if (estado === 'ACE' && estaActivo) {
                $('#btn-confirmar-colecta').prop('disabled', false);
                $('#title-calendar').hide();
                $('#calendar').hide();
                $('#check-quientrae').hide();
                $('#botones-entrega').addClass('d-none');
                $('#bloque-cuando-trae').hide();
                $('#botones-colecta').removeClass('d-none');
            } else if (['CAN', 'REC', 'REG', 'BAJ'].includes(estado) && estaActivo) {
                mensajes('danger', result.message || 'No tenés configurado un domicilio Colecta. Es necesario para generar la Colecta.');
                $('#TipoEntrega').val('0').change();
                $('#btn-confirmar-colecta').prop('disabled', true);
                return;
            } else {
                mensajes('danger', 'No tenés configurado un domicilio Colecta. Es necesario para generar la Colecta.');
                $('#title-calendar').show();
                $('#calendar').show();
                $('#bloque-cuando-trae').show();
                setTimeout(() => calendar.updateSize(), 50);
                $('#botones-entrega').removeClass('d-none');
                $('#botones-colecta').addClass('d-none');
                $('#check-quientrae').show();
                $('#TipoEntrega').val('0').change();
            }
        })
        .catch(err => {
            console.error('Error al validar domicilio de Colecta:', err);
            mensajes('danger', 'Ocurrió un error al validar el domicilio de Colecta.');
            $('#TipoEntrega').val('0').change();
            $('#btn-confirmar-colecta').prop('disabled', true);
        });
        // loading();
    //     fetch('/fulfillment/validar-domicilio-colecta', {
    //         method: 'GET',
    //         headers: {
    //             'X-CSRF-TOKEN': window.csrfToken
    //         }
    //     })
    //     .then(async res => {
    //         if (!res.ok) {
    //             // setTimeout(function(){
    //             //     unloading("modalLoading");
    //             // },500)
    //             const data = await res.json();
    //             mensajes('danger', data.message || 'No tenés configurado un domicilio Colecta. Es necesario para generar la Colecta.');
    //             $('#TipoEntrega').val('0').change();
    //             $('#btn-confirmar-colecta').prop('disabled', true);
    //             return;
    //         } else {
    //             // setTimeout(function(){
    //             //     unloading("modalLoading");
    //             // },500)
    //             $('#btn-confirmar-colecta').prop('disabled', false);
    //             $('#title-calendar').hide();
    //             $('#calendar').hide();
    //             $('#check-quientrae').hide();
    //             $('#botones-entrega').addClass('d-none');
    //             $('#bloque-cuando-trae').hide();
    //             $('#botones-colecta').removeClass('d-none');
    //         }
    //     })
    //     .catch(err => {
    //         // setTimeout(function(){
    //         //     unloading("modalLoading");
    //         // },500)
    //         console.error('Error al validar domicilio de Colecta:', err);
    //         mensajes('danger', 'Ocurrió un error al validar el domicilio de Colecta.');
    //         $('#TipoEntrega').val('0').change();
    //         $('#btn-confirmar-colecta').prop('disabled', true);
    //     });
    } else {
        // setTimeout(function(){
        //     unloading("modalLoading");
        // },500)
        $('#title-calendar').show();
        $('#calendar').show();
        $('#bloque-cuando-trae').show();
        setTimeout(() => calendar.updateSize(), 50);
        $('#botones-entrega').removeClass('d-none');
        $('#botones-colecta').addClass('d-none');
        $('#check-quientrae').show();
    }

    tipoEntregaAnterior = tipoEntrega;
}
    function marcarTurnoSeleccionadoSiExiste() {
        if (!turnoSeleccionado || !turnoSeleccionado.esPropio) return;

        const eventos = calendar.getEvents();
        const eventoPropio = eventos.find(e =>
            e.classNames.includes('turno-propio') &&
            e.startStr === turnoSeleccionado.start
        );

        if (eventoPropio) {
            const elEvento = document.querySelector(`.fc-event[data-start="${eventoPropio.startStr}"]`);
            if (elEvento) {
                elEvento.classList.add('evento-seleccionado');
            }
        }
    }
        function validarCampoDinamico() {
        $('#TipoSolicitud, #TipoEntrega, #Tipo').on('change', function () {
            if ($(this).val() !== '-1') {
                $(this).removeClass('is-invalid');
            }
        });

        $('#cantidaduni').on('input', function () {
            if ($(this).val() && parseInt($(this).val()) > 0) {
                $(this).removeClass('is-invalid');
            }
        });

        $('#correoElectronico2, #celular2').on('input', function () {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
            }
        });

        $('#nameproveedor input').on('input', function () {
            if ($(this).val().trim() !== '') {
                $(this).removeClass('is-invalid');
            }
        });

        $('input[name="usaSerie"]').on('change', function () {
            if ($('input[name="usaSerie"]:checked').length > 0) {
                $('input[name="usaSerie"]').closest('.form-check').removeClass('border border-danger');
            }
        });

        $('input[name="quientrae"]').on('change', function () {
            if ($('input[name="quientrae"]:checked').length > 0) {
                $('input[name="quientrae"]').closest('.form-check').removeClass('border border-danger');
            }
        });
    }

    $('#tabTipoSolicitud .nav-link').on('click', function (e) {
        e.preventDefault();

        const valor = $(this).data('value');
        $('#TipoSolicitud').val(valor);
        // console.log(valor);

        $('#tabTipoSolicitud .nav-link').removeClass('active');
        $(this).addClass('active');

        // limpiarFormulario();
    });

    validarCampoDinamico();
    toggleCalendarioPorTipoEntrega();
    $('#TipoEntrega').on('change', toggleCalendarioPorTipoEntrega);

        function completarFormularioDesdeTurno(datosTurno) {
        // console.log(datosTurno);
    $('#TipoSolicitud').val(datosTurno.tipo_solicitud ?? '-1');
    $('#TipoEntrega').val(datosTurno.tipo_entrega ?? '-1');
    $('#Tipo').val(datosTurno.tipo_recipiente ?? '-1');
    $('#cantidaduni').val(datosTurno.cantidad ?? '');
    $('#correoElectronico2').val(datosTurno.email ?? '');
    $('#celular2').val(datosTurno.celular ?? '');
    $(`input[name="usaSerie"][value="${datosTurno.usa_serie}"]`).prop('checked', true);
    $(`input[name="quientrae"][value="${datosTurno.quien_trae}"]`).prop('checked', true);

    if (datosTurno.quien_trae == 0) {
        $('#nameproveedor').removeAttr('hidden');
        $('#nameproveedor input').val(datosTurno.nombre_servicio ?? '');
    } else {
        $('#nameproveedor').attr('hidden', true);
        $('#nameproveedor input').val('');
    }


    // if (Array.isArray(datosTurno.productos)) {
    //     const cantidades = {};
    //     datosTurno.productos.forEach(p => {
    //         cantidades[p.sku] = p.cantidad;
    //     });
    //     localStorage.setItem('cantidades_sku', JSON.stringify(cantidades));
    //     restaurarCantidadesDesdeStorage?.();
    // }
    $('#TipoSolicitud, #TipoEntrega, #Tipo, #cantidaduni, #correoElectronico2, #celular2')
        .removeClass('is-invalid');

    $('input[name="usaSerie"]').closest('.form-check').removeClass('border border-danger');
    $('input[name="quientrae"]').closest('.form-check').removeClass('border border-danger');
}

     function limpiarFormulario() {
        $("#productoSku").val("");
        $("#sku").val("");
        $("#TipoSolicitud").val("-1");
        $("#TipoEntrega").val("1");
        $("#Tipo").val("-1");
        $("#cantidaduni").val("");
        $("input[name='usaSerie']").prop("checked", false);
        $("input[name='quientrae']").prop("checked", false);
        $("#correoElectronico2").val("");
        $("#celular2").val("");
        $('#nameproveedor').attr('hidden', true);
        $("#cuando-trae").val("");
        $('#btn-pagar').text('Pagar');
        turnoValidoEnFormulario = false;

        document.querySelectorAll('input.counter-input').forEach(input => {
            input.value = '';
        });
        localStorage.removeItem('turnoSeleccionado');
        localStorage.removeItem('cantidades_sku');
        localStorage.removeItem('filtros_turnero');
        turnoSeleccionado = null;
        calendar.changeView('dayGridMonth');
    }
    function mensajes(tipo, mensaje) {
        const $div = $('#mensaje');
        const modalVisible = $('#calendarModal').hasClass('show');

        if (modalVisible) {
        let $modalMsg = $('#calendarModal .modal-body .alert-mensaje-modal');

        if (!$modalMsg.length) {
            $('#calendarModal .modal-body').prepend('<div class="alert alert-mensaje-modal" style="display:none;"></div>');
            $modalMsg = $('#calendarModal .modal-body .alert-mensaje-modal');
        }

        $modalMsg
            .removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert alert-' + tipo)
            .html(mensaje)
            .fadeIn();

        setTimeout(() => {
            $modalMsg.fadeOut();
        }, 5000);

        return;
    }

        $div
            .removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert alert-' + tipo)
            .html(mensaje)
            .fadeIn();

        setTimeout(() => {
            $div.fadeOut();
        }, 5000);
    }
        function camposObligatorios() {
         $('#TipoSolicitud, #TipoEntrega, #Tipo, #cantidaduni, #correoElectronico2, #celular2')
        .removeClass('is-invalid');

        $('input[name="usaSerie"], input[name="quientrae"]').closest('.form-check').removeClass('border border-danger');

        if ($('#TipoSolicitud').val() === '-1') $('#TipoSolicitud').addClass('is-invalid');
        if ($('#TipoEntrega').val() === '-1') $('#TipoEntrega').addClass('is-invalid');
        if ($('#Tipo').val() === '-1') $('#Tipo').addClass('is-invalid');
        if (!$('#cantidaduni').val() || parseInt($('#cantidaduni').val()) <= 0) $('#cantidaduni').addClass('is-invalid');
        if (!$('#correoElectronico2').val().trim()) $('#correoElectronico2').addClass('is-invalid');
        if (!$('#celular2').val().trim()) $('#celular2').addClass('is-invalid');

        if (!$('input[name="usaSerie"]:checked').length) {
            $('input[name="usaSerie"]').closest('.form-check').addClass('border border-danger');
        }
        if (!$('input[name="quientrae"]:checked').length) {
            $('input[name="quientrae"]').closest('.form-check').addClass('border border-danger');
        }

        const quienTrae = $('input[name="quientrae"]:checked').val();
        const nombreProveedor = $('#nameproveedor input').val().trim();

        if (quienTrae === '0' && !nombreProveedor) {
            $('#nameproveedor input').addClass('is-invalid');
        } else {
            $('#nameproveedor input').removeClass('is-invalid');
        }
    }

        function camposObligatoriosValidos() {
            const tipoSolicitud = document.getElementById('TipoSolicitud')?.value ?? '-1';
            const tipoEntrega = document.getElementById('TipoEntrega')?.value ?? '-1';
            const tipo = document.getElementById('Tipo')?.value ?? '-1';
            const cantidaduni = document.getElementById('cantidaduni')?.value ?? '';
            const usaSerie = document.querySelector('input[name="usaSerie"]:checked');
            const correo = document.getElementById('correoElectronico2')?.value.trim() ?? '';
            const celular = document.getElementById('celular2')?.value.trim() ?? '';
            const quienTrae = document.querySelector('input[name="quientrae"]:checked');
            const nombreProveedor = document.querySelector('#nameproveedor input')?.value.trim() ?? '';

            const proveedorValido = !quienTrae || quienTrae.value !== '0' || (quienTrae.value === '0' && nombreProveedor !== '');

            return (
                tipoSolicitud !== '-1' &&
                tipoEntrega !== '-1' &&
                tipo !== '-1' &&
                cantidaduni &&
                parseInt(cantidaduni) > 0 &&
                usaSerie &&
                correo &&
                celular &&
                quienTrae &&
                proveedorValido
            );
        }

     function guardarFiltrosEnStorage() {
        const filtros = {
            producto: $('#productoSku').val(),
            sku: $('#sku').val(),
            tipoSolicitud: $('#TipoSolicitud').val(),
            tipoEntrega: $('#TipoEntrega').val(),
            tipo: $('#Tipo').val(),
            cantidaduni: $('#cantidaduni').val(),
            usaSerie: $('input[name="usaSerie"]:checked').val(),
            correo: $('#correoElectronico2').val(),
            celular: $('#celular2').val(),
            quienTrae: $('input[name="quientrae"]:checked').val()
        };
        localStorage.setItem('filtros_turnero', JSON.stringify(filtros));
    }

    function restaurarFiltrosDesdeStorage() {
        const filtros = JSON.parse(localStorage.getItem('filtros_turnero'));
        if (!filtros) return;

        $('#productoSku').val(filtros.producto || '');
        $('#sku').val(filtros.sku || '');
        $('#TipoSolicitud').val(filtros.tipoSolicitud || '-1');
        $('#TipoEntrega').val(filtros.tipoEntrega || '-1');
        $('#Tipo').val(filtros.tipo || '-1');
        $('#cantidaduni').val(filtros.cantidaduni || '');

        if (filtros.usaSerie !== undefined) {
            $(`input[name="usaSerie"][value="${filtros.usaSerie}"]`).prop('checked', true);
        }

        $('#correoElectronico2').val(filtros.correo || '');
        $('#celular2').val(filtros.celular || '');

        if (filtros.quienTrae !== undefined) {
            $(`input[name="quientrae"][value="${filtros.quienTrae}"]`).prop('checked', true);
        }
        toggleCalendarioPorTipoEntrega();
    }
restaurarFiltrosDesdeStorage();
    $(document).on("click", "#btnConsulta", function() {
        guardarFiltrosEnStorage();
        let contadores = $("#hiddenContadores").val();
        let producto = $("#productoSku").val();
        let sku = $("#sku").val();
        const dataToSend = {
            contadores: contadores,
            descripcion_material: producto,
            sku: sku,
            tipo_entrega: $('#TipoEntrega').val(),
            'X-CSRF-TOKEN': window.csrfToken
        };
        // $("#loading").addClass("show");
        $.ajax({
            url: window.getTablaTurnosUrl,
            type: "GET",
            data: dataToSend,
            success: function(response) {
                $("#divListado").html(response);
                toggleCalendarioPorTipoEntrega();
                restaurarCantidadesDesdeStorage();
            },
            error: function() {
                console.log("Hubo un error en la consulta.");
            },
            complete: function() {
                // $("#loading").removeClass("show");
            }
        });
    });

    $(document).on("click", "#btnConsultaRetiro", function() {
        guardarFiltrosEnStorage();
        let contadores = $("#hiddenContadores").val();
        let producto = $("#productoSku").val();
        let sku = $("#sku").val();
        const dataToSend = {
            contadores: contadores,
            descripcion_material: producto,
            sku: sku,
            'X-CSRF-TOKEN': window.csrfToken
        };
        // $("#loading").addClass("show");
        $.ajax({
            url: urlPaginadorRetiro,
            type: "GET",
            data: dataToSend,
            success: function(response) {
                $("#divListado").html(response);
                toggleCalendarioPorTipoEntrega();
                restaurarCantidadesDesdeStorage();
            },
            error: function() {
                console.log("Hubo un error en la consulta.");
            },
            complete: function() {
                // $("#loading").removeClass("show");
            }
        });
    });

    $(document).on("click", "#btnLimpiar", function() {
        $("#productoSku").val("");
        $("#sku").val("");
        const filtros = JSON.parse(localStorage.getItem('filtros_turnero')) || {};
        delete filtros.producto;
        delete filtros.sku;
        localStorage.setItem('filtros_turnero', JSON.stringify(filtros));
        $("#btnConsulta").click();
        toggleCalendarioPorTipoEntrega();
    });

    $(document).on("click", "#btnLimpiarRetiro", function() {
        $("#productoSku").val("");
        $("#sku").val("");
        const filtros = JSON.parse(localStorage.getItem('filtros_turnero')) || {};
        delete filtros.producto;
        delete filtros.sku;
        localStorage.setItem('filtros_turnero', JSON.stringify(filtros));
        $("#btnConsultaRetiro").click();
        toggleCalendarioPorTipoEntrega();
    });
    toggleProveedorInput();
    $('input[name="quientrae"]').change(function () {
        toggleProveedorInput();
    });
    function toggleProveedorInput() {
        const valorSeleccionado = $('input[name="quientrae"]:checked').val();
        if (valorSeleccionado === "0") {
            $('#nameproveedor').removeAttr('hidden');
        } else {
            $('#nameproveedor').attr('hidden', true);
            $('#nameproveedor input').val('');
        }
    }
    $("#btn-cancelar").click(function(e) {
        e.preventDefault();

        $("#productoSku").val("");
        $("#sku").val("");
        $("#TipoSolicitud").val("-1");
        $("#TipoEntrega").val("-1");
        $("#Tipo").val("-1");
        $("#cantidaduni").val("");
        $("input[name='usaSerie']").prop("checked", false);
        $("input[name='quientrae']").prop("checked", false);


        ['filtros_turnero', 'vista_calendar', 'turnoSeleccionado', 'cantidades_sku'].forEach(key => localStorage.removeItem(key));

        calendar.changeView('dayGridMonth');
        calendar.refetchEvents();

        turnoSeleccionado = null;
        if (ultimaCeldaSeleccionada) {
            ultimaCeldaSeleccionada.classList.remove('fc-slot-selected');
            ultimaCeldaSeleccionada = null;
        }

        window.location.href = window.urlHome;
    });


    $(document).on('click', '#paginador_retiro a', function(event) {
        event.preventDefault();
        let producto = $("#productoSku").val();
        let sku = $("#sku").val();
        let contadores = $("#hiddenContadores").val();
        const dataToSend = {
            contadores: contadores,
            descripcion_material: producto,
            sku: sku,
            _token: '{{ csrf_token() }}'
        };
        let pageUrl = $(this).data('url');
        let pageNumber = new URL(pageUrl).searchParams.get('page');

        let fullUrl = urlPaginadorRetiro + '/' + pageNumber;
        $("#loading").addClass("show");

        $.ajax({
            url: fullUrl,
            type: 'GET',
            data: dataToSend,
            success: function(response) {
                $('#divListado').html(response);
                inicializarControlesDeCantidad();
                // restaurarCantidadesRetiroDesdeStorage();
            },
            error: function(xhr, status, error) {
                console.error("Error en la paginación:", error);
            },
            complete: function() {
                $("#loading").remove("show");
            }
        });
    });

    $(document).on('click', '#paginador a', function(event) {
        event.preventDefault();
        guardarFiltrosEnStorage();
        let producto = $("#productoSku").val();
        let sku = $("#sku").val();
        let contadores = $("#hiddenContadores").val();
        const dataToSend = {
            contadores: contadores,
            descripcion_material: producto,
            sku: sku,
            'X-CSRF-TOKEN': window.csrfToken
        };
        let pageUrl = $(this).data('url');
        let pageNumber = new URL(pageUrl).searchParams.get('page');

        // let urlPaginador = '{{ url("/fulfillment/turnos-tabla") }}';
        let fullUrl = urlPaginador + '/' + pageNumber;
        $("#loading").addClass("show");

        $.ajax({
            url: fullUrl,
            type: 'GET',
            data: dataToSend,
            success: function(response) {
            $('#divListado').html(response);
            restaurarCantidadesDesdeStorage();

            toggleCalendarioPorTipoEntrega();

            setTimeout(() => {
                calendar.updateSize();
            }, 100);

            const turnoGuardado = localStorage.getItem('turnoSeleccionado');
            const vistaGuardada = localStorage.getItem('vista_calendar');
            if (turnoGuardado && camposObligatoriosValidos()) {
                const turno = JSON.parse(turnoGuardado);
                const eventoPropio = calendar.getEvents().find(e =>
                    e.classNames.includes('turno-propio') &&
                    e.startStr === turno.start
                );
                turnoSeleccionado = { ...turno, esPropio: !!eventoPropio };

                const fechaTurno = new Date(turno.start);

                setTimeout(() => {
                    if (turno.esPropio) {
                        calendar.changeView('timeGridDay', fechaTurno);
                    } else if (vistaGuardada) {
                        calendar.changeView(vistaGuardada, fechaTurno);
                    } else {
                        calendar.gotoDate(fechaTurno);
                    }
                    setTimeout(() => {
                        marcarTurnoSeleccionadoSiExiste();
                    }, 100);
                }, 50);
            } else if (!turnoGuardado) {
                calendar.changeView('dayGridMonth');
            }
        },
            error: function(xhr, status, error) {
                console.error("Error en la paginación:", error);
            },
            complete: function() {
                $("#loading").removeClass("show");
            }
        });
    });

    let turnoSeleccionado = null;
    let ultimaCeldaSeleccionada = null;


    function limpiarSeleccionVisual() {
        if (ultimaCeldaSeleccionada) {
            ultimaCeldaSeleccionada.classList.remove('fc-slot-selected');
            ultimaCeldaSeleccionada = null;
        }
    }

    function marcarSeleccionVisual(celda) {
        limpiarSeleccionVisual();
        celda.classList.add('fc-slot-selected');
        ultimaCeldaSeleccionada = celda;
    }
    const calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        eventDidMount: function(info) {
        info.el.setAttribute('data-start', info.event.startStr);

        if (info.event.classNames.includes('turno-propio')) {
            info.el.setAttribute('title', 'Ver turno asignado');

           if (calendar.view.type === 'timeGridDay') {
            const btnEliminar = document.createElement('button');
            btnEliminar.setAttribute('type', 'button');
            btnEliminar.setAttribute('title', 'Cancelar turno');
            btnEliminar.className = 'btn btn-gris btn-xs delete-btn';
            btnEliminar.innerHTML = '<i class="bi bi-x-circle-fill" style="color:#dc3545; font-size:17px;"></i>';

            btnEliminar.addEventListener('click', function(e) {
                e.stopPropagation();

                turnoIdSeleccionado = info.event.extendedProps.id;

                document.getElementById('mensajeTurnoExitoCancelacion').innerText = '¿Estás seguro que querés cancelar este turno?';

                // Mostrar el modal de confirmación
                const modal = new bootstrap.Modal(document.getElementById('turnocanceladoModal'), {
                    backdrop: 'static',
                    keyboard: false
                });
                modal.show();
            });

            info.el.style.position = 'relative';
            info.el.appendChild(btnEliminar);
        }
            if (
            turnoSeleccionado &&
            turnoSeleccionado.esPropio &&
            info.event.startStr === turnoSeleccionado.start
            ) {
            info.el.classList.add('evento-seleccionado');
            }
        }
        },
        dayCellDidMount: function(info) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const cellDate = new Date(info.date);
        cellDate.setHours(0, 0, 0, 0);

        const isPast = cellDate < today;
        const dayOfWeek = cellDate.getDay(); // 0 = domingo, 6 = sábado

        if (isPast || dayOfWeek === 0 || dayOfWeek === 6) {
            info.el.style.backgroundColor = '#e9ecef';
            info.el.style.pointerEvents = 'none';
            info.el.style.cursor = 'not-allowed';
        }
    },
        locale: 'es',
        initialView: 'dayGridMonth',
        selectable: true,
        unselectAuto: false,
        editable: false,
        nowIndicator: true,
        selectMirror: false,
        longPressDelay: 999999,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridDay'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día',
            list: 'Lista'
        },
        allDayText: 'Todo el día',

        events: function (fetchInfo, successCallback, failureCallback) {
            fetch(la_url +'/fulfillment/turnos-ocupados')
                .then(response => response.json())
                .then(data => {
                    // console.log(data);
                    const eventosFinales = [];
                    const ocupadosPorDia = {};

                    data.forEach(evento => {
                        const dia = evento.start.split('T')[0];
                        if (!ocupadosPorDia[dia]) ocupadosPorDia[dia] = [];
                        ocupadosPorDia[dia].push(evento);
                    });

                    const start = new Date(fetchInfo.startStr);
                    const end = new Date(fetchInfo.endStr);

                    for (let d = new Date(start); d < end; d.setDate(d.getDate() + 1)) {
                        const diaStr = d.toISOString().split('T')[0];
                        const diaSemana = d.getDay();
                        const ocupados = ocupadosPorDia[diaStr] || [];

                        const hoy = new Date();
                        hoy.setHours(0, 0, 0, 0);
                        const fechaActual = new Date(d);
                        fechaActual.setHours(0, 0, 0, 0);

                        if (fechaActual < hoy) {
                            eventosFinales.push({
                                start: diaStr,
                                end: diaStr,
                                display: 'background',
                                allDay: true,
                                classNames: ['fc-dia-pasado']
                            });
                            continue;
                        }

                        if (diaSemana === 0 || diaSemana === 6) {
                            continue;
                        }

                        const bloques = [];
                        for (let i = 0; i < 7; i++) {
                            const startMinutos = 10 * 60 + i * 45;
                            const startBloque = new Date(d);
                            startBloque.setHours(Math.floor(startMinutos / 60), startMinutos % 60, 0, 0);
                            const endBloque = new Date(startBloque.getTime() + 45 * 60000);

                            const eventoEncontrado = ocupados.find(ev => {
                                return new Date(ev.start).getTime() === startBloque.getTime();
                            });

                            if (eventoEncontrado) {
                                const esMio = String(eventoEncontrado.nrocliente) === String(nroClienteActual);
                                    if (esMio) {
                                    const tipoSolicitud = parseInt(eventoEncontrado.tipo_solicitud);
                                    const tituloTurno = tipoSolicitud === 1 ? 'Retiro' : 'Entrega';
                                    eventosFinales.push({
                                        title: tituloTurno,
                                        start: startBloque.toISOString(),
                                        end: endBloque.toISOString(),
                                        backgroundColor: '#bee3f8',
                                        borderColor: '#2b6cb0',
                                        textColor: '#000',
                                        classNames: ['turno-propio'],
                                        extendedProps: {
                                            id: eventoEncontrado.id_turno,
                                            tipo_solicitud: eventoEncontrado.tipo_solicitud,
                                            datosTurno: {
                                                tipo_solicitud: eventoEncontrado.tipo_solicitud,
                                                tipo_entrega: eventoEncontrado.tipo_entrega,
                                                tipo_recipiente: eventoEncontrado.tipo_recipiente,
                                                cantidad: eventoEncontrado.cantidad,
                                                usa_serie: eventoEncontrado.usa_serie,
                                                email: eventoEncontrado.email,
                                                celular: eventoEncontrado.celular,
                                                quien_trae: eventoEncontrado.trae_mercaderia,
                                                nombre_servicio: eventoEncontrado.nombre_servicio,
                                                productos: []
                                            }
                                        }
                                    });
                                } else {
                                    eventosFinales.push({
                                        start: startBloque.toISOString(),
                                        end: endBloque.toISOString(),
                                        display: 'background',
                                        backgroundColor: '#f28b8e',
                                        classNames: ['turno-ajeno']
                                    });
                                }

                                bloques.push(true);
                            } else {
                                eventosFinales.push({
                                    start: startBloque.toISOString(),
                                    end: endBloque.toISOString(),
                                    backgroundColor: '#a8dfb0',
                                    display: 'background',
                                    allDay: false
                                });

                                bloques.push(false);
                            }
                        }

                        // Fondo para el día completo en vista mensual
                        if (calendar.view.type === 'dayGridMonth') {
                            eventosFinales.push({
                                start: diaStr,
                                end: diaStr,
                                backgroundColor: bloques.every(b => b) ? '#f28b8e' : '#a8dfb0',
                                display: 'background',
                                allDay: true
                            });
                        }
                    }

                    successCallback(eventosFinales);
                })
                .catch(error => {
                    console.error('Error cargando turnos:', error);
                    failureCallback(error);
                });
        },

        eventClick: function(info){
            const evento = info.event;
            const elEvento = info.el;
            turnoValidoEnFormulario = true;
             if (elEvento.classList.contains('evento-seleccionado')) {
                return;
            }
                    document.querySelectorAll('.fc-event.evento-seleccionado').forEach(el => {
                el.classList.remove('evento-seleccionado');
            });
            if (evento.classNames.includes('turno-propio')){
                calendar.changeView('timeGridDay', evento.startStr);
                const datosTurno = evento.extendedProps.datosTurno;
                const tipoSolicitudActual = document.getElementById('TipoSolicitud')?.value;
                const tipoSolicitudTurno = String(datosTurno.tipo_solicitud);
                if (tipoSolicitudActual !== tipoSolicitudTurno) {
                    const tipoTexto = tipoSolicitudTurno === '1' ? 'retiro' : 'entrega';
                    mensajes('warning', `No podés editar un turno ${tipoTexto} desde esta vista.`);
                    return;
                }
                if (tipoSolicitudTurno === '1') {
                    $('#btn-pagar').text('Confirmar');
                }
                 elEvento.classList.add('evento-seleccionado');

                completarFormularioDesdeTurno(datosTurno);

                const fechaTurno = new Date(evento.startStr);
                const fechaFormateada = fechaTurno.toLocaleString('es-AR', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).replace(',', ' -');

                $('#cuando-trae').val(fechaFormateada);

                const modal = bootstrap.Modal.getInstance(document.getElementById('calendarModal'));
                modal.hide();

                 limpiarSeleccionVisual();

                turnoSeleccionado = {
                    id: evento.extendedProps.id,
                    start: evento.startStr,
                    end: evento.endStr,
                    esPropio: true,
                    tipo_solicitud: datosTurno.tipo_solicitud
                };
                localStorage.setItem('turnoSeleccionado', JSON.stringify(turnoSeleccionado));

                const turnoId = evento.extendedProps.id;
                
                fetch(la_url +`/fulfillment/productos-turno/${turnoId}`)
                .then(res => res.json())
                .then(data => {
                    // console.log(data);
                    const cantidades = {};
                    data.forEach(p => {
                        cantidades[p.sku] = p.cantidad;
                    });

                    
                    document.querySelectorAll('input.counter-input').forEach(input => {
                        input.value = 0;
                    });
                    Object.entries(cantidades).forEach(([sku, cantidad]) => {
                        const input = document.querySelector(`input.counter-input[data-sku="${sku}"]`);
                        if (input) {
                            input.value = cantidad;
                        } else {
                            console.warn(`No se encontró input para SKU: ${sku}`);
                        }
                    });
                    if (tipoSolicitudTurno === '1') {
                        localStorage.setItem('cantidades_sku_retiro', JSON.stringify(cantidades));
                    } else {
                        localStorage.setItem('cantidades_sku', JSON.stringify(cantidades));
                    }
                })
                .catch(error => {
                    console.error('Error al obtener productos del turno:', error);
                });
            }else{
                 if (turnoSeleccionado?.esPropio) {
                    limpiarFormulario();
                    $('#btn-pagar').text('Pagar');
                }
            }
        },

        selectAllow: function(selectInfo) {
            const ahora = new Date();
            const inicioSeleccion = new Date(selectInfo.start);
            if (inicioSeleccion  < ahora) {
                // mensajes('warning', 'No podés reservar un turno en una fecha que ya pasó.');
                return false;
            }
            const tipoSolicitud = document.getElementById('TipoSolicitud')?.value;
            const tipoEntrega = document.getElementById('TipoEntrega')?.value;
            const correo = document.getElementById('correoElectronico2')?.value.trim();
            const celular = document.getElementById('celular2')?.value.trim();
            const quienTrae = document.querySelector('input[name="quientrae"]:checked');

            let camposValidos =
                tipoSolicitud !== '-1' &&
                tipoEntrega !== '-1' &&
                correo &&
                celular &&
                quienTrae;

            if (tipoSolicitud !== '1') {
                const tipo = document.getElementById('Tipo')?.value;
                const cantidaduni = document.getElementById('cantidaduni')?.value;
                const usaSerie = document.querySelector('input[name="usaSerie"]:checked');

                camposValidos =
                    camposValidos &&
                    tipo !== '-1' &&
                    cantidaduni &&
                    parseInt(cantidaduni) > 0 &&
                    usaSerie;
            }

            if (!camposValidos) {
                camposObligatorios();
                mensajes('warning', 'Completá todos los campos obligatorios antes de seleccionar un turno.');
                return false;
            }

            if (selectInfo.allDay) return false;

            const dia = selectInfo.start.getDay();
            if (dia === 0 || dia === 6) return false;

            
            const eventos = calendar.getEvents();

            const yaTieneTurnoMismoTipo = eventos.some(event => {
                // console.log("evento propio", event.extendedProps);
            if (
                event.classNames.includes('turno-propio') &&
                event.extendedProps?.tipo_solicitud == tipoSolicitud
            ) {
                const fechaEvento = new Date(event.start);
                return (
                    fechaEvento.getFullYear() === fechaSeleccion.getFullYear() &&
                    fechaEvento.getMonth() === fechaSeleccion.getMonth() &&
                    fechaEvento.getDate() === fechaSeleccion.getDate()
                );
            }
            return false;
        });

        if (yaTieneTurnoMismoTipo) {
            mensajes('warning', `Ya tenés un turno entrega/retiro para este día.`);
            if (turnoSeleccionado?.esPropio) {
                limpiarFormulario();
            }
            document.querySelectorAll('.fc-event.turno-propio.evento-seleccionado').forEach(el =>
                el.classList.remove('evento-seleccionado')
            );
            return false;
        }

            const esOcupado = eventos.some(event =>
                event.display === 'background' &&
                !event.allDay &&
                event.backgroundColor === '#f28b8e' &&
                event.start.getTime() === selectInfo.start.getTime()
            );

            return !esOcupado;
        },

        select: function(info) {
            if (!info.allDay) {
                const duracion = (info.end.getTime() - info.start.getTime()) / 60000;
                if (duracion !== 45) return;

                const tipoSolicitud = document.getElementById('TipoSolicitud')?.value ?? '-1';
                const tipoEntrega = document.getElementById('TipoEntrega')?.value ?? '-1';
                const correo = document.getElementById('correoElectronico2')?.value.trim() ?? '';
                const celular = document.getElementById('celular2')?.value.trim() ?? '';
                const quienTrae = document.querySelector('input[name="quientrae"]:checked');

                let camposValidos =
                    tipoSolicitud !== '-1' &&
                    tipoEntrega !== '-1' &&
                    correo &&
                    celular &&
                    quienTrae;

                if (tipoSolicitud !== '1') {
                    const tipo = document.getElementById('Tipo')?.value ?? '-1';
                    const cantidaduni = document.getElementById('cantidaduni')?.value ?? '';
                    const usaSerie = document.querySelector('input[name="usaSerie"]:checked');

                    camposValidos =
                        camposValidos &&
                        tipo !== '-1' &&
                        cantidaduni &&
                        parseInt(cantidaduni) > 0 &&
                        usaSerie;
                }

                if (!camposValidos) {
                    calendar.unselect();
                    mensajes('warning', 'Completá todos los campos obligatorios antes de seleccionar un turno.');
                    return;
                }

                if (turnoSeleccionado) {
                    document.querySelectorAll('.fc-event.turno-propio.evento-seleccionado').forEach(el => {
                        el.classList.remove('evento-seleccionado');
                    });
                    if (turnoSeleccionado?.esPropio) {
                        limpiarFormulario();
                    }
                }

                const eventos = calendar.getEvents();
                const esOcupado = eventos.some(event =>
                    event.display === 'background' &&
                    event.allDay === false &&
                    event.backgroundColor === '#f28b8e' &&
                    event.start.getTime() === info.start.getTime()
                );

                if (esOcupado) {
                    calendar.unselect();
                    return;
                }

                turnoSeleccionado = {
                    start: info.startStr,
                    end: info.endStr
                };

                const fechaTurno = new Date(info.start);
                const fechaFormateada = fechaTurno.toLocaleString('es-AR', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).replace(',', ' -');

                $('#cuando-trae').val(fechaFormateada);

                const modal = bootstrap.Modal.getInstance(document.getElementById('calendarModal'));
                if (modal) modal.hide();

                localStorage.setItem('turnoSeleccionado', JSON.stringify(turnoSeleccionado));
                limpiarSeleccionVisual();
                marcarSeleccionVisual(info.jsEvent.target);
            }
        },



        unselectAuto: false,

        dateClick: function (info) {
            const ahora = new Date();

            const fechaClick = new Date(info.date);

            const hoySinHora = new Date(ahora.getFullYear(), ahora.getMonth(), ahora.getDate());
            const fechaSinHora = new Date(fechaClick.getFullYear(), fechaClick.getMonth(), fechaClick.getDate());

            if (fechaSinHora < hoySinHora) {
                mensajes('warning', 'No podés reservar un turno en una fecha que ya pasó.');
                return;
            }
                if (calendar.view.type === 'dayGridMonth') {
                    calendar.changeView('timeGridDay', info.dateStr);
                }
            },

        datesSet: function () {
            localStorage.setItem('vista_calendar', calendar.view.type);
            calendar.refetchEvents();

            setTimeout(() => {
                if (!turnoSeleccionado) {
                    const savedTurno = localStorage.getItem('turnoSeleccionado');
                    if (savedTurno && camposObligatoriosValidos()) {
                        turnoSeleccionado = JSON.parse(savedTurno);
                    } else {
                        localStorage.removeItem('turnoSeleccionado');
                        // calendar.changeView('dayGridMonth');
                    }
                }
                if (turnoSeleccionado && calendar.view.type === 'timeGridDay') {
                    const start = new Date(turnoSeleccionado.start);
                    const currentDate = calendar.view.currentStart;

                    const isSameDay = start.getFullYear() === currentDate.getFullYear() &&
                        start.getMonth() === currentDate.getMonth() &&
                        start.getDate() === currentDate.getDate();

                    if (!isSameDay) {
                        limpiarSeleccionVisual();
                        return;
                    }

                    const eventos = calendar.getEvents();
                    eventos.forEach(evento => {
                        if (
                            evento.classNames.includes('turno-propio') &&
                            new Date(evento.start).getTime() === start.getTime()
                        ) {
                            const elEvento = document.querySelector(`.fc-event[data-start="${evento.startStr}"]`);
                            if (elEvento) {
                                elEvento.classList.add('evento-seleccionado');
                            }
                        }
                    });


                    const slots = document.querySelectorAll('.fc-timegrid-slot');

                    slots.forEach(slot => {
                        const horaSlot = slot.getAttribute('data-time');
                        if (!horaSlot || slot.classList.contains('fc-slot-selected')) return;

                        const [h, m] = horaSlot.split(':');
                        const slotDate = new Date(calendar.view.currentStart);
                        slotDate.setHours(h, m, 0, 0);

                        if (slotDate.getTime() === start.getTime()) {
                                const eventoPropio = eventos.find(ev =>
                                ev.classNames.includes('turno-propio') &&
                                new Date(ev.start).getTime() === slotDate.getTime()
                            );

                            if (!eventoPropio && !turnoSeleccionado.esPropio) {
                                marcarSeleccionVisual(slot);
                            }
                        }
                    });
                }
                // marcarTurnoSeleccionadoSiExiste();
            }, 100);
        },

        slotMinTime: '10:00:00',
        slotMaxTime: '15:00:00',
        slotDuration: '00:45:00',
        // hiddenDays: [0, 6]
    });

        const turnoGuardado = localStorage.getItem('turnoSeleccionado');
        const vistaGuardada = localStorage.getItem('vista_calendar');

        if (turnoGuardado && camposObligatoriosValidos()) {
            const turno = JSON.parse(turnoGuardado);
            turnoSeleccionado = turno;

            const eventoPropio = calendar.getEvents().find(e =>
                e.classNames.includes('turno-propio') &&
                e.startStr === turno.start
            );
            if (eventoPropio) {
                turnoSeleccionado.esPropio = true;
            }

            // calendar.gotoDate(new Date(turno.start));

            if (turno.esPropio) {
                calendar.changeView('timeGridDay', turno.start);
            } else if (vistaGuardada) {
                calendar.changeView(vistaGuardada, turno.start);
            }
        } else {
            localStorage.removeItem('turnoSeleccionado');
            calendar.changeView(vistaGuardada || 'dayGridMonth');
        }

        calendar.render();

        const btnConfirmarColecta = document.querySelector('#btn-confirmar-colecta');
        if (btnConfirmarColecta) {
        btnConfirmarColecta.addEventListener('click', function () {
            const tipoSolicitud = document.getElementById('TipoSolicitud').value;
            const tipoEntrega = document.getElementById('TipoEntrega').value;
            const tipo = document.getElementById('Tipo').value;
            const cantidaduni = document.getElementById('cantidaduni').value;
            const usaSerie = document.querySelector('input[name="usaSerie"]:checked')?.value;
            const correo = document.getElementById('correoElectronico2').value;
            const celular = document.getElementById('celular2').value;

            const camposIncompletos =
            tipoSolicitud === '-1' ||
            tipoEntrega === '-1' ||
            tipo === '-1' ||
            !cantidaduni || cantidaduni <= 0 ||
            typeof usaSerie === 'undefined' ||
            !correo.trim() ||
            !celular.trim();

            if (camposIncompletos) {
                camposObligatorios();
                mensajes('danger', '* Campo obligatorio');
                document.querySelector('#btn-confirmar-colecta').disabled = false;
                return;
            }

            const productos = [];
        //     const productos = [
        //     { sku: 'ABC123', cantidad: 5 },
        //     { sku: 'XYZ789', cantidad: 2 },
        //     { sku: 'PRD456', cantidad: 10 }
        // ];
            let cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};
            let hayAlMenosUnProductoConCantidad = false;

                for (const [sku, cantidad] of Object.entries(cantidades)) {
                    const cantidadInt = parseInt(cantidad);

                    if (cantidadInt > 0) {
                        hayAlMenosUnProductoConCantidad = true;
                        productos.push({ sku, cantidad: cantidadInt });
                    }
                }

                if (!hayAlMenosUnProductoConCantidad) {
                    mensajes('warning', 'Debés ingresar al menos una cantidad mayor a 0 para algún producto antes de confirmar.');
                    document.querySelector('#btn-confirmar-colecta').disabled = false;
                    return;
                }

                if (productos.length === 0) {
                    mensajes('warning', 'Debés ingresar al menos una cantidad para algún producto antes de confirmar.');
                    document.querySelector('#btn-confirmar-colecta').disabled = false;
                    return;
                }

                document.querySelector('#btn-confirmar-colecta').disabled = true;
                localStorage.removeItem('filtros_turnero');

                const formColecta = {
                    tipo_solicitud: tipoSolicitud,
                    tipo_entrega: tipoEntrega,
                    tipo: document.getElementById('Tipo').value,
                    cantidaduni: document.getElementById('cantidaduni').value,
                    usa_serie: document.querySelector('input[name="usaSerie"]:checked')?.value,
                    correo: document.getElementById('correoElectronico2').value,
                    celular: document.getElementById('celular2').value,
                };

                loading();
                fetch(window.urlGuardarEnvio, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    formColecta: formColecta,
                    productos: productos
                })
            })
            .then(async res => {
                const isJson = res.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await res.json().catch(() => ({})) : await res.text();
                    if (!res.ok) {
                        setTimeout(function(){
                            unloading("modalLoading");
                        },500)
                        let mensaje = 'No se pudo generar el Envio Colecta. Por favor, intentá nuevamente.';

                        if (typeof data === 'string') {
                            mensaje = data;
                        } else if (data?.message) {
                            mensaje = data.message;
                        }

                        if (mensaje.includes('domicilio tipo 3')) {
                            mensajes('danger', mensaje);
                        } else {
                            mensajes('danger', mensaje);
                        }

                        mensajes('danger', mensaje);
                        document.querySelector('#btn-confirmar-colecta').disabled = false;
                        return;
                    }
                if (data.success) {
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    mensajes('success', 'Envio Colecta generado correctamente.');
                    localStorage.removeItem('cantidades_sku');
                    $('#estadoEnvio').val('2');
                    $('#id_envios').val(data.id_envio);
                    // console.log('id envio: ', data.id_envio);
                    pagarColecta();
                    // window.location.href = window.location.href;
                } else {
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    console.error('Error al generar el Envio Colecta:', data.message || 'Sin mensaje');
                    mensajes('danger', 'No se pudo generar la Colecta. Por favor, intentá nuevamente.');
                }
            })
            .catch(err => {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                console.error('Excepción al generar el Envio Colecta:', err.message);
                mensajes('danger', '');
            });
        });
        }
        const btnPagarRetiro = document.querySelector('#btn-pagar');
         if (btnPagarRetiro){
            btnPagarRetiro.addEventListener('click', function () {
                const tipoSolicitud = document.getElementById('TipoSolicitud').value;
                const tipoEntrega = document.getElementById('TipoEntrega').value;
                const correo = document.getElementById('correoElectronico2').value;
                const celular = document.getElementById('celular2').value;
                const quienTrae = document.querySelector('input[name="quientrae"]:checked')?.value;
                const esTurnoPropio = turnoSeleccionado?.esPropio;

                const camposIncompletos =
                    tipoSolicitud === '-1' ||
                    tipoEntrega === '-1' ||
                    !correo.trim() ||
                    !celular.trim()||
                    typeof quienTrae === 'undefined';

                    if (camposIncompletos) {
                        camposObligatorios();
                        mensajes('danger', '* Campo obligatorio');
                        document.querySelector('#btn-pagar').disabled = false;
                        return;
                    }

                    const productos = [];

                    let cantidades = JSON.parse(localStorage.getItem('cantidades_sku_retiro')) || {};
                    let hayAlMenosUnProductoConCantidad = false;

                    for (const [sku, cantidad] of Object.entries(cantidades)) {
                    const cantidadInt = parseInt(cantidad);

                        if (cantidadInt > 0) {
                            hayAlMenosUnProductoConCantidad = true;
                            productos.push({ sku, cantidad: cantidadInt });
                        }
                    }

                    if (!hayAlMenosUnProductoConCantidad) {
                        mensajes('warning', 'Debés ingresar al menos una cantidad mayor a 0 para algún producto antes de pagar.');
                        document.querySelector('#btn-pagar').disabled = false;
                        return;
                    }
                    if (productos.length === 0) {
                        mensajes('warning', 'Debés ingresar al menos una cantidad para algún producto antes de pagar.');
                        document.querySelector('#btn-pagar').disabled = false;
                        return;
                    }

                    if (!turnoSeleccionado) {
                        mensajes('warning', 'Seleccioná cuando vas a retirar la mercadería.');
                        return;
                    }

                    const ahora = new Date();
                    const fechaSeleccionada = new Date(turnoSeleccionado.start);

                        if (fechaSeleccionada < ahora) {
                            const mensaje = esTurnoPropio
                                ? 'No podés editar un turno en una fecha que ya pasó.'
                                : 'No podés reservar un turno en una fecha que ya pasó.';

                            mensajes('danger', mensaje);
                            document.querySelector('#btn-pagar').disabled = false;
                            return;
                        }


                    document.querySelector('#btn-pagar').disabled = true;
                    const quienTraeValor = document.querySelector('input[name="quientrae"]:checked')?.value;
                    const nombreProveedor = quienTraeValor === '0' ? document.querySelector('#nameproveedor input').value.trim() : null;

                    if (quienTraeValor === '0' && (!nombreProveedor || nombreProveedor === '')) {
                        mensajes('danger', 'Debés ingresar el nombre del proveedor.');
                        document.querySelector('#nameproveedor input').classList.add('is-invalid');
                        document.querySelector('#btn-pagar').disabled = false;
                        return;
                    } else {
                        document.querySelector('#nameproveedor input').classList.remove('is-invalid');
                    }

                    localStorage.removeItem('cantidades_sku_retiro');
                    localStorage.removeItem('filtros_turnero');

                    const formRetiro = {
                        tipo_solicitud: document.getElementById('TipoSolicitud').value,
                        tipo_entrega: document.getElementById('TipoEntrega').value,
                        correo: document.getElementById('correoElectronico2').value,
                        celular: document.getElementById('celular2').value,
                        quien_trae: quienTraeValor,
                        nombre_proveedor: nombreProveedor
                    };

                    if (esTurnoPropio) {
                        const formEditRetiro = {
                            turno_id: turnoSeleccionado.id,
                            tipo_solicitud: tipoSolicitud,
                            tipo_entrega: tipoEntrega,
                            email: correo,
                            celular: celular,
                            quien_trae: quienTraeValor,
                            nombre_proveedor: nombreProveedor,
                            productos: productos
                        };

                        loading();
                        fetch(la_url +'/fulfillment/editar-turno-retiro', {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': window.csrfToken
                            },
                            body: JSON.stringify({
                                formedit: formEditRetiro,
                                productos: productos
                            })
                        })
                        .then(async res => {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            const isJson = res.headers.get('content-type')?.includes('application/json');
                            const data = isJson ? await res.json().catch(() => ({})) : {};

                            if (!res.ok) {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                                console.error('Error del backend:', data.message || 'Respuesta no válida del servidor');
                                mensajes('danger', data.message || 'No se pudo editar el turno.');
                                return;
                            }

                            if (data.success) {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                                mensajes('success', 'Turno editado correctamente.');

                                setTimeout(() => {
                                    window.location.href = window.location.href;
                                }, 2500);

                                localStorage.removeItem('turnoSeleccionado');
                                localStorage.removeItem('vista_calendar');
                            }else{
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                                mensajes('danger', 'Error al intentar editar el turno.');
                            }
                        })
                        .catch(error => {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            console.error('Error al ejecutar el fetch:', error);
                            mensajes('danger', 'Error inesperado. Intentá nuevamente.');
                        });

                        return;
                    }

                    loading();
                    fetch(window.urlGuardarTurno, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.csrfToken
                        },
                        body: JSON.stringify({
                            turno: turnoSeleccionado,
                            formRetiro: formRetiro,
                            productos: productos
                        })
                    })
                    .then(async res => {
                        setTimeout(function(){
                                unloading("modalLoading");
                        },500)
                        const isJson = res.headers.get('content-type')?.includes('application/json');
                        const data = isJson ? await res.json().catch(() => ({})) : await res.text();

                            if (!res.ok) {
                                let mensaje = 'No se pudo reservar el turno. Por favor, intentá nuevamente.';

                                if (typeof data === 'string') {
                                    mensaje = data;
                                } else if (data?.message) {
                                    mensaje = data.message;
                                }

                                mensajes('danger', mensaje);
                                document.querySelector('#btn-pagar').disabled = false;
                                return;
                            }
                        if (data.success) {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            // console.log('Turno guardado correctamente.');

                            localStorage.removeItem('turnoSeleccionado');
                            localStorage.removeItem('vista_calendar');
                        } else {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            console.error('Error al guardar turno:', data.message || 'Sin mensaje');
                            mensajes('danger', 'No se pudo reservar el turno. Por favor, intentá nuevamente.');
                        }
                    })
                    .catch(err => {
                        setTimeout(function(){
                                unloading("modalLoading");
                        },500)
                        console.error('Excepción al guardar turno:', err.message);
                        mensajes('danger', 'Hubo un error inesperado al guardar el turno. Por favor, intentá nuevamente en unos segundos.');
                    });

                    loading();
                    fetch(window.urlGuardarEnvioRetiro, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.csrfToken
                        },
                        body: JSON.stringify({
                            formRetiro: formRetiro,
                            productos: productos
                        })
                    })
                    .then(async res => {
                        setTimeout(function(){
                                unloading("modalLoading");
                        },500)
                        const isJson = res.headers.get('content-type')?.includes('application/json');
                        const data = isJson ? await res.json().catch(() => ({})) : await res.text();
                            if (!res.ok) {
                                setTimeout(function(){
                                    unloading("modalLoading");
                                },500)
                                let mensaje = 'No se pudo generar el Envio retiro en planta. Por favor, intentá nuevamente.';

                                if (typeof data === 'string') {
                                    mensaje = data;
                                } else if (data?.message) {
                                    mensaje = data.message;
                                }

                                mensajes('danger', mensaje);
                                document.querySelector('#btn-pagar').disabled = false;
                                return;
                            }
                        if (data.success) {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            mensajes('success', 'Envio retiro en planta generado correctamente.');
                            localStorage.removeItem('cantidades_sku');
                            $('#estadoEnvio').val('2');
                            $('#id_envios').val(data.id_envio);
                            // console.log('id envio: ', data.id_envio);
                            if (!esTurnoPropio) {
                                pagarRetiro();
                            }
                            // window.location.href = window.location.href;
                        } else {
                            setTimeout(function(){
                                unloading("modalLoading");
                            },500)
                            console.error('Error al generar el Envio retiro en planta:', data.message || 'Sin mensaje');
                            mensajes('danger', 'No se pudo genera la retiro en planta. Por favor, intentá nuevamente.');
                        }
                    })
                    .catch(err => {
                        setTimeout(function(){
                            unloading("modalLoading");
                        },500)
                        console.error('Excepción al generar el Envio retiro en planta', err.message);
                        mensajes('danger', '');
                    });
            });
         }
        const btnConfirmar = document.querySelector('#btn-confirmar');
        if (btnConfirmar) {
        btnConfirmar.addEventListener('click', function () {

        const tipoSolicitud = document.getElementById('TipoSolicitud').value;
        const tipoEntrega = document.getElementById('TipoEntrega').value;
        const tipo = document.getElementById('Tipo').value;
        const cantidaduni = document.getElementById('cantidaduni').value;
        const usaSerie = document.querySelector('input[name="usaSerie"]:checked')?.value;
        const correo = document.getElementById('correoElectronico2').value;
        const celular = document.getElementById('celular2').value;
        const quienTrae = document.querySelector('input[name="quientrae"]:checked')?.value;
        const esTurnoPropio = turnoSeleccionado?.esPropio;

       const camposIncompletos =
            tipoSolicitud === '-1' ||
            tipoEntrega === '-1' ||
            tipo === '-1' ||
            !cantidaduni || cantidaduni <= 0 ||
            typeof usaSerie === 'undefined' ||
            !correo.trim() ||
            !celular.trim() ||
            typeof quienTrae === 'undefined';

        if (camposIncompletos) {
            camposObligatorios();
            mensajes('danger', '* Campo obligatorio');
            document.querySelector('#btn-confirmar').disabled = false;
            return;
        }

        const productos = [];
        // const productos = [
        //     { sku: 'ABC123', cantidad: 5 },
        //     { sku: 'XYZ789', cantidad: 2 },
        //     { sku: 'PRD456', cantidad: 10 }
        // ];
                let cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};
                let hayAlMenosUnProductoConCantidad = false;
                // console.log("CANTIDADES:", cantidades);

                for (const [sku, cantidad] of Object.entries(cantidades)) {
                    const cantidadInt = parseInt(cantidad);

                    if (cantidadInt > 0) {
                        hayAlMenosUnProductoConCantidad = true;
                    }

                    if (esTurnoPropio || cantidadInt > 0) {
                        productos.push({ sku, cantidad: cantidadInt });
                    }
                }

                if (!hayAlMenosUnProductoConCantidad) {
                    mensajes('warning', 'Debés ingresar al menos una cantidad mayor a 0 para algún producto antes de confirmar.');
                    document.querySelector('#btn-confirmar').disabled = false;
                    return;
                }
                if (productos.length === 0) {
                    mensajes('warning', 'Debés ingresar al menos una cantidad para algún producto antes de confirmar.');
                    document.querySelector('#btn-confirmar').disabled = false;
                    return;
                }

        if (!turnoSeleccionado) {
            mensajes('warning', 'Seleccioná cuando vas a traer la mercadería.');
            return;
        }

        const ahora = new Date();
        const fechaSeleccionada = new Date(turnoSeleccionado.start);

        if (fechaSeleccionada < ahora) {
            const mensaje = esTurnoPropio
                ? 'No podés editar un turno en una fecha que ya pasó.'
                : 'No podés reservar un turno en una fecha que ya pasó.';

            mensajes('danger', mensaje);
            // console.log(mensaje);
            document.querySelector('#btn-confirmar').disabled = false;
            return;
        }
        
        document.querySelector('#btn-confirmar').disabled = true;
        const quienTraeValor = document.querySelector('input[name="quientrae"]:checked')?.value;
        const nombreProveedor = quienTraeValor === '0' ? document.querySelector('#nameproveedor input').value.trim() : null;

        if (quienTraeValor === '0' && (!nombreProveedor || nombreProveedor === '')) {
            mensajes('danger', 'Debés ingresar el nombre del proveedor.');
            document.querySelector('#nameproveedor input').classList.add('is-invalid');
            document.querySelector('#btn-confirmar').disabled = false;
            return;
        } else {
            document.querySelector('#nameproveedor input').classList.remove('is-invalid');
        }

        localStorage.removeItem('cantidades_sku');
        localStorage.removeItem('filtros_turnero');
        const form = {
            tipo_solicitud: document.getElementById('TipoSolicitud').value,
            tipo_entrega: document.getElementById('TipoEntrega').value,
            tipo: document.getElementById('Tipo').value,
            cantidaduni: document.getElementById('cantidaduni').value,
            usa_serie: document.querySelector('input[name="usaSerie"]:checked')?.value,
            correo: document.getElementById('correoElectronico2').value,
            celular: document.getElementById('celular2').value,
            quien_trae: quienTraeValor,
            nombre_proveedor: nombreProveedor
        };

        // console.log('DATA A ENVIAR', {
        //     turno: turnoSeleccionado,
        //     form: form,
        //     productos: productos
        // });
        if (esTurnoPropio) {
            const formedit = {
                turno_id: turnoSeleccionado.id,
                tipo_solicitud: tipoSolicitud,
                tipo_entrega: tipoEntrega,
                tipo_recipiente: tipo,
                cantidad: cantidaduni,
                serie: usaSerie,
                email: correo,
                celular: celular,
                quien_trae: quienTraeValor,
                nombre_proveedor: nombreProveedor,
                productos: productos
            };

        //             console.log('Enviando edición:', {
        //     formedit,
        //     productos
        // });

            loading();
            fetch(la_url +'/fulfillment/editar-turno', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    formedit: formedit,
                    productos: productos
                })
            })
            .then(async res => {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                const isJson = res.headers.get('content-type')?.includes('application/json');
                const data = isJson ? await res.json().catch(() => ({})) : {};

                if (!res.ok) {
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    console.error('Error del backend:', data.message || 'Respuesta no válida del servidor');
                    mensajes('danger', data.message || 'No se pudo editar el turno.');
                    return;
                }

                if (data.success) {
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    mensajes('success', 'Turno editado correctamente.');

                    setTimeout(() => {
                        window.location.href = window.location.href;
                    }, 2500);

                    localStorage.removeItem('turnoSeleccionado');
                    localStorage.removeItem('vista_calendar');
                }else{
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    mensajes('danger', 'Error al intentar editar el turno.');
                }
            })
            .catch(error => {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                console.error('Error al ejecutar el fetch:', error);
                mensajes('danger', 'Error inesperado. Intentá nuevamente.');
            });

            return;
        }

        loading();
        fetch(window.urlGuardarTurno, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({
                turno: turnoSeleccionado,
                form: form,
                productos: productos
            })
        })
        .then(async res => {
            setTimeout(function(){
                unloading("modalLoading");
            },500)
            const isJson = res.headers.get('content-type')?.includes('application/json');
            const data = isJson ? await res.json().catch(() => ({})) : await res.text();

                if (!res.ok) {
                    setTimeout(function(){
                        unloading("modalLoading");
                    },500)
                    let mensaje = 'No se pudo reservar el turno. Por favor, intentá nuevamente.';

                    if (typeof data === 'string') {
                        mensaje = data;
                    } else if (data?.message) {
                        mensaje = data.message;
                    }

                    mensajes('danger', mensaje);
                    document.querySelector('#btn-confirmar').disabled = false;
                    return;
                }
            if (data.success) {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                // console.log('Turno guardado correctamente.');
                const fechaInicio = new Date(turnoSeleccionado.start);
                const dia = String(fechaInicio.getDate()).padStart(2, '0');
                const mes = String(fechaInicio.getMonth() + 1).padStart(2, '0');
                const anio = fechaInicio.getFullYear();
                const hora = fechaInicio.getHours();
                const minutos = String(fechaInicio.getMinutes()).padStart(2, '0');

                const mensaje = `
                    ¡Recibimos tu solicitud!<br>
                    Te esperamos el <b>${dia}/${mes}/${anio}</b> a las <b>${hora}:${minutos}hs</b> en 
                    <b>(dirección de planta: JOSE A SALMUN FEIJOO 555, CIUDAD AUTONOMA BUENOS AIRES, CAPITAL FEDERAL, CP 1274).</b><br><br>
                `;

                document.getElementById('mensajeTurnoExito').innerHTML = mensaje;
                const modal = new bootstrap.Modal(document.getElementById('turnoExitoModal'));
                modal.show();
                $('#turnoExitoModal').on('hidden.bs.modal', function () {
                    window.location.href = window.location.href;
                });
                localStorage.removeItem('turnoSeleccionado');
                localStorage.removeItem('vista_calendar');
            } else {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                console.error('Error al guardar turno:', data.message || 'Sin mensaje');
                mensajes('danger', 'No se pudo reservar el turno. Por favor, intentá nuevamente.');
            }
        })
        .catch(err => {
            setTimeout(function(){
                unloading("modalLoading");
            },500)
            console.error('Excepción al guardar turno:', err.message);
            mensajes('danger', 'Hubo un error inesperado al guardar el turno. Por favor, intentá nuevamente en unos segundos.');
        });
        
    });
    }

        function restaurarCantidadesDesdeStorage() {
    const cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};

    Object.entries(cantidades).forEach(([sku, cantidad]) => {
        const input = document.querySelector(`input.counter-input[data-sku="${sku}"]`);
        if (input) {
            input.value = cantidad;
        } else {
            console.warn(`No se encontró input para SKU: ${sku}`);
        }
    });
}
    document.getElementById('confirmarCancelacionTurno').addEventListener('click', function () {
        if (!turnoIdSeleccionado) return;

        loading();
        fetch(la_url +`/fulfillment/cancelar-turno/${turnoIdSeleccionado}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': window.csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)

                const modal = bootstrap.Modal.getInstance(document.getElementById('turnocanceladoModal'));
                modal.hide();

                const calendarModal = bootstrap.Modal.getInstance(document.getElementById('calendarModal'));
                if (calendarModal) calendarModal.hide();

                if (turnoSeleccionado?.esPropio && turnoSeleccionado.id === turnoIdSeleccionado) {
                    limpiarFormulario();
                }
                calendar.refetchEvents();
                calendar.changeView('dayGridMonth');
                mensajes('success', 'Turno cancelado correctamente.');
                setTimeout(() => {
                        window.location.href = window.location.href;
                }, 2500);
            } else {
                setTimeout(function(){
                    unloading("modalLoading");
                },500)
                mensajes('danger', 'No se pudo cancelar el turno.');
            }
        })
        .catch(err => {
            setTimeout(function(){
                unloading("modalLoading");
            },500)
            console.error(err);
            mensajes('danger', 'Error inesperado al cancelar el turno.');
        })
        .finally(() => {
            turnoIdSeleccionado = null;
        });
    });

    
        $(document).on('input', '.counter-input', function () {
        const input = $(this);
        const sku = input.data('sku');
        const cantidad = input.val();

        let cantidades = JSON.parse(localStorage.getItem('cantidades_sku')) || {};
        cantidades[sku] = cantidad;
        localStorage.setItem('cantidades_sku', JSON.stringify(cantidades));
    });

    $('#cuando-trae').on('click', function () {
    const modal = new bootstrap.Modal(document.getElementById('calendarModal'));
    modal.show();

    setTimeout(() => {
        calendar.updateSize();
        calendar.render();
    }, 300);
});

const cantidadInput = document.getElementById('cantidaduni');

if (cantidadInput) {
    cantidadInput.addEventListener('input', function () {
        if (this.value < 0) {
            this.value = Math.abs(this.value);
        }
    });

    cantidadInput.addEventListener('keydown', function (e) {
        if (e.key === '-' || e.key === 'Subtract') {
            e.preventDefault();
        }
    });
}

function pagarColecta(){
if ($("#estadoEnvio").val() == "2") {
//   console.log('paso validacion pagar');
    $.ajax({
      url: la_url+"/mis-envios-post",
      type: "POST",
      data: {
        token: $("input[name='_token']").val(),
        id_envio: $("#id_envios").val(),
      },
      headers: {
        "x-csrf-token": $("input[name='_token']").val(),
      },
      success: function (res) {
        // console.log('pagar okey, hago submit');
        // console.log(res);
        $("#formPagar").submit();
      },
      error: function (res) {
        console.log("Error:", res);
      },
    });
  }  
}

function pagarRetiro(){
if ($("#estadoEnvio").val() == "2") {
//   console.log('paso validacion pagar');
    $.ajax({
      url: la_url+"/mis-envios-post",
      type: "POST",
      data: {
        token: $("input[name='_token']").val(),
        id_envio: $("#id_envios").val(),
      },
      headers: {
        "x-csrf-token": $("input[name='_token']").val(),
      },
      success: function (res) {
        // console.log('pagar okey, hago submit');
        // console.log(res);
        $("#formPagar").submit();
      },
      error: function (res) {
        console.log("Error:", res);
      },
    });
  }  
}

});
