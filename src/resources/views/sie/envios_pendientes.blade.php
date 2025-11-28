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
                            <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                                Pendientes
                            </button>
                        </li>
                        <li class="nav-item col-xs-3" >
                            <a class="nav-link" href="{{url('/serviciosPostalesPagados')}}" >
                                Pagados
                            </a>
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
                                                {{--Envíos Pendientes
                                                <span class="descripcion" >
                                                    ( Se mostrarán como máximo {{$carga_limite}} envios )
                                                </span>--}}
                                            </div>
                                            <div class="col-12 mb-2 d-flex justify-content-end">	
                                                @if (session('remote_login') != null)
                                                <a href="{{url('remoteLoginSIE')}}" class="me-1 btn btn-correo-primary">
                                                    Volver a SIE
                                                </a>
                                                @endif
                                                @if($cant_enviosComunes > 0)
                                                <form action="{{ url('checkout/') }}" method="GET" id="frmpedido">
                                                        {{ csrf_field() }}
                                                        {{ method_field('checkout') }}
                                                        @permission('pedidos')
                                                        <button type="button" onclick="sendCotizacion()" class="btn btn-correo-primary"
                                                        id="btnpedido" disabled>
                                                        Cotizar
                                                        </button>
                                                    @endpermission
                                                </form>
                                                @endif                                            
                                            </div>
                                            <div class="col-12   d-flex justify-content-start">	
                                                <p class="p-0 m-0" id="cambiar-seleccionados">0</p>&nbsp; <p class="p-0 m-0">seleccionado</p>
                                            </div>
                                            <div class="panel-body " id="divListado">
                                                <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                                                    <style>

                                                        .btn{
                                                            margin-bottom:2px;
                                                        }
                                                        </style>
                                                        <!-- table-striped -->
                                                        <table class="  envio-table table table-hover mcr-table table-responsive">
                                                            <thead class="cabeceratabla text-center align-middle"> 
                                                                <th id="thSelTodos" class="clsthSelTodos" >				
                                                                    <div class="checkbox checkbox-primary pe-1" style=" display: flex; justify-content: center; align-items: center; height: 100%; ">
                                                                        <input style="width: 18px; height: 18px;"  id="chkSeleccionarTodos" type="checkbox" class="chkradios" name="chk_envios_todos"  >
                                                                        <!-- <label for="chkSeleccionarTodos" style="white-space:nowrap;font-weight:bold;">
                                                                            Sel. Todos
                                                                        </label>  -->
                                                                    </div>
                                                                </th>
                                                                <th>
                                                                

                                                                </th>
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
                                                                    <tr>
                                                                        <td class="table-text chkEnvios text-center"> 
                                                                            <div class="checkbox checkbox-primary">   
                                                                                <input style="width: 18px; height: 18px;" type="checkbox" class="chkSelecTodosId *chkboxes" name="chk_envios"  id="{{$envio->id}}" onclick="handleCheckState(this);" padre="chk_envios_todos"/>
                                                                                <label for="{{$envio->id}}">&nbsp;</label>
                                                                            </div>
                                                                        </td>
                                                                        <td class="table-text text-center">
                                                                            <div class="row">
                                                                                <div class="btn-group dropend">
                                                                                    <button class="btn btn-outline rounded" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                        <i class="bi bi-three-dots-vertical"></i>
                                                                                    </button>
                                                                                    <ul class="dropdown-menu">          
                                                                                            <button type="button" class="dropdown-item dropdownMisEnviosPagados" alt="Ver"  onclick="sendEliminar('{{ $envio->id }}')">
                                                                                                Cancelar
                                                                                            </button>
                                                                                        </li>
                                                                                        
                                                                                    </ul>
                                                                                </div>
                                                                            </div>    
                                                                        </td>
                                                                        <td class="table-text text-center">
                                                                            <div>
                                                                        @if (substr($envio->tipo_producto, 0, 1) === 'T')
                                                                        <img class="" src="{{ asset('/mcr/img/telegrama.svg') }}" alt="Telegrama">
                                        @else
                                            <img class="" src="{{ asset('/mcr/img/postal.svg') }}" alt="Encomienda">
                                        @endif
                                        </div>
                                    </td>
                                                                        {{--<td class="table-text text-center"><div>{{ $envio->tipo_producto }} </div></td>--}}
                                                                        <td class="table-text text-center"><div>{{ $envio->orderNumber }}</div></td>
                                                                        <td class="table-text text-center"><div>{{ $envio->created_at }}</div></td>
                                                                        {{-- <td class="table-text text-center"><div>{{ $envio->origen_calle }}</div></td> --}}
                                                                        <td class="table-text text-center"><div>{{ $envio->destino_nombre }}</div></td>
                                                                        <td class="table-text text-center"><div>{{ $envio->cantidad }}</div></td>
                                                                        <td class="table-text text-center">
    <div>
        @if ($envio->id_estado == 1)
            Pendiente de pago
        @elseif ($envio->id_estado == 10)
            Pagado
        @else
            {{ $envio->id_estado }}
        @endif
    </div>
</td>                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 my-2">
                                            <div class="row">
                                                <div class="col-6 d-flex justify-content-start">	
                                                    {{-- <button style="text-decoration: none;" id="btnDeleteAll" class="btn btn-correo-link-primary d-none" onclick="handleDeleteEnvio( false, true);">
                                                        <i class="bi bi-trash mensaje-hover"></i>
                                                     </button>&nbsp; --}}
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

<!-- MODALS -->
<form action="{{ url('checkoutSIE') }}" method="POST" id="formEnvioCotizar" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" class="id_envio" id="id_envios" name="id_envios" value="" >
</form>
<form action="{{ url('cancelarServicioPostal') }}" method="POST" id="formEnvioEliminar" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" class="id_envio" id="id_envio" name="id_envio" value="" >
</form>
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
            $("input[type='checkbox']").change(function() {
                // Obtiene el número de checkboxes/radios seleccionados
                var cantidadSeleccionados = $(".chkSelecTodosId:checked").length;

                // Muestra la cantidad en la consola (puedes realizar otras acciones aquí)
                // console.log("Número de checkboxes/radios seleccionados: " + cantidadSeleccionados);
                $("#cambiar-seleccionados").text(cantidadSeleccionados);

            });
        });
        // parche para borrar el boton del footer del modal generico
        $('#mensajeModalFooterGen').remove();

        $("#showDeleteModal").on('hide.bs.modal', function(){
            handleBtnState(false);
        });

        $(".chkradios").change(function(){
             console.log("sss")
            if($(this).prop('checked') == true){
                $(".chkSelecTodosId").prop('checked', true);
                handleBtnState(true);
            }else{
                $(".chkSelecTodosId").prop('checked', false);
                handleBtnState(false);
            }
        });

        const handleCheckState = (value) => {
            console.log('handleCheckState');

            let parent = $(value).attr('chkSeleccionarTodos');

            if ( $('input:checkbox[chkSeleccionarTodos="'+ parent +'"]').length == $('input:checkbox[chkSeleccionarTodos="'+ parent +'"]:checked').length)
                $('#' + parent).prop('checked',true);
            else
                $('#' + parent).prop('checked',false);

            if( $(value).prop('checked') == true )
                handleBtnState(true);
            else {
                //at least one is selected
                if($('input:checkbox[chkSeleccionarTodos="'+ parent +'"]:checked').length > 0)
                    handleBtnState(true);
                else
                    handleBtnState(false);
            }

        }

        const handleBtnState = (enabled) => {
            console.log('test');
            if( enabled ){
                // enabled btn cotizar, show btn delete
                $('#btnpedido').attr('disabled',false);
                $('#btnDeleteAll').removeClass('d-none');
            }else{
                $('#btnpedido').attr('disabled',true);
                $('#btnDeleteAll').addClass('d-none');
            }
            if($('input:checkbox[padre="chkSeleccionarTodos"]:checked').length > 1){
        	$('#btnpedido').attr('disabled',true);
        	console.log('Sólo puede cotizar un oficio a la vez.')
        	// $("#small-grilla-errors").append("<br>Sólo puede cotizar un oficio a la vez.");
        } else {
        	// $("#small-grilla-errors").html(' ');
        }
        }

        // function selTodos(obj){
        //     var chequeado = obj.checked;
        //     var elem = document.getElementsByName("chk_envios");
        //     for (var i=0;i<elem.length;i++){
        //         elem[i].checked = chequeado;
        //     }
        // }

        const getIDs = () => {
            let elem = document.getElementsByName("chk_envios");
            let ids = "";

            for (let i = 0; i < elem.length; i++){
                if (elem[i].checked)
                    ids += elem[i].getAttribute("id") + ";";

            }

            if (ids != "")
                ids = ids.substr(0,ids.length-1);

            
            return ids;
        }

        function reload(_destino){
            if (_destino == undefined) _destino = templateurl;
            window.location.href = _destino;
        }

        const sendCotizacion = () => {
            let idsenv = getIDs();
            console.log("cotizando...");

            $.ajax({
                url: la_url + '/misEnviosConsultaActivado',
                type: "POST",
                dataType: 'json',
                headers: {
                    'x-csrf-token': el_token
                },
                success: function(result){
                    if(result.verificar==1){
                        loading();
                        setTimeout(function(){
                            $("#id_envios").val(getIDs());
                            document.getElementById("formEnvioCotizar").submit();
                        },500);
                    }else{
                        alert2("Estamos procesando el alta del usuario, por favor espere unos minutos y vuelva a intentarlo.")
                    }

                },
                error: function(XMLHttpRequest, textStatus, errorThrown){
                    unloading();
                    on_error_session(XMLHttpRequest, textStatus, errorThrown);
                },
                dataFilter: function (data, type) { return data; }
            });
        }
        const sendEliminar = (id) => {
            $("#id_envio").val(id);
            document.getElementById("formEnvioEliminar").submit();
        }   
 
        $(document).ready(function() {
        // Tu código aquí
        var divElement = $('.chkEnvios').find('div');
        divElement.addClass('mt-1 ps-1');
        });
     </script>
@endsection