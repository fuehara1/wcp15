@extends('mcr.menu_completo')

@section('contenido_pagina')
    <style>
        .text-correo-semibold16 {
            font-family: "Gilroy-SemiBold";
            font-size: 16px;
        }
        .text-correo-regular13 {
            font-family: "Gilroy-Regular";
            font-size: 13px;
        }
        .card-title.text-correo-semibold {
            color: #191919;
            font-size: 18px;
        }

        .card-subtitle.text-body-secondary,
        .card-text {
            color: #49454F !important;

        }

        .card-subtitle.text-body-secondary {
            font-size: 14px;

        }

        .card-text {
            font-size: 13px;

        }
    </style>
    <div class="container-fluid bg-correo-white">
        <!-- row nombre usuario y saldo -->
        <div class="row">
            <div class="col-sm-6 p-4 mt-2 px-5 d-flex flex-column">
                <h3 class="text-correo-semibold mb-0">{{ $RAZON_SOCIAL }}</h3>
                <div class="col-md-12" style="font-size: 18px;">
                    <h6>N° Cliente: {{ $NRO_CLIENTE }}</h6>
                </div>
            </div>
            @php
                $usuario = DB::table('users')
                    ->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)
                    ->first();
                $orig_user = App\User::find($usuario->id);
            @endphp
            @if ($orig_user->Franquicia !== 0)
                <div class="col-sm-6 p-4 mt-2 px-5 justify-content-end d-flex-column d-md-flex">
                    <div class=' text-center'>
                        <a href="{{ url('mis-envios') }}" class='btn btn-correo-secondary mx-2 btn-home mb-3 mb-md-0'>Mis
                            envíos</a>
                    </div>
                    @permission('user_saldo_movimientos')
                        <div class=' text-center'>
                            <a onclick="cargarSaldoModal();" class='btn btn-correo-primary px-4 mx-2 btn-home'>Recargar
                                saldo</a>
                        </div>
                    @endpermission
                </div>
            @endif
        </div>
        <!-- row enlaces -->
        <div class="row  px-4 pb-3">
            <div class="col-10 offset-1 row">

                <div class="col-sm-6 row">
                    <div class="col-lg-6 d-flex flex-column p-5">
                        @if ($orig_user->Franquicia !== 0)
                            <a class="align-self-center mb-auto" href="{{ url('/envioCla') }}"><img
                                    class="align-self-center mb-auto"
                                    src="{{ asset('/mcr/img/caja-de-carton-cerrada-con-cinta-de-embalaje.png') }}"
                                    alt="Paquetería"></a>
                            <a href="{{ url('/envioCla') }}"
                                class="align-self-center mt-2 btn-ne-c text-correo-semibold">Paquetería</a>
                        @else
                            <a class="align-self-center mb-auto"><img class="align-self-center mb-auto"
                                    src="{{ asset('/mcr/img/caja-de-carton-cerrada-con-cinta-de-embalaje.png') }}"
                                    alt="Paquetería"></a>
                            <a class="align-self-center mt-2 btn-ne-c text-correo-semibold">Paquetería</a>
                        @endif
                    </div>
                    <div class="col-lg-6 d-flex flex-column p-5">
                        @if ($orig_user->Franquicia !== 0)
                            <a target="_blank" class="align-self-center mb-auto "
                                href="https://sie.correoargentino.com.ar/"><img class="align-self-center mb-auto"
                                    src="{{ asset('/mcr/img/carta-documento-abierta.png') }}" alt="Carta documento"> </a>
                            <a target="_blank" href="https://sie.correoargentino.com.ar/"
                                class="align-self-center mt-2 btn-ne-c text-correo-semibold">Carta documento</a>
                        @else
                            <a target="_blank" class="align-self-center mb-auto "><img class="align-self-center mb-auto"
                                    src="{{ asset('/mcr/img/carta-documento-abierta.png') }}" alt="Carta documento"> </a>
                            <a target="_blank" class="align-self-center mt-2 btn-ne-c text-correo-semibold">Carta
                                documento</a>
                        @endif
                    </div>
                </div>
                <div class="col-sm-6 row">
                    <div class="col-lg-6 d-flex flex-column p-5">
                        @if ($orig_user->Franquicia !== 0)
                            <a class="align-self-center mb-auto" href="{{ url('/oficiosjudiciales') }}"><img
                                    class="align-self-center mb-auto "
                                    src="{{ asset('/mcr/img/documento-oficios-judiciales.png') }}"
                                    alt="Oficios judiciales"></a>
                            <a href="{{ url('/oficiosjudiciales') }}"
                                class="align-self-center mt-2 btn-ne-c text-correo-semibold">Oficios judiciales</a>
                        @else
                            <a class="align-self-center mb-auto"><img class="align-self-center mb-auto "
                                    src="{{ asset('/mcr/img/documento-oficios-judiciales.png') }}"
                                    alt="Oficios judiciales"></a>
                            <a class="align-self-center mt-2 btn-ne-c text-correo-semibold">Oficios judiciales</a>
                        @endif
                    </div>
                    <div class="col-lg-6 d-flex flex-column p-5">
                        @if ($orig_user->Franquicia !== 0)
                            <a target="_blank" class="align-self-center mb-auto"
                                href="https://wsec01.correoargentino.com.ar/"><img class="align-self-center mb-auto "
                                    src="{{ asset('/mcr/img/estampilla.png') }}" alt="Filatelia"></a>
                            <a target="_blank" href="https://wsec01.correoargentino.com.ar/"
                                class="align-self-center mt-2 btn-ne-c text-correo-semibold">Filatelia</a>
                        @else
                            <a target="_blank" class="align-self-center mb-auto"><img class="align-self-center mb-auto "
                                    src="{{ asset('/mcr/img/estampilla.png') }}" alt="Filatelia"></a>
                            <a target="_blank" class="align-self-center mt-2 btn-ne-c text-correo-semibold">Filatelia</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- row cards novedades -->
        <div class="row  px-5 pb-5">
            <h5 class="text-correo-semibold">Novedades</h5>
            <div class="row row-cols-1 row-cols-md-3 ">
                <div class="col col-md-6 col-lg mb-3">
                    <div class="shadow-sm card h-100 pb-3 rounded-panel">
                        <img src="{{ asset('/mcr/img/prestashop-novedades.png') }}" class="card-img-top rounded-top-4"
                            alt="...">
                        <div class="card-body px-4">
                            <h5 class="card-title text-correo-semibold">
                                ¡Integrá tu tienda PrestaShop a Correo Argentino!
                            </h5>
                            <!-- <h6 class="card-subtitle mb-2 text-body-secondary">22 de agosto de 2023</h6> -->
                            <p class="card-text">
                                En Correo Argentino estamos en constante crecimiento. Por eso anunciamos una nueva
                                integración, en esta oportunidad con PrestaShop para que puedas realizar tus envíos PAQ.AR a
                                todo el país.
                            </p>
                        </div>
                        <!-- <a href="{{ url('/novedades') }}" class="align-self-end px-4">Leer más</a> -->
                    </div>
                </div>
                <div class="col col-md-6 col-lg mb-3">
                    <div class="shadow-sm card h-100 pb-3 rounded-panel">
                        <img src="{{ asset('/mcr/img/slide-2.new.png') }}" class="card-img-top rounded-top-4"
                            alt="...">
                        <div class="card-body px-4">
                            <!-- <h5 class="card-title text-correo-semibold">¡Lanzamos nuestro Portal de Integraciones!</h5> -->
                            <h5 class="card-title text-correo-semibold16">Nuevo SIE Empresas: enviá cartas documento a nombre
                                de tu empresa o pyme</h5>
                            <!--<h6 class="card-subtitle mb-2 text-body-secondary">21 de septiembre de 2023</h6> -->
                            <p class="card-text text-correo-regular13">
                               Presentamos una solución digital para enviar cartas documento de manera ágil, segura y personalizada. El registro es online a través de 
                             <a href="https://sie.correoargentino.com.ar" title="Correo Argentino - SIE">Correo Argentino - SIE</a>
                               Completá tus datos y acreditá la personería jurídica de la empresa.
                            </p>
                        </div>
                        <!-- <a href="{{ url('/novedades') }}" class="align-self-end px-4">Leer más</a> -->
                    </div>
                </div>
                <div class="col col-md-6 col-lg mb-3">
                    <div class="shadow-sm card h-100 pb-3 rounded-panel">
                        <img src="{{ asset('/mcr/img/slide-1.png') }}" class="card-img-top rounded-top-4"
                            alt="...">
                        <div class="card-body px-4">
                            <h5 class="card-title text-correo-semibold">¡Mandate seguro con PAQ.AR y potenciá tu eCommerce!
                            </h5>
                            <!-- <h6 class="card-subtitle mb-2 text-body-secondary">15 de abril de 2023</h6> -->
                            <p class="card-text">
                                Llegó PAQ.AR HOY el servicio de entrega de envíos en el día. Junto a nuestros servicios
                                Clásico y Expreso simplifican tu eCommerce al precio más conveniente.
                            </p>
                        </div>
                        <!-- <a href="{{ url('/novedades') }}" class="align-self-end px-4">Leer más</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('mcr.footer2')
    @include('modals_containers', ['fade' => 'fade', 'size' => 'modal-md'])
    @include('chatbot')
@endsection

@section('js')
    <script>
         try {
            if (typeof ScarabQueue !== 'undefined' && "{{ Auth::check() }}" && !sessionStorage.getItem('scarabEmailSet')) {
                // console.log('ScarabQueue ejecutado con email:', "{{ Auth::user()->email }}");
                ScarabQueue.push(['setEmail', "{{ Auth::user()->email }}"]);
                ScarabQueue.push(['go']);
                sessionStorage.setItem('scarabEmailSet', 'true');
            }
        } catch (e) {
            console.warn('ScarabQueue error:', e);
        }
        var eltoken = "<?php echo csrf_token(); ?>";
        var laurl = "{{ url('/') }}";

        function fxactualizaEncuesta(codigo, mandatorio = 1) {
            var entendido = $('#entendido').prop('checked');
            var poststr = '_token=' + eltoken + '&_encuesta=' + codigo + '&_entendido=' + entendido;

            window.jQuery.ajax({
                type: "POST",
                url: laurl + '/acepta_encuesta',
                data: poststr,
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    var mensaje = "";
                    if (result == undefined || result.msg == undefined)
                        mensaje = "Ups! algo pasó, por favor intentalo nuevamente.";
                    else
                        mensaje = result.msg;
                    unloading();
                    location.reload();
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    unloading();
                    on_error_session(XMLHttpRequest, textStatus, errorThrown);
                },
                dataFilter: function(data, type) {
                    return data;
                }
            });
        }

        $(document).ready(function() {
            @foreach ($popups as $popup)
                fecha_user_dos = "<?php echo Auth::user()['attributes']['created_at']; ?>";
                fecha_inicio = "<?php echo $popup->Fec_Inicio; ?>";

                if (fecha_user_dos <= fecha_inicio) {
                    lineas = "{{ $popup->Cuerpo }}".split("|");
                    str = '';

                    for (i = 0; i < lineas.length; i++) {

                        str2 = lineas[i];

                        if (str2.indexOf("^") != -1) {
                            inicio = str2.indexOf("^")
                            fin = str2.lastIndexOf("^")
                            lo_encontre = true
                        } else {
                            lo_encontre = false
                        }

                        if (lo_encontre) {
                            separador = str2.indexOf("ç")
                            texto = str2.substr(inicio + 1, separador - inicio - 1)
                            url = str2.substr(separador + 1, fin - separador - 1)
                            str3 = "<a href= '" + url + "' target='_blank'>" + texto + "</a>"

                            str2 = str2.substr(0, inicio) + str3 + str2.substr(fin + 1)
                        }

                        str = '<p>' + str + str2 + '</br>';
                    }

                    str = str + '</p>';
                    // console.log("{{ $popup->Mandatorio }}");
                    if ("{{ $popup->Mandatorio }}" == 0) {
                        alert2(
                            str,
                            'fxactualizaEncuesta({{ $popup->ID }}, {{ $popup->Mandatorio }})', {
                                "lblTitle": "{{ $popup->Titulo }}",
                                "entendido": "entendido"
                            }
                        );
                    } else {
                        alert2(
                            str,
                            'fxactualizaEncuesta({{ $popup->ID }}, {{ $popup->Mandatorio }})', {
                                "lblTitle": "{{ $popup->Titulo }}",
                                'botonX': {
                                    'display': 'none'
                                }
                            }
                        );
                    }
                }
            @endforeach
        });
    </script>
@endsection
