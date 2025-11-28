@extends('mcr.base')
@section('body')
@include('mcr.menu_v1')

<div class="bg-correo-very-light-grey" id="contenedorSidebarPagina">
    @if (Auth::check())
    
        @include('mcr.sidebar')
        <div  id="contenedorPagina">
            @yield('contenido_pagina')
        </div>
    @else
        <div  id="divSinLogin">
            @yield('contenido_pagina')
        </div>
    @endif
</div>
@endsection
