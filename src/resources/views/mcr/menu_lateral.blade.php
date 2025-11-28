<!-- El boton para desplegar el menu lateral debe estar en la vista "padre", ejemplo, menu_v1 -->
<!-- <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"><span class="navbar-toggler-icon"></span></button> -->
<style>
    .mi-boton-nav::after {
        content: "";
        margin-left: auto;
        display: inline-block;
        width: 1.25rem;
        height: 1.25rem;
        background-image: url('data:image/svg+xml,%3csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="%23212529"%3e%3cpath fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/%3e%3c/svg%3e');
        background-size: cover;
        transition: transform 0.2s ease-in-out;
    }

    .mi-boton-nav:not(.collapsed)::after {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23052c65'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        transform: rotate(-180deg);
    }

    .mi-boton-nav {
        display: flex;
        align-items: center;
        /* Centra verticalmente */
        width: 100%;
        height: 100%;
    }

    .menu-icon {
        width: 24px;
        /* Ancho de los iconos */
        height: 24px;
        /* Altura de los iconos */
        margin-right: 1rem;
    }
    .alinear-item{
        margin-left: 1rem;
    }
    .offcanvas{
        max-width: 340px;
    }
</style>
<?php
      /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
    $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();
    $usuario = DB::table('users')->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)->first();
    $orig_user = App\User::find($usuario->id);

    $CLIENTES_HABILITADOS_FULFILLMENT = \App\Http\Controllers\ParametroController::getParametro('CLIENTES_HABILITADOS_FULFILLMENT');
    $clientesHabilitadosFF = isset($CLIENTES_HABILITADOS_FULFILLMENT) ? explode(";", $CLIENTES_HABILITADOS_FULFILLMENT) : null;
    $objCom = new \App\Http\Controllers\comunesController();
    $usuarioId = $objCom->getPadreId();
    $nroCliente = $objCom->getClienteNro($usuarioId);
?>

@php
    // Revisar activador de fullfilment
    $activador = 0;
    $userId = Auth::id();

    if ($userId) {
        $resultado = DB::table(DB::raw('[dbo].[WEB_DATOS_ADICIONALES]'))
            ->select('FullFilment')
            ->where('USU_ID', $userId)
            ->first();

        $activador = isset($resultado->FullFilment) ? (int) $resultado->FullFilment : 0;
    }
@endphp

@php
$fr = $orig_user->Franquicia;
$modo = session('modo_paqueteria');
@endphp

<div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
    <div class="offcanvas-header bg-correo-1 alturaNavbar">
        <a class="navbar-brand d-flex align-items-center ps-2" href="{{ route('inicio')  }}"><img src="{{ asset('/mcr/img/CorreoArgentino-MiCorreo.png') }}" alt=""></a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body bg-correo-light-grey p-0">

        <!-- MI MENU -->
        <!-- <div class="menu">
            <div class="menu-item">
                <span class="menu-icon"><img src="{{ asset('/mcr/img/caja.png') }}" alt="Icono 1"></span>
                <span class="menu-text">Opción de menú 1</span>
            </div>
            <div class="menu-item">
                <span class="menu-icon"><img src="{{ asset('/mcr/img/servicios.png') }}" alt="Icono 2"></span>
                <span class="menu-text">Opción de menú 2</span>
            </div>
            <div class="menu-item">
                <span class="menu-icon"><img src="{{ asset('/mcr/img/moneda.png') }}" alt="Icono 2"></span>
                <span class="menu-text">Opción de menú 2</span>
            </div>
         </div> -->
        <!-- FIN MI MENU -->

        <ul class="navbar-nav ">
            <li class="nav-item mx-3 my-3">
                <a class="text-decoration-none gilroy-medium d-flex align-items-center color-correo-black" style="font-weight:bold" href="{{ url('/message-home') }}"><span><img class="ms-1" src="{{ asset('/mcr/img/home.png') }}" alt=""></span>&nbsp;&nbsp;Panel</a>
            </li>
            @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
                <li class="mx-3 my-2">
                    <!-- dropdown-toggle -->
                    <div>

                        <button class="mi-boton-nav btn btn-toggle  align-items-center rounded collapsed p-0 " style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#home-collapse" aria-expanded="false">
                            <span class="m-2 gilroy-medium d-flex align-items-center color-correo-black"><img src="{{ asset('/mcr/img/caja.png') }}" alt="">&nbsp;&nbsp;&nbsp;&nbsp;Mis envíos</span>
                        </button>
                        <div class="collapse mx-4 " id="home-collapse" style="">
                            <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                                @permission('envios_operaciones')
                                <li><a class="dropdown-item my-1" href="{{url('/listadooperaciones')}}">Envios pagados</a></li>
                                @endpermission
                                @permission('envios')
                                <li><a class="dropdown-item my-1" href="{{url('/mis-envios')}}">Envios pendientes</a></li>
                                @endpermission
                                @permission('envios_childs')
                                    <?php
                                    if ($esPadre){
                                    ?>
                                        <li>
                                            <a  class="dropdown-item my-1" href="{{ url('/listadochilds') }}"> Envíos de usuarios</a>
                                        </li>
                                    <?php
                                    }
                                    ?>
                                @endpermission	
                            </ul>
                        </div>
                    </div>
                </li>
            @endif
            @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
                <li class="mx-3 my-2">
                    <button class="mi-boton-nav btn btn-toggle  align-items-center rounded collapsed p-0" style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#servicios-collapse" aria-expanded="false">
                        <span class="m-2 gilroy-medium d-flex align-items-center color-correo-black"><img src="{{ asset('/mcr/img/servicios.png') }}" alt="">&nbsp;&nbsp;&nbsp;&nbsp;Servicios</span>
                    </button>
                    <div class="collapse mx-4 " id="servicios-collapse">
                        @permission('envios')
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/oficiosjudiciales')}}">Oficios judiciales</a></li>
                        </ul>
                        @endpermission
                        @php
                            $SIE2_Activo    = \App\Http\Controllers\ParametroController::getParametro('SIE2_Activo');	
                        @endphp
                        @if ($SIE2_Activo != 'No')
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/serviciosPostalesListado')}}">Servicios Postales</a></li>
                        </ul>
                            
                        @endif
                    </div>
                </li>
            @endif

            @permission('user_saldo_movimientos')
            @if($orig_user->Franquicia !== 0 )
                <li class="mx-3 my-2" id="lisaldolink">
                    <button class="mi-boton-nav btn btn-toggle align-items-center rounded collapsed p-0" id="billetera-btn"  style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#billetera-collapse" aria-expanded="false">
                        <span class="m-2 gilroy-medium d-flex align-items-center color-correo-black"><img src="{{ asset('/mcr/img/moneda.png') }}" alt="">&nbsp;&nbsp;&nbsp;Mi saldo</span>
                    </button>
                    <div class="collapse mx-4 " id="billetera-collapse" style="">
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <?php /* menu cta. cte. kb-144 */ ?>
                            <?php if (session("usuario_cuentacorriente_tiene", false)) { ?>
                                <li id="lisaldolink2">
                                    <a href="javascript:void(0);" class="dropdown-item my-1"  onclick="getSaldoCC();">Cuenta corriente: $<span class="spMontoSaldoCC">***</span> ARS <i class="bi bi-eye-fill"></i></a>
                                </li>
                            <?php } /* end menu cta. cte. kb-144 */ ?>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item my-1"  onclick="getSaldo();">Saldo: $<span class="spMontoSaldo">***</span> ARS <i class="bi bi-eye-fill"></i></a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" onclick="cargarSaldoModal();" class="dropdown-item my-1"><span class="blink_me"> Recargar saldo </span></a>
                            </li>
                            <?php /* menu cta. cte. kb-144 */ ?>
                            <?php// if (session("usuario_cuentacorriente_tiene", false)) { ?>
                                {{-- <li>
                                    <a href="{{ url('/cuentacorriente/movimientos') }}" class="dropdown-item my-1"><span> Movimientos cuenta corriente</span></a>
                                </li> --}}
                            <?php //} /* end menu cta. cte. kb-144 */ ?>
                            <li>
                                <a href="{{ url('/saldomovimientos') }}" class="dropdown-item my-1"><span> Movimientos</span></a>
                            </li>

                            @permission('factura')
                                <li>
                                    <a class="dropdown-item my-1" href="{{ url('/listadocomprobantes') }}"> Comprobantes</a>
                                </li>
                            @endpermission
                            @if($orig_user->Franquicia == 1 || $orig_user->Franquicia === 0)
                                <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/franquicias/detalles-facturacion')}}">Detalle facturación</a></li>
                            @endif
                        </ul>
                    </div>
                </li>
            @endif
            @endpermission
            @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
                <!-- integraciones -->
                <li class="nav-item mx-3 my-3">
                    <a class="text-decoration-none gilroy-medium color-correo-black" style="font-weight:bold;" href="{{ url('/primeros-pasos') }}"><span class="m-1"><img src="{{ asset('/mcr/img/enchufe.png') }}" alt=""></span>Integraciones</a>
                </li>
                @if(isset($CLIENTES_HABILITADOS_FULFILLMENT) && $orig_user->Franquicia !== 0 && ($CLIENTES_HABILITADOS_FULFILLMENT == '' || in_array($nroCliente, $clientesHabilitadosFF)))
                <!-- fulfillment -->
                <li class="nav-item mx-3 my-3">
                    {{-- <a class="text-decoration-none gilroy-medium color-correo-black" style="font-weight:bold;" href="{{ url('/fulfillment/sku-alta') }}"><span class="m-1"><img src="{{ asset('/mcr/img/trolley.png') }}" alt=""></span>Fulfillment</a> --}}
                    <button class="mi-boton-nav btn btn-toggle  align-items-center rounded collapsed p-0" style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#fulfillment-collapse" aria-expanded="false">
                        <span class="m-2 gilroy-medium d-flex align-items-center color-correo-black"><img class="me-2 " src="{{ asset('/mcr/img/trolley.png') }}" alt="Fulfillment">&nbsp;&nbsp;Fulfillment</span>
                    </button>
                    <div class="collapse mx-4 " id="fulfillment-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/fulfillment/sku-alta/1')}}">Alta SKU</a></li>
                        </ul>
                        @if($activador == 1)
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/fulfillment/consulta-stock')}}">Consulta de stock</a></li>
                        </ul>
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/fulfillment/nuevo-envio')}}">Nuevo pedido</a></li>
                        </ul>

                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/fulfillment/turnos')}}">Turnos</a></li>
                        </ul>
                        @endif
                    </div>
                </li>
                @endif
            @endif
            @if(!is_null($fr))
            <li class="mx-3 my-2">
                <button class="mi-boton-nav btn btn-toggle  align-items-center rounded collapsed p-0" style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#puntoscorreo-collapse" aria-expanded="false">
                    <span class="m-2 gilroy-medium d-flex align-items-center color-correo-black"><img class="me-2 " src="{{ asset('/mcr/img/Franquicia.png') }}" alt="Punto Correo">&nbsp;&nbsp;Punto Correo</span>
                </button>
                <div class="collapse mx-4 " id="puntoscorreo-collapse">
                    <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                        <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/franquicias')}}">Nuevo pedido</a></li>
                    </ul>
                    <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                        <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/franquicias/pendientes')}}">Pendientes</a></li>
                    </ul>
                    <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                        <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/franquicias/pagados')}}">Pagados</a></li>
                    </ul>
                    <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                        <li><a class="dropdown-item my-1 color-correo-black" href="{{url('/franquicias/capacitaciones-y-asistencia')}}">Capacitaciones y Asistencia</a></li>
                    </ul>
                    @if (App\Http\Controllers\ParametroController::getParametro('URL_PAQAR'))
                        <ul class="btn-toggle-nav list-unstyled fw-normal small alinear-item">
                            <li><button class="dropdown-item my-1 color-correo-black" onclick="goToPaqar()">Acceso a Central Paq<i class="bi bi-box-arrow-up-right ms-2"></i></button></li>
                        </ul>
                    @endif
                </div>
            </li>
            @endif

            <!-- elementos navbar -->
            <li class=" d-lg-none nav-item m-3">
                <button class="mi-boton-nav btn btn-toggle align-items-center rounded collapsed p-0 gilroy-medium" style="border: none;font-weight:bold;" data-bs-toggle="collapse" data-bs-target="#cuenta-collapse" aria-expanded="false">
                    <span class="m-2 color-correo-black"><img src="{{ asset('/mcr/img/persona.png') }}" alt="">&nbsp;&nbsp;&nbsp;&nbsp;Mi cuenta</span>
                </button>
                <div class="collapse mx-4" id="cuenta-collapse" style="">
                    @include('mcr.menu.offcanvas')
                </div>
            </li>
            @if(($orig_user->Franquicia == 1 && session('modo_paqueteria') == 1) || is_null($fr))
                <hr class="d-lg-none divisor">
                <li class="d-flex d-lg-none nav-item m-3">
                    <a class="text-decoration-none gilroy-medium d-flex align-items-center color-correo-black" style="font-weight:bold; " href="{{ url('/envioCla') }}"><span class="m-2"><img src="{{ asset('/mcr/img/add.png') }}" alt=""></span>&nbsp;&nbsp;Nuevo envío</a>
                </li>
                <hr class="d-lg-none divisor">
            @endif
        </ul>
    </div>
</div>
<div id="saldo-modal">

</div>
  <!-- antiguo saldo -->
  @if (!Auth::guest())
            <!-- TPL Saldo! -->
            <?php
            // $saldo = new \App\Http\Controllers\SaldoController();
            // echo  $saldo->modalSaldo();
            ?>
            @endif
<script>
    function cargarSaldoModal(param = null, param_2 = null){
        $.ajax({
                    url: la_url + '/saldo/modal',
                    type: 'GET',
                    success: function(response) {
                        $('#saldo-modal').html(response);
                        console.log('param: '+param)
                        if(param == null){
                            modalSaldo();
                        }else if(param && !param_2){
                            modalSaldo(param);
                        }else if(param && param_2){
                            modalSaldo(param,param_2);
                        }
                    },
                    error: function(xhr) {
                        console.error("Error al cargar el modal de saldo:", xhr);
                    }
                });
    }

    function goToPaqar() 
    {
        var token = "<?php echo csrf_token() ?>";
        var url = "{{ url('/') }}";

        $.ajax({
            url: url + '/goToPaqar',
            type: 'GET',
            success: function(response) {
                //console.log(response)
                //return
                
                var poststr = '?_token=' + token + '&controlador=sesion&accion=login&nombreUsuario=' + response.nombre_usuario_paqar + '&contraseniaUsuario=xxxx&idUser=' + response.id_usuario_paqar + '&enviar=Ingresar';
            
                window.open(response.url_paqar + poststr )
            },
            error: function(xhr) {
                console.error("Error al obtener datos", xhr);
            }
        });
    }
    
        $(document).ready(function () {
        $(document).on('click', 'a', function (e) {
            const href = $(this).attr('href');
            if (href && href.includes('/fulfillment/turnos')) {
                // console.log('ingreso');
                localStorage.removeItem('cantidades_sku');
                localStorage.removeItem('filtros_turnero');
            }
        });
    });
</script>
