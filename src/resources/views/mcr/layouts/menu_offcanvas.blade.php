<div id="offcanvasNav" class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
    <div class="offcanvas-header bg-correo-1 h-5" style="height: 8rem;">
        <a class="navbar-brand p-3" href="{{ route('inicio')  }}"><img src="{{ asset('/mcr/img/MiCorreo.png') }}" alt=""></a>
        <button type="button" class="btn-close" onclick="closeOffcanvasNav();" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="navbar-nav">
            <li class="nav-item m-4">
                <span class="m-2"><img src="{{ asset('/mcr/img/home.png') }}" alt=""></span> Inicio
            </li>
            <li class="m-4">
                <span class="m-2"><img src="{{ asset('/mcr/img/local_post_office.png') }}" alt=""></span>
                <button class="btn btn-link btn-collapse" type="button" data-toggle="collapse" data-target="#homeCollapse"
                        aria-expanded="false" aria-controls="homeCollapse" style="color: var(--bs-offcanvas-color); padding: 0; text-decoration: none;">
                    Mis envios 
                </button>
                <div class=" collapse" id="homeCollapse" style="border: none;padding: 10px;">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li><a class="dropdown-item my-1" href="#">Envios realizados</a></li>
                        <li><a class="dropdown-item my-1" href="#">Envios pendientes</a></li>
                    </ul>
                </div>
            </li>
            <li class="m-4">
                <span class="m-2"><img src="{{ asset('/mcr/img/Vector.png') }}" alt=""></span>
                <button class="btn btn-link btn-collapse" type="button" data-toggle="collapse" data-target="#serviciosCollapse"
                        aria-expanded="false" aria-controls="serviciosCollapse" style="color: var(--bs-offcanvas-color); padding: 0; text-decoration: none;">
                    Servicios 
                </button>
                <div class=" collapse" id="serviciosCollapse" style="border: 0;padding: 10px;">
                    @permission('envios')
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li><a class="dropdown-item my-1" href="#">Oficios judiciales</a></li>
                        <li><a class="dropdown-item my-1" href="#">Integraciones</a></li>
                    </ul>
                    @endpermission
                </div>
            </li>
            <!-- antiguo saldo -->
            @if (!Auth::guest())
                <!-- TPL Saldo! -->
                    <?php
                    $saldo = new \App\Http\Controllers\SaldoController();
                    echo  $saldo->modalSaldo();
                    ?>
            @endif
            @permission('user_saldo_movimientos')
            <li class="m-4" onclick="getSaldo();" id="lisaldolink">
                <span class="m-2"><img src="{{ asset('/mcr/img/monetization_on.png') }}" alt=""></span>
                <button class="btn btn-link btn-collapse" type="button" data-toggle="collapse" data-target="#billeteraCollapse"
                        aria-expanded="false" aria-controls="billeteraCollapse" style="color: var(--bs-offcanvas-color); padding: 0; text-decoration: none;">
                    Mi billetera 
                </button>
                <div class=" collapse m-3" id="billeteraCollapse" style="border: 0;padding: 10px;">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item my-1"><i class="bi bi-currency-dollar"></i><span class="spMontoSaldo" ></span> Disponible</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);" onclick="modalSaldo();" class="dropdown-item my-1"><span class="blink_me"> Recarga tu saldo </span></a>
                        </li>
                        <li>
                            <a href="{{ url('/saldomovimientos') }}"  class="dropdown-item my-1"><span > Movimientos </span></a>
                        </li>
                    </ul>
                </div>
            </li>
            @endpermission
            <!-- integraciones -->
            <li class="nav-item m-4">
                <span class="m-2"><img src="{{ asset('/mcr/img/cubo.png') }}" alt=""></span> Integraciones
            </li>

            <?php /* menu cta. cte. kb-144 */ ?>
            <?php if ( session("usuario_cuentacorriente_tiene", false) ) { ?>

            @permission('user_saldo_movimientos')
            <li class="m-3" onclick="getSaldoCC();" id="lisaldolink2">
                <span class="m-2"><i class="bi bi-credit-card"></i></span> 
                <button class="btn btn-link btn-collapse" type="button" data-toggle="collapse" data-target="#cuentaCorrienteCollapse"
                        aria-expanded="false" aria-controls="cuentaCorrienteCollapse" style="color: var(--bs-offcanvas-color); padding: 0; text-decoration: none;">
                    Cuenta corriente 
                </button>
                <div class="collapse m-3" id="cuentaCorrienteCollapse" style="">
                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1 small">
                        <li>
                            <a href="javascript:void(0);" class="dropdown-item my-1"><i class="bi bi-currency-dollar"></i></i><span class="spMontoSaldoCC" ></span> Disponible</a>
                        </li>
                        <li>
                            <a href="{{ url('/cuentacorriente/movimientos') }}"  class="dropdown-item my-1"><span > Movimientos </span></a>
                        </li>
                    </ul>
                </div>
            </li>
            @endpermission
            <?php } /* end menu cta. cte. kb-144 */ ?>
            <li id="enviosMobile" class="nav-item m-4">
                <a class="" href="{{ url('/envioCla') }}">
                    <span class="m-2"><i class="bi bi-plus-lg"></i></span> Nuevo envio</a>
            </li>
            <li id="userMobile" class="m-4">
                <span class="m-2"><i class="bi bi-person"></i></span>
                <button class="btn btn-link btn-collapse" type="button" data-toggle="collapse" data-target="#userCollapse"
                        aria-expanded="false" aria-controls="userCollapse" style="color: var(--bs-offcanvas-color); padding: 0; text-decoration: none;">
                    Mi cuenta 
                </button>
                <div class="collapse" id="userCollapse" style="border: 0;padding: 10px;">
                    @include('mcr.menu.offcanvas')
                </div>
            </li>
        </ul>
    </div>
</div>
