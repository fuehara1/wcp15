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
 <style>
     /* .terminosCondiciones{
        position: absolute;
        bottom: 13vh
             } */
 </style>
 <div class="minHContainer container-fluid bg-correo-very-light-grey px-5 pb-0 envio">
     <div class="row justify-content-center">
         <div>
             <h3 class="fw-semibold mt-3">Fulfillment</h3>
         </div>
     </div>
     <div class="mt-4">
         <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
             <li class="nav-item col-xs-3">
                 <a class="nav-link active" href="{{url('/fulfillment/sku-alta')}}">
                     Alta SKU
                 </a>
             </li>
            @if ($activador != 0)
            <li class="nav-item col-xs-3">
                <a class="nav-link" href="{{url('/fulfillment/consulta-stock')}}">
                    Consulta de stock
                </a>
            </li>
            @endif

         </ul>
         @include('fulfillment.tabla_alta_sku')
     </div>
     <div class="terminosCondiciones">
         <a href="{{ url('/fulfillment/terminos-y-condiciones') }}" target="_blank" class="align-self-center mt-2 btn-ne-c text-correo-semibold ">
             Ver términos y condiciones
         </a>
     </div>
 </div>
 @include('chatbot')
 @include('mcr.footer2')
 <?php //echo $modals; 
    ?>
 <div class="modal fade rounded p-3" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered">
         <div class="modal-content" style="border-radius: 25px;">
             <!-- Modal Header -->
             <div class="modal-header justify-content-end border-0">
                 <!-- <h5 class="modal-title" id="termsModalLabel">Términos y condiciones</h5> -->
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <!-- Modal Body -->
             <div class="modal-body">
                 <!-- <p>Para completar el proceso de activación del servicio, debes aceptar los términos y condiciones.</p>
         <div class="form-check">
          <input class="form-check-input" type="checkbox" id="acceptTerms">
          <label class="form-check-label" for="acceptTerms">
            Acepto los términos y condiciones.
          </label>
        </div> -->
                 <div class="row mb-2 mt-3">
                     <div class="col-12 d-flex justify-content-center">
                     </div>
                 </div>
                 <div class="row mb-2">
                     <div class="col-12 ">
                         <h3 style="text-align: center;">
                             Términos y condiciones
                         </h3>
                         <p style="text-align: center;">
                             Para completar el proceso de activación del servicio, debes aceptar los <a href="{{ url('/fulfillment/terminos-y-condiciones') }}" target="_blank">términos y condiciones</a>.
                         </p>
                     </div>
                 </div>
             </div>
             
             <!-- Modal Footer -->
             <div class="modal-footer justify-content-center border-0">
                 <div class="row mb-3">
                     <div class="col-12 d-flex justify-content-center">
                         <div class="form-group">

                             <button type="button" id="btnModalConfirm" class="btn btn-correo-primary" data-bs-dismiss="modal" aria-label="Close">
                                 Aceptar
                             </button>

                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <script>

 </script>
 @include('modals_containers',['fade' => 'fade','size' => 'modal-lg'])
 @endsection