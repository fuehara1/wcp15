@extends('mcr.menu_completo')
@section('contenido_pagina')
    <link rel="stylesheet" href="{{ asset('mcr/css/estilos-inputs.css') }}">
    <style>
        .form-group {
            margin-bottom: 15px;
            /* margin-top: 8px; */
        }

        /* .form-floating  {
                                    color: #191919;
                                } */
        /* .form-group.form-floating{
                                    margin: 0.5rem 0px;
                                    } */
        .form-group.form-floating .form-control:not(:placeholder-shown)+label,
        .form-group.form-floating .form-control.focused+label,
        .form-group.form-floating .form-control:focus+label,
        .form-group.form-floating .form-select:focus~label {
            background-image: none;
        }

        input+label {
            color: #49454f;
        }

        input:disabled {
            background-color: white !important;
            color: #a7a7a7;
        }

        input:disabled+label {
            color: #a7a7a7 !important;

        }

        input+label {
            /* color: #191919 !important; */
        }

        #image_captcha {
            width: 120px !important;
        }

        #div_captcha {
            text-align: left !important;
        }

        .contenedorContacto {
            width: 100% !important;
        }

        .txtArea {
            resize: none;
            overflow-y: hidden;
        }

        .datosTitulo {
            color: #49454F;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 20px;
        }

        .textoBaja {
            margin-top: 15px;
            color: #49454F;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: 20px;
        }

        .textoConsideraciones {
            color: #49454F;
            font-size: 18px;
            font-style: normal;
            font-weight: 600;
            line-height: 20px;
        }
    </style>

    <div class="container-fluid bg-correo-very-light-grey px-5">
        <div class="row g-0">
            <h3 class="fw-semibold my-4">Solicitud de baja</h3>
        </div>
        <div class="row align-items-start bg-white" style="min-height: 600px; margin-top: -5px;">
            <div class="col-md-6 col-12 pt-4 bg-white">
                <div class="row">
                    <h4 class="datosTitulo">Datos de la cuenta</h4>
                    <p class="textoBaja">La información que se muestra a continuación corresponde a la cuenta a la que se
                        dará de baja</p>
                </div>
                <div class="row datosBaja" style="margin-top: 15px">
                    <div class="mb-3">
                        <div class="form-group form-floating" id="fgnombre"> <input placeholder="Nro. de cliente"
                                {{ $esreadonly }} ayuda="Ingresa tu nombre" onfocus="sinError('nroCliente');"
                                onkeyup="sinError('nombre');" type="text" name="nombre" id="nroCliente"
                                class="form-control" value="{{ $nroCliente }}" maxlength="30" />
                            <label for="nroCliente" class="spReq">Nro. de cliente</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-group form-floating" id="fgnombre"> <input placeholder="Nombre y apellido / Razón social"
                                {{ $esreadonly }} ayuda="Ingresa tu nombre" onfocus="sinError('nombre');"
                                onkeyup="sinError('nombre');" type="text" name="nombre" id="nombre"
                                class="form-control" value="{{ $nombre }}" maxlength="30" /> <label for="nombre"
                                class="spReq">Nombre y apellido / Razón social</label> </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-group form-floating" id="fgemail"> <input placeholder="Usuario"
                                {{ $esreadonly }} ayuda="Email de contacto" onfocus="sinError('email');"
                                onkeyup="sinError('email');" type="text" name="email" id="email"
                                class="form-control" value="{{ $email }}" maxlength="190" /> <label for="email"
                                class="spReq">Usuario</label> </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-12 mt-4">
                <div class="p-4" style="margin-bottom: 30px; border-radius: 10px; background-color: #FAFAFA;">
                    <h4 class="textoConsideraciones">Algunas consideraciones sobre la baja de tu cuenta en MiCorreo:​</h4>
                    <ul class="textoBaja" style="text-align: justify; margin-top 40px;">
                        <li>Si tenés <strong>usuarios vinculados</strong> a tu cuenta, también se gestionará la baja de los mismos.​</li>
                        <li>Si tu usuario está <strong>asociado a SIE</strong> (perfil empresa), también generará la baja de
                            tu usuario en dicha plataforma.​</li>
                        <li>En caso de que tengas <strong>saldo en tu cuenta</strong>, iniciaremos un proceso administrativo
                            para resolverlo.</li>
                        <li>Si utilizás <strong>Fulfillment</strong> y tenés <strong>mercadería en depósitos</strong> de
                            Correo Argentino, deberás gestionar el retiro de los mismos siguiendo el proceso habitual.​</li>
                    </ul>
                    <div class="form-group" id="fgmensaje">
                        <div class="col-sm-12  d-flex" style="justify-content: space-between;">
                            @if ($esreadonly != '')
                                <button class="btn btn-correo-secondary me-2" style="width: 124px;padding: 0;height: 44px;"
                                    id="btnCaneclarBaja" onclick="cancelarBaja();">Cancelar</button>
                            @endif

                            <button class="btn btn-correo-primary" style="width: 124px;padding: 0;height: 44px;"
                                onclick="darDeBaja()">Dar
                                de baja</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="{{ url('/js/validate.js') }}"></script>

    <script>
    function darDeBaja() {
        confirm2(
            `<p style="text-align: center; margin-bottom: 0">
                Recuerda que <strong>al dar de baja tu cuenta la misma será eliminada</strong>.
                ¿Estás seguro que deseas <strong>dar de baja tu cuenta</strong>?
            </p>`,
            "solicitarBaja();", 
            null, 
            {
                lblTitle: 'Solicitud de baja',
                lblAceptar: 'Confirmar',
                lblCancelar: 'Cancelar'
            }
        );
    }

    function solicitarBaja() {
        loading();
        fetch("{{ route('baja.solicitar') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                setTimeout(()=>{
                    setTimeout(()=>{
                        unloading("modalLoading");
                    },400);
                    confirm2(
                    `<p style="text-align: center; margin-bottom: 0">
                        <strong>En breve te comunicaremos por email tu número de gestión</strong>. Una vez confirmada la baja de tu usuario, ya no será posible que recuperes el historial de tu cuenta.
                    </p>`,
                    null,
                    null,
                    {
                        lblTitle: "¡Recibimos tu solicitud!",
                        lblAceptar: "Aceptar",
                    }
                );
                $("#mensajeModalFooterGen .btn-correo-secondary").hide(); 
                }, 500);
            } else {
                setTimeout(() => {
                    setTimeout(()=>{
                        unloading("modalLoading");
                    },400);
                    confirm2(
                    `<p style="text-align: center;">
                        <strong>Ocurrió un error</strong> al procesar tu solicitud.<br>
                        Por favor, intenta nuevamente más tarde.
                    </p>`,
                    null,
                    {
                        lblTitle: "Error",
                        lblAceptar: "Cerrar"
                    }
                );
                }, 500)
            }
        })
        .catch(error => {
            console.error("Error en la solicitud de baja:", error);
            setTimeout(() => {
                setTimeout(()=>{
                    unloading("modalLoading");
                },400);
                confirm2(
                    `<p style="text-align: justify;">
                        <strong>No se pudo conectar con el servidor</strong>.<br>
                        Revisa tu conexión o intenta más tarde.
                    </p>`,
                    null,
                    {
                        lblTitle: "Error de conexión",
                        lblAceptar: "Cerrar"
                    }
                );
            }, 500)
        });
    }

    function cancelarBaja() {
        window.location.href = la_url + '/message-home';
    }

    </script>



    @if (Auth::check())
        @include('mcr.footer2')
    @else
        @include('mcr.footer')
    @endif
    @include('baja.modales.modal_baja', ['fade' => 'fade', 'size' => 'modal-md'])
@endsection