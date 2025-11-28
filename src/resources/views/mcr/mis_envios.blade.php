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
                    <h3 class="fw-semibold mt-3">Mis Envíos</h3>
                </div>
                <div class="mt-4 px-1">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item col-xs-3" id="li_pendientes" role="presentation">
                            <button class="nav-link active" data-bs-toggle="tab" href="#pendientes" id="destino" role="tab">
                                Pendientes
                            </button>
                        </li>
						@permission('envios_operaciones')
                        <li class="nav-item col-xs-3" >
                            <a class="nav-link" href="{{url('/listadooperaciones')}}" >
                                Pagados
                            </a>
                        </li>
                        @endpermission	
                        <!-- <li class="nav-item col-xs-3" >
                            <a class="nav-link" href="{{url('/listadoconsultas')}}" >
                                Consulta
                            </a>
                        </li> -->
                        @permission('envios_childs')
                        <?php
                        if ($esPadre){
                        ?>
                        <li class="nav-item col-xs-3" >
                            <a class="nav-link" href="{{url('/listadochilds')}}" >
                            Env&iacute;os de usuario 
                            </a>
                        </li>
                        <?php
                        }
                        ?>
                        @endpermission	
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
                                        {!! session('warning') !!}
                                    </div>
                                @endif
                                @include('mcr.mis_envios_pendientes')
                            </div>
                        </div>
                        <div id="pagados" class=" tab-pane fade show active" role="tabpane5">
                           <!-- <h1>hola mundo</h1> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- MODALS -->
    <div class="modal fade rounded p-3" id="showDeleteModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 25px; height:261px">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="toDeleteID">
                    <input type="hidden" id="toDeleteAll">
                    <div class="row mb-3">
                        <div class="col-12 d-flex justify-content-center">
                            <h5 class="fw-bold tituloModalEliminarEnvio">Eliminar envío</h5>
                        </div>
                        <div class="row">
                            <div class="col-12 d-flex justify-content-center">
                                <p id="mensaje-content" class="text-center">¿Seguro que deseas eliminar este envío?</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center border-0">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="form-group">
                                <!-- <button type="button" class="btn btn-correo-secondary" data-bs-dismiss="modal">No, ir atrás</button>
                                <button type="button" class="btn btn-correo-primary" onclick="deleteEnvio($('#toDeleteID').val(), $('#toDeleteAll').val())" data-bs-dismiss="modal" >Si, eliminar</button> -->
                                <button type="button" class="btn btn-correo-secondary btoModal" data-bs-dismiss="modal">Atrás</button>
                                <button type="button" class="btn btn-correo-primary btoModal" style="background-color:#FFCC00" onclick="deleteEnvio($('#toDeleteID').val(), $('#toDeleteAll').val())" data-bs-dismiss="modal" >Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<form action="{{ url('checkout') }}" method="POST" id="formEnvioCotizar" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" class="id_envio" id="id_envios" name="id_envios" value="" >
</form>
<form action="{{ url('mod-envio') }}" method="POST" id="formModEnvio" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" id="id" name="id">
</form>
<form action="{{ url('mod-envio-fulFillment') }}" method="POST" id="formModEnvioFulFillment" class="form-horizontal" onsubmit="return false;" >
    {{ csrf_field() }}
    <input type="hidden" id="ful_id" name="id">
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
            // console.log("sss")
            if($(this).prop('checked') == true){
                $(".chkSelecTodosId").prop('checked', true);
                handleBtnState(true);
            }else{
                $(".chkSelecTodosId").prop('checked', false);
                handleBtnState(false);
            }
        });

        const handleCheckState = (value) => {
            let parent = $(value).attr('padre');

            if ( $('input:checkbox[padre="'+ parent +'"]').length == $('input:checkbox[padre="'+ parent +'"]:checked').length)
                $('#' + parent).prop('checked',true);
            else
                $('#' + parent).prop('checked',false);

            if( $(value).prop('checked') == true )
                handleBtnState(true);
            else {
                //at least one is selected
                if($('input:checkbox[padre="'+ parent +'"]:checked').length > 0)
                    handleBtnState(true);
                else
                    handleBtnState(false);
            }

        }

        const handleBtnState = (enabled) => {
            if( enabled ){
                // enabled btn cotizar, show btn delete
                $('#btnpedido').attr('disabled',false);
                $('#btnDeleteAll').removeClass('d-none');
            }else{
                $('#btnpedido').attr('disabled',true);
                $('#btnDeleteAll').addClass('d-none');
            }
        }

        const handleDeleteEnvio = (id = false, masivo = false) => {
            //save val to delete
            if(masivo)
                $("#toDeleteAll").val(true);
            else
                $("#toDeleteAll").val(false);

            if(id){
                $('#'+id).prop('checked', true)
                $("#toDeleteID").val(id);
            }

            $("#showDeleteModal").modal('show');
        }

        const deleteEnvio = (id, all) => {

            if (all === 'false') {
                confirmDeleteEnvio(id);
            } else {
                let selected = false;
                let elem = document.getElementsByName("chk_envios");

                for (let i = 0; i < elem.length; i++){
                    if (elem[i].checked) {
                        selected = true;
                        break;
                    }
                }

                if (!selected)
                    alert2("Deb&eacute;s seleccionar al menos un env&iacute;o");
                else{
                    confirmDeleteEnvio();
                }

            }
        }

        const confirmDeleteEnvio = (id) => {
            let poststr = '_token=' + el_token;
            if (id != undefined)
                poststr += '&ids=' + id;
            else
                poststr += '&ids=' + getIDs();

            $.ajax({
                url: la_url + '/envios-del',
                type: "POST",
                data: poststr,
                dataType: 'json',
                headers: {
                    'x-csrf-token': el_token
                },
                success: function( result ) {
                    var mensaje = "";
                    if (result == undefined || result.msg == undefined)
                        mensaje = "Hubo un error, intentalo nuevamente.";
                    else
                        mensaje = result.msg;

                    if (result.error == 1)
                        alert2(mensaje);
                    else{
                        $('.alertDelete').removeClass('d-none');
                        setTimeout(function () {
                            reload('mis-envios');
                        }, 500);
                    }

                },
                error: function(XMLHttpRequest, textStatus, errorThrown){
                    on_error_session(XMLHttpRequest, textStatus, errorThrown);
                },
                dataFilter: function (data, type) { return data; }
            });
        }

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

        const handleDuplicarEnvio = (id) => {
            loading();
            setTimeout(function(){
                window.location.href="{{ url('/') }}/mis-envios-duplicar?id=" + id;
            },1000);
        }

        function reload(_destino){
            if (_destino == undefined) _destino = templateurl;
            window.location.href = _destino;
        }

        const sendCotizacion = () => {
            let idsenv = getIDs();

            if (idsenv == ""){
                alert2("Debe seleccionar al menos un env&iacute;o para poder continuar");
            } else {

                // VALIDAR SI VIENE MAS DE UNA Sucursal
                var suc = new Array();
                $(".panel-body").find(".chkSelecTodosId.chkboxes").each(function(){
                    var clasesCheck = $(this).attr("class");
                    var claseSucursal = clasesCheck.split(" ");

                    if(  $( this ).prop("checked") == true  ){
                        suc.push(claseSucursal[ claseSucursal.length - 1 ]);
                    }
                });

                var flag = false;
                var anterior = "";

                for(var i=0; i < suc.length;i++ ){
                    if(anterior == "" || anterior == suc[i]){
                        anterior = suc[i];
                    }else{
                        flag = true;
                    }
                }

                if(flag==true){
                    alert2("Para cotizar debe seleccionar solo una sucursal de origen");
                }else{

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
            }
        }

        const handleModEnvio = (id) => {
            loading();
            setTimeout(function(){
                $("#id").val(id);
                document.getElementById("formModEnvio").submit();
            },500);
        }

       const handleModEnvioFulFillment = (id) => {
            loading();
            setTimeout(function(){
                $("#ful_id").val(id);
                document.getElementById("formModEnvioFulFillment").submit();
            },500);
        }

//         $(document).ready(function() {
//       if (!$('#flag').length) {
//          $('#fCla').addClass('container');
//          $('#fCla').addClass('fixed-bottom');
//       }
//    });
   
 
$(document).ready(function() {
  // Tu código aquí
  var divElement = $('.chkEnvios').find('div');
  divElement.addClass('mt-1 ps-1');
//   divElement.addClass('ps-1');
//   divElement.style.marginTop = '10px'
});
     </script>
@endsection
