@include('mcr.layouts.menu_offcanvas')
<div class='fixed-top bg-correo-1'>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- boton para el deplegable lateral -->
            @if (Auth::check())
                <button class="btn-menu" style="border:unset;" type="button" onclick="openOffcanvasNav();"><span class="navbar-toggler-icon"></span></button>
            @endif
            <!-- <a class="navbar-brand d-lg-none" href="{{ route('inicio')  }}">Login</a> -->
            <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
                <a class="navbar-brand px-2" href="{{ route('inicio')  }}" style="padding-top: 1.1rem;padding-bottom: 1rem;">
                    <img src="{{ asset('/mcr/img/logo_correo.png') }}" alt="">
                </a>
                <ul id='indicadores' class="navbar-nav ms-auto mb-2 mb-lg-0" style="align-content: flex-end;justify-content: flex-end;">
                    @if (Auth::check())
                        <!-- <li class="nav-item">
                            <a class="nav-link text-correo-1" href="#"><i class="bi bi-receipt-cutoff"></i>
                            Cotizar</a>
                        </li> -->
                        <li class="nav-item px-4">
                            @permission('envios')
                            <a class="nav-link text-correo-1" href="{{ url('/envioCla') }}">
                            <i class="bi bi-plus-lg"></i> Nuevo envío</a>
                            @endpermission
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-correo-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell-fill"></i>
                            </a>
                            <ul class="dropdown-menu" style="left: auto;right: 0;">
                                <li><a class="dropdown-item" href="#">Notificaciones</a></li>
                            </ul>
                        </li> -->
                        <li class="nav-item dropdown" id="liusuariolink" style="padding: 0; margin-left: 6px; margin-right: -4px;">
                            <a class="nav-link dropdown-toggle text-correo-1" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                                <span><i class="bi bi-person"></i></span>  {{ Auth::user()->name }}
                                <!-- <span>Mi cuenta</span> -->
                            </a>
                            @include('mcr.menu.navbar')

                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a onclick="DesplegableServicios()" id="btn-servicios" class="nav-link dropdown-toggle text-correo-1" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Servicios
                            </a>
                            <ul id="desplegable-servicios" class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('/puntopaqar') }}">Punto Paq.ar</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#generadorRotulo" id="di2">Generador de rotulos</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a id='i2' class="nav-link text-correo-1" href="{{ url('/primeros-pasos') }}">Integraciones</a>
                        </li>
                        <li class="nav-item">
                            <a id='i3' class="nav-link text-correo-1" href='#'>Iniciar sesión</a>
                        </li>
                        <li class="nav-item">
                            <a id='i4' class="nav-link text-correo-1" href='#' data-bs-toggle="modal" data-bs-target="#register-modal">Registrarme</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</div>

<!--  navbar-dark bg-black -->
