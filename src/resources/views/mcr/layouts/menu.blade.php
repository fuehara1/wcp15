@extends('mcr.layouts.base')
@section('body')
@include('mcr.layouts.navbar')

<div class="bg-correo-2"  id="contenedorSidebarPagina">
    @if (Auth::check())
        @include('mcr.layouts.sidebar')
        <div class='bg-correo-3'>
            <div class='container-fluid bg-correo-3 vh-100' id="contenedorPagina">
                @yield('content')
            </div>
        </div>
    @else
            @yield('content')
    @endif
</div>
<div class="offcanvas-backdrop fade show" style="visibility:hidden;)" onclick="closeOffcanvasNav();"></div>
@endsection
@section('js')
    <script>
        const openOffcanvasNav = () => {
            $("#offcanvasNav").addClass("show");
            $('.offcanvas-backdrop').css("visibility", "");
        }

        const closeOffcanvasNav = () => {
            $("#offcanvasNav").removeClass("show");
            $('.offcanvas-backdrop').css("visibility", "hidden");
        }
    </script>
@endsection