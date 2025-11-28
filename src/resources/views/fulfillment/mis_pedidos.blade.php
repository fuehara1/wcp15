@extends('mcr.menu_completo')
@section('contenido_pagina')
<!-- <script src="{{ asset('js/datelang_bootstrap.js') }}"></script>	 -->
<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<script src="{{ asset('js/envios/consulta.js') }}?v={{ filemtime(public_path('js/envios/consulta.js')) }}"></script>
<script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
<link rel="stylesheet" href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}" type="text/css" media="all" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('js/fulfillment/activador.js') }}?v={{ filemtime(public_path('js/fulfillment/activador.js')) }}"></script>
<script src="{{ asset('js/fulfillment/modificar-material.js') }}?v={{ filemtime(public_path('js/fulfillment/modificar-material.js')) }}"></script>
<script src="{{ asset('js/fulfillment/baja-material.js') }}?v={{ filemtime(public_path('js/fulfillment/baja-material.js')) }}"></script>
<script src="{{ asset('js/fulfillment/paginador.js') }}?v={{ filemtime(public_path('js/fulfillment/paginador.js')) }}"></script>

<div class="minHContainer container-fluid bg-correo-very-light-grey px-5 pb-0 envio">
    <div class="row justify-content-center">
        <div>
            <h3 class="fw-semibold mt-3">Mis pedidos</h3>
        </div>
    </div>
    <div class="mt-4">


    </div>

</div>
@include('chatbot')
@include('mcr.footer2')

@endsection