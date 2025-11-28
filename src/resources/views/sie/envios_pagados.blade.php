@extends('mcr.menu_completo')
@section('contenido_pagina')
<style>

.table-header{
    font-family:"Gilroy-Semibold";
    color: #49454F !important;
    font-size: 14px !important;
}
td.table-text.text-center{
    font-size: 14px !important;
    color: #49454F !important;

}
#btnpedido{
    font-family:"Gilroy-Semibold";
}
#btnpedido:disabled{
    font-family:"Gilroy-Semibold";
    color: #8A8A8A ;
    background-color: #D9D9D9;
}
.checkbox:checked{
    background-color: #152663;
}
.bi-trash::before{
    color: #BEBEBE;
}
.bi-trash:hover::before {
    color: #152663;
    text-decoration: none
 }
.dropdown-item{
    font-size: 13px;
    color: #152663;
}
.btoModal{
    font-family:"Gilroy-Semibold";
    color: #152663;

} td > div:has(i) {
  font-size: 18px;
  }
 td > div.row > div > button  {
  padding: 0px;
 }
 th > div > input, th.table-header input.chkradios {
	width: 18px;
	height: 18px;
 }
 td > div:has(input.c){
    padding: 20px;
 }
  .tituloModalEliminarEnvio{
    font-family:"Gilroy-Semibold";
    font-size: 22px;
  }
  .mensaje-hover:hover::after {
    content: "Eliminar";
    /* display: block; */
    /* position: absolute; */
    background-color: #FFFFFF;
    color: #49454F;
    padding: 6px;
    border-radius: 4px;
     margin-left: 15px;
    font-family: "Gilroy-Regular";
    font-size: 13px;
    /* box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);  */
    -webkit-box-shadow: 1px 3px 1px 0px rgba(222,222,222,1);
-moz-box-shadow: 1px 3px 1px 0px rgba(222,222,222,1);
box-shadow: 1px 3px 1px 0px rgba(222,222,222,1);


    text-decoration: none;
            font-style: normal;
  }
  input[type="checkbox"] {
      cursor: pointer;
    }
    i.bi.bi-box {
		cursor: initial;
	}
</style>
<?php
      /**********si no tiene datos fact entonces es usuario recientemnte registrado x lo que no muestra el resto de los accesos para forzar a que cargue datos adic.***********************/
    $esPadre = \App\Http\Controllers\comunesController::esUsuarioPadreSt();

?>

    <div class=" container-fluid bg-correo-very-ligth-grey px-5">
        <div>
            {{ csrf_field() }}
        </div>
        <div class="row justify-content-center ">
            <div class="col-12 mx-5 ">
                <div>
                    <h3 class="fw-semibold mt-3">Mis Servicios Postales</h3>
                </div>
                <div class="mt-4 px-1">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                            <a class="nav-link" href="{{url('/serviciosPostalesListado')}}" >
                                Pendientes
                            </a>
                        </li>
                        <li class="nav-item col-xs-3" >
                            <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                                Pagados
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content clearfix" id="myTabContent">
                        <div id="pendientes" class=" tab-pane fade show active" role="tabpane5">
                            <!-- grid detalle mis envios  -->
                            <div class="col-12 pt-2 ">
                                <div class="alert alert-success alertDelete d-none">
                                    Envío eliminado con Éxito
                                </div>
                                @include('common.errors')
        
                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                @if (session('warning'))
                                    <div class="alert alert-warning">
                                        {{ session('warning') }}
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-lg-12">
                                        <a name="detalles"></a>
                                        <div class="panel panel-default">
                                            <div class="panel-heading">
                                            </div>
                                            <div class="col-12 my-2">
                                                <div class="row">
                                                    <div class="d-flex justify-content-end">	
                                                        @if (session('remote_login') != null)
                                                        <div style="margin-top:10px;">
                                                            <a href="{{url('remoteLoginSIE')}}" class="btn btn-correo-primary">
                                                                Volver a SIE
                                                            </a> 
                                                            <!-- <script>alert('hola');</script> -->
                                                            <!-- <a href="{{url(App\Http\Controllers\ParametroController::getParametro('SIE_BACK_URL'))}}" class="btn btn-correo-primary">
                                                                Volver a SIE
                                                            </a> -->
                                                            <!-- <a id="myLink" href="#" onclick="sendRequest()">Send Request</a>
 
                                                            <script>
                                                                function sendRequest() {
                                                                    const url = 'https://dsie.correoargentino.com.ar/account/externallogin';
                                                        
                                                                    fetch(url, {
                                                                        method: 'GET',
                                                                        headers: {
                                                                            'UserToken': 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1bmlxdWVfbmFtZSI6Ijg4NSIsImVtYWlsIjoiRS5VR0VOSU8uQlJBSURPVC5DQUBHTUFJTC5DT00iLCJyb2xlIjpbIkVkaXQiLCJBcHByb3ZlIl0sIm5iZiI6MTczMjIwMDEzNSwiZXhwIjoxNzYzNzM2MTM1LCJpYXQiOjE3MzIyMDAxMzV9.t4C1oDDpralH6SoWQYjRiCBmtbN3DHLlVC72rfHgULo'
                                                                        }
                                                                    })
                                                                    .then(response => response.json())
                                                                    .then(data => {
                                                                        console.log('Success:', data);
                                                                    })
                                                                    .catch(error => {
                                                                        console.error('Error:', error);
                                                                    });
                                                                }
                                                            </script> -->
                                                        </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body " id="divListado">
                                                <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                                                    <style>

                                                        .btn{
                                                            margin-bottom:2px;
                                                        }
                                                        </style>
                                                        
                                                        <table class="envio-table table table-hover mcr-table table-responsive">
                                                            <thead class="cabeceratabla text-center align-middle"> 
                                                                <th class="text-correo-semibold" style="font-size: 14px;">Producto</th>
                                                                <th class="text-correo-semibold" style="font-size: 14px;">N° de orden</th>
                                                                <th class="text-correo-semibold" style="font-size: 14px;">Fecha</th>
                                                                {{-- <th>Origen</th> --}}
                                                                <th class="text-correo-semibold" style="font-size: 14px;">Destinatario</th>
                                                                <th class="text-correo-semibold" style="font-size: 14px;">Cantidad</th>
                                                                <th class="text-correo-semibold" style="font-size: 14px;">Estado</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($envios as $envio)
                                                                    <tr class="cabeceratabla text-center align-middle">
                                                                    <td class="table-text text-center">
                                                                            <div>
                                                                        @if (substr($envio->tipo_producto, 0, 1) === 'T')
                                                                        <img class="" src="{{ asset('/mcr/img/telegrama.svg') }}" alt="Telegrama">
                                        @else
                                            <img class="" src="{{ asset('/mcr/img/postal.svg') }}" alt="Encomienda">
                                        @endif
                                        </div>
                                    </td>
                                                                       {{--  <td class="table-text text-center"><div>{{ $envio->tipo_producto }} </div></td>--}}
                                                                        <td class="table-text text-center"><div>{{ $envio->orderNumber }}</div></td>
                                                                        <td class="table-text text-center"><div>{{ $envio->updated_at }}</div></td>
                                                                        {{-- <td class="table-text text-center"><div>{{ $envio->origen_calle }}</div></td> --}}
                                                                        <td class="table-text text-center"><div>{{ $envio->destino_nombre }}</div></td>
                                                                        <td class="table-text text-center"><div>{{ $envio->cantidad }}</div></td>
                                                                        <td class="table-text text-center">
                                                                        <div>
        @if ($envio->id_estado == 1)
            Pendiente de pago
        @elseif ($envio->id_estado == 10)
            Pagado
        @elseif ($envio->id_estado == 11)
            Pendiente de facturación
        @else
            {{ $envio->id_estado }}
        @endif
    </div>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                            </tbody>
                                                        </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 my-2">
                                            <div class="row">
                                                <div class="col-6 d-flex justify-content-start">	
                                                    <button style="text-decoration: none;" id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="handleDeleteEnvio( false, true);">
                                                        <i class="bi bi-trash mensaje-hover"></i>
                                                     </button>&nbsp;
                                                    <input type="hidden" id="cant_envios" value="{{ $cant_enviosComunes }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                
                            </div>
                        </div>
                        <div id="pagados" class=" tab-pane fade show active" role="tabpane5">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<br><br>
<?php echo $modals; ?>
    <!-- <div id='fCla'> -->
        @include('chatbot')

        @include('mcr.footer2')
    <!-- </div> -->
@endsection
@section('js')

<script>
    $(document).ready(function() {
        
    });
</script>

@endsection