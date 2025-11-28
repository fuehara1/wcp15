@extends('mcr.menu_completo')

@section('contenido_pagina')

<div class="minHContainer container-fluid bg-correo-2 pb-2">
    <div class="card card-body m-5">
        <div class="row  p-5 py-3">
            <div class="col-2">
                <a class="text-decoration-none p-3" href="{{url('/message-home')}}" >
                    <b><i class="bi bi-arrow-left"></i> Volver</b>
                </a>          
            </div>
        </div>       
        <!-- row titulo y fecha -->
        <div class="row  px-5 pb-3">
            <div class="col-12 p-3 d-flex flex-column">
                <h5 class="text-correo-semibold">Promociones especiales de mayo a octubre del 2023</h5><br>
                <h7 class="text-body-tertiary">10 de agosto de 2023</h7>
            </div>          
        </div>
        <!-- row imagen y copete -->
        <div class="row  px-5 pb-3">
            <div class="col-lg-5 p-3 d-flex flex-column">
                <div class="card pr-5">
                    <img style=" border-bottom-left-radius: 0.375rem; border-bottom-right-radius: 0.375rem;" src="{{ asset('/mcr/img/slide1.png') }}" class="card-img-top img-fluid" alt="...">
                </div>
                <h7 class="text-body-tertiary">Fotografía: Correo Argentino</h7>
            </div>   
            <div class="col-lg-1"></div>
            <div class="col-lg-6 p-3 ">
                <p>
                Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no.
                </p>
            </div> 
        </div>
        <!-- row cards novedades -->
        <div class="row  px-5 pb-5">
            <div class="col-12">
                <h5 class="text-correo-semibold">¿Qué promociones ofreceremos?</h5> 
                <p>
                    Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no.
                </p>
                <p>
                    Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no.
                </p>
            </div>
            <div class="col-12">
                <h7 class="text-correo-semibold">Términos y condiciones de las promociones</h7> 
                <p>
                    Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no. Lorem ipsum dolor sit amet, consectetu dsd dsr adipiscing elit, sed do eiusmod tempord ersardd incididunt ut labore et dolore magna aliqusa. Ut enim ad minim veniam, quis no.
                </p>
            </div>
        </div>
    </div>
</div>
@include('mcr.footer2')
@include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
@include('chatbot')
@endsection