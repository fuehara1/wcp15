@if (Auth::check())
@include('mcr.menu_lateral')
@endif
<div class='fixed-top bg-correo-1'> 
    <nav class="navbar navbar-expand-lg p-lg-0">
        <div class="container-fluid">
            <!-- boton para el deplegable lateral -->
            @if (Auth::check())
            <button class="btn-menu" style="border:unset;" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions"><span class="navbar-toggler-icon"></span></button>
            @else
            <button id='btnWuChi' class="navbar-toggler"  style="border:unset;"  type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                <!--a href="#">Mi correo Movil</a-->
            </button>
            @endif
                <!-- <a class="navbar-brand d-lg-none" href="{{ route('inicio')  }}">Login</a> -->
            <div class="collapse navbar-collapse alturaNavbar container px-3 {{ request()->routeIs('inicio') ? 'menu-home' : '' }}" id="navbarTogglerDemo01">
                <a class="navbar-brand  d-flex align-items-center" href="{{ route('inicio')  }}"><img class="img-fluid" src="{{ asset('/mcr/img/CorreoArgentino-MiCorreo.png') }}" alt=""></a>
                <ul id='indicadores' class="navbar-nav ms-auto mb-2 mb-lg-0">
    @if (Auth::check())
    @php
    $usuario = DB::table('users')->where('email', '=', Illuminate\Support\Facades\Auth::user()->email)->first();
    $orig_user = App\User::find($usuario->id);
    $fr = $orig_user->Franquicia;
    $modo = session('modo_paqueteria');
    @endphp
    <!-- <li class="nav-item">
            <a class="nav-link text-correo-1" href="#"><i class="bi bi-receipt-cutoff"></i> 
            Cotizar</a>
        </li> -->
        @if(($orig_user->Franquicia == 1 && $modo == 1) || is_null($fr))
                <li class="nav-item px-2 centrarDiv">
                    @permission('envios')
                    <a class="nav-link text-correo-1 d-flex align-items-center color-correo-black" style="font-family: 'Gilroy-Semibold'" href="{{ url('/envioCla') }}">
                    <img class="px-2" src="{{ asset('/mcr/img/add.png') }}"  alt="">Nuevo envío</a>
                    @endpermission
                </li>
        @endif
        <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-correo-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell-fill"></i>
            </a>
            <ul class="dropdown-menu" style="left: auto;right: 0;">
                <li><a class="dropdown-item" href="#">Notificaciones</a></li>
            </ul>
        </li> -->
        <li class="nav-item dropdown px-2" id="liusuariolink">
            <div class="row">
                <div class="col-4 px-1 d-flex align-items-center justify-content-end ">
                    <div class=" circulo">
                        <?php 
                            $inicial = substr(ucfirst(Auth::user()->name), 0, 1) ;
                        ?>
                        <span class="letra-circulo">{{$inicial}}</span>  

                    </div>
                </div>
                <div class="col-8 ps-0 pe-4">
                    <a class="nav-link dropdown-toggle miCuenta color-correo-black d-flex align-text-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">

                        <p class="text-correo-semibold m-0" style="font-size: 15px; line-height: normal;">Hola,  {{ ucfirst(Auth::user()->name) }}
                            <br><span class="gilroy-medium" style="font-size: 14px;">Mi cuenta</span><i class="bi bi-chevron-down mx-1"></i>
                        </p>
                        <!-- <span>Mi cuenta</span> -->
                    </a>

                    @include('mcr.menu.navbar')
                </div>
            </div>
        </li>
    @else
        <!-- <li class="nav-item dropdown px-2">
            <a  id="btn-servicios" class="nav-link dropdown-toggle text-correo-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Servicios
            </a>
            <ul id="desplegable-servicios" class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ url('/puntopaqar') }}">Punto Paq.ar</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ url('/') }}#generadorRotulo" id="di2">Generador de rotulos</a></li>
            </ul>
        </li> -->
        <li class="nav-item px-2">
            <a id='i2' class="nav-link text-correo-1" href="{{ url('/primeros-pasos') }}">Integraciones</a>
        </li>
        <li class="nav-item px-2">
            <a id='i3' class="nav-link text-correo-1" href="{{ url('/')}}">Iniciar sesión</a>
        </li>
        <li class="nav-item px-2">
            <a id='i4' class="nav-link text-correo-1" href='#' data-bs-toggle="modal" data-bs-target="#register-modal">Registrarme</a>
        </li>
    @endif
</ul>
            </div>
        </div>
    </nav>
</div>

<!--  navbar-dark bg-black -->
