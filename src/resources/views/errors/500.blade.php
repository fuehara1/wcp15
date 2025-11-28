@extends('mcr.menu_completo')
@section('contenido_pagina')
    <style>
        #page-wrapper {
            margin-left: 0px !important;
        }

        .mensaje-error {
            font-size: 15px;
            color: #000000;
        }

        .error-button {
            background-color: #ffc107;
            border: none;
            color: #000;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
        }

        .error-button:hover {
            background-color: #e0a800;
            text-decoration: none;
        }
    </style>

    <div class="row">
        <div style="text-align: center; min-height: 435px; padding: 60px 20px;">
            <h2 class="page-header" style="margin-top: 75px; text-align: center; font-size: 22px;">Error al procesar la solicitud</h2>

            <!-- <div class="mensaje-error" style="text-align: center;">
            Ocurri&oacute; un problema al procesar tu solicitud.<br>
            Estamos trabajando para solucionarlo lo antes posible.Disculpas por los inconvenientes ocasionados.
            </div> -->
            <br>
             <div class="mensaje-error" style="text-align: center;">
            El servicio no se encuentra disponible. Por favor, intentá nuevamente en unos minutos.
            </div>

            <br>
            <a href="{{ url('/') }}" class="btn btn-correo-primary">Reintentar</a>
            <br><br><br>
            <input type="hidden" value="ERRORS500" />
        </div>
    </div>
@include('mcr.footer')
@endsection
