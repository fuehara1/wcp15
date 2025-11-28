<?php
  $esPadre = false;
  if (Auth::check()) {
      $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();
  }
?> 
<div class='container-fluid  bg-correo-very-light-grey footer2'>
  <div class='row justify-content-center px-5'>
    <hr class="divisor mb-2">
    <div class='col-4 text-star py-1 d-flex justify-content-start '>
      <a class="text-decoration-none "><small class="text-body-tertiary styleFooter">Copyright</small></a>
    </div>
    <div class='col-8 text-star py-1 d-flex justify-content-end '>
      <a href="{{ url('/faqs') }}" class="text-decoration-none "><small class="text-body-tertiary styleFooter">Preguntas
          frecuentes</small></a>
      <small class="text-body-tertiary">&nbsp;&nbsp;|&nbsp;&nbsp;</small>
      <a href="{{ route('terminosycondiciones') }}" class="text-decoration-none "><small
          class="text-body-tertiary styleFooter">Términos y condiciones</small></a>
      @if($esPadre)
        <small class="text-body-tertiary">&nbsp;&nbsp;|&nbsp;&nbsp;</small>
        <a href="{{ route('solicitud-de-baja') }}" class="link-baja">
          <small class="text-body-tertiary styleFooter">Botón de baja</small>
        </a>
      @endif
    </div>
  </div>
</div>
<style>
  .styleFooter {
    font-size: 12px;
    font-family: 'Gilroy-Medium';
    color: #79747E !important;
  }

  .styles_button_right__1tP84 {
    margin-bottom: 70px;
  }

  .footer2 {
    align-self: center;
    /* position: auto; */
    width: calc(100% - 6em);
    height: 52px;
    bottom: 0;
    margin-top: auto;
    overflow: auto;
  }

  @media screen and (max-width:767px) {
    .footer2 {
      width: 100%;
    }
  }

  @media (max-width: 599px) {
    .footer2 {
      height: 80px;
    }
  }

  @media (min-width: 600px) {
    .footer2 {
      height: 52px;
    }
  }

  html {
    min-height: 100%;
    position: relative;
  }

  body {
    margin: 0;
    margin-bottom: 80px;
  }

  .footer2 {
    position: absolute;
    bottom: 0;
    overflow: hidden;
  }

  .link-baja {
    color: #152663 !important;
    text-decoration: none !important;
  }

  .link-baja small {
    color: #152663 !important;
    text-decoration: none !important;
  }

  .link-baja:hover small {
    text-decoration: underline !important;
  }
</style>