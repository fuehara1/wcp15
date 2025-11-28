@extends('layouts.app_correo')
@section('content')
<style>.dvsep{height:40px;}.dvsep20{height:20px;}.control-label{text-align:right;}.hReq{font-weight:bold;color:red !important;}
#fdesde{max-width:110px;background-color:white;}
#fhasta{max-width:110px;background-color:white;}
.sidebar-nav{display:none;}
#page-wrapper{margin-left:0px !important;}
.spTN{
	background-color:#E3E4E4;
	color:black;
	margin-left:10px;
	margin-right:10px;
}
.tblMovimientos{background-color:#FAC32D;color:#15539B;width:100%;}
.trHeaderMovimientos{background-color:#15539b;color:#fac32d;font-weight:bold;}
.tdHeaderMovimientos{padding:5px;}
.trMovimientos{}
.tdMovimientos{font-weight:bold;padding:5px;border-bottom:1px dashed #15539d;}
</style>
<script src="{{ asset('js/envios.js') }}"></script>
<script src="{{ asset('js/pager.js') }}"></script>
<script>
var	pag = "0";
var	sortc = "FECHA_CREACION";
var	sortr = "1";
function resetOrders(){
	pag = "0";
	sortc = "FECHA_CREACION";
	sortr = "1";
}
var templateurl = "listadoseguimientos";
var eltoken = "<?php echo csrf_token() ?>";
var laurl= "{{ url('/') }}";
function consultar(_pag,_sortc,_sortr){
	loading();
	if (_pag == undefined){
		resetOrders();
	}else 	{
			pag = _pag;
			sortc = _sortc;
			sortr = _sortr;
			}
	var poststr = '_token = <?php echo csrf_token() ?>';
	var filtros = "";
	filtros += "&pag=" + pag;
	filtros += "&sortc=" + sortc;
	filtros += "&sortr=" + sortr;
	poststr += filtros;
	
	var url= "{{ url('/') }}";
	window.jQuery.ajax({
	type: "POST",
	url: url + '/qlistadoget_seguimiento',
	data: poststr,
	dataType: 'text',
	success: function(result){
		unloading();
		var mensaje = "";
		if (result == undefined)
			mensaje = "Hubo un error, intentelo nuevamente.";
		else
			mensaje = result;
			$("#contenedor_tabla").html(mensaje);
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
var resultado = "";
var tabla2;
function seguimiento(id){
	loading();
	var poststr = '_token = <?php echo csrf_token() ?>' + '&id=' + id;
	
	var url= "{{ url('/') }}";
	window.jQuery.ajax({
	type: "POST",
	url: url + '/consultarseguimiento',
	data: poststr,
	dataType: 'json',
	success: function(result){
		unloading();
		var mensaje = "";
		if (result == undefined){
			alert2("Hubo un error, intentelo nuevamente.");
		}else{
				if (result.error == "2"){
					alert("Hubo un error, vuelva a intentarlo.");
					logout();
					return;
				} 	else if (result.error == "1") {
						alert2(result.msg);
				}	else	{
					var movs   = result.movimientos;
					eval("movs = " + result.movimientos);
					var tabla  = "<table class='tblMovimientos' >";
						tabla += "<tr class='trHeaderMovimientos' ><td class='tdHeaderMovimientos' >Fecha</td><td class='tdHeaderMovimientos' >Planta</td><td class='tdHeaderMovimientos' >Historia</td>";
						tabla += "<td class='tdHeaderMovimientos' >Estado</td>";
						tabla += "</tr>";
					for (var i=0;i<movs.length;i++){
						tabla += "<tr class='trMovimientos' ><td class='tdMovimientos' >" + movs[i]["fecha"] + "</td><td class='tdMovimientos' >" + movs[i]["planta"] + "</td><td class='tdMovimientos' >" + movs[i]["historia"] + "</td>";
						tabla += "<td class='tdMovimientos' >" + movs[i]["estado"] + "</td>";
						tabla += "</tr>";
					}
					tabla += "</table>";
					tabla2 = tabla;
					resultado = movs;
					alert2(tabla,"",{"lblTitle":"<span class='spMovimientos' >Movimientos del env&iacute;o</span><span class='spTN' >" + result.tn + "</span>"});		
							
				}
		}
	},
	error: function(XMLHttpRequest, textStatus, errorThrown){
		unloading();
		on_error_session(XMLHttpRequest, textStatus, errorThrown);
	},
	dataFilter: function (data, type) { return data; }
	});
}
jQuery(document).ready(function(){
	$.ajaxSetup({    
	headers: {'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'}
	});
	consultar();
});
function reload(){
	$("#pag").val("0");
	goPage(0);
}
</script>
<div class="envio">
    <div class="row">
		<div >
			<h1 class="page-header"><!--svg class="icono_svg" style="font-size:2em;vertical-align:middle;color:#aaa"><use xlink:href="#icono-satelite"></use></svg--><?php echo $titulo; ?></h1>
		</div>
    </div>
    <!-- Bootstrap Boilerplate... -->
    <div class="row">
         <div class="col-lg-12">
            <!-- Current Envios -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Env&iacute;os del usuario
                    </div>
                    <div class="panel-body">
						<div class="table-responsive" id="contenedor_tabla" >
						</div>
                    </div>
                </div>
        </div>
        <div class="col-lg-12 text-center">
			<button class="btn btn-success" id="btnGoBack" onclick="goto('{{ url('/') }}/{{ $goback }}');">
				<!--i class='fa fa-tachometer fa-tachometer'></i><i class='fa fa-angle-left fa-fw'></i-->{{ $gobacktxt }}</a>
			</button><br/><br/>
        </div>
    </div>
 </div>
<?php echo $modals; ?>
@endsection


    
