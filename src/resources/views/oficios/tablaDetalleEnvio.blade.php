{{--
 @fechamod 20180528-1057
 @version 1.0.3
 @modifications
 20180528 - GCar - Se cambia valor declarado por valor del contenido.
--}}
<style>
 .subtitulo {
  border-top-color: white;
  border-right-color: white;
  border-bottom-color: white;
  border-left-color: white;
  border-top-width: 3px;
  border-right-width: 3px;
  border-bottom-width: 3px;
  border-left-width: 3px;
  border-top-style: solid;
  border-right-style: solid;
  border-bottom-style: solid;
  border-left-style: solid;
  background-color: #dedede;
  width: 25%;
}

.titulo {
  background-color: #B6B6B6;
  width: 25%;
  color:white;
}

.tabladatos {
  color: #636B6F;
  font-weight: bold;
}

.tddatos {
  font-weight: normal;
}

.recoleccion{
	display:inline;
	margin-left: 10px;
	margin-bottom: 10px;
}
</style>

<div id="divtabladatos" style="display:none">
 <h3 class="tituloTN" ></h3>
 <table class="tabladatos" style="width: 100%; " id="tabladatos" border="0" cellspacing="0">
      <tbody>
        <tr>
          <td class="titulo">Origen<div class="recoleccion"></div> <br>
          </td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
		  <td class="titulo"><br>
          </td>
        </tr>
        <tr class="titulos-origen">
          <!-- td class="subtitulo">Provincia<br>
          </td-->
          <td class="subtitulo">Sucursal<br>
          </td>
          <td class="subtitulo">Mail<br>
          </td>
		  <td class="subtitulo"><br>
          </td>
		   <td class="subtitulo"><br>
          </td>
        </tr>
        <tr class="datos-origen">
          <!-- td id="tdmprovincia" class="tddatos">-&nbsp;
          </td -->
          <td id="tdmsucursal" class="tddatos">-&nbsp;
          </td>
          <td id="tdmmail" class="tddatos">-&nbsp;
          </td>
		  <td id="tdmlocalidad" class="tddatos">-&nbsp;
          </td>
        </tr>
        <tr>
          <td class="titulo">Destino<br>
          </td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
		 
        </tr>
		  <tr>

        <tr>
          <td class="subtitulo">Nombre / Razón social<br>
          </td>
          <td class="subtitulo">Provincia<br>
          </td>
          <td class="subtitulo" id="tdmtitulolocalidad">Localidad<br>
          </td>
          <td class="subtitulo">Calle<br>
          </td>
        </tr>
        <tr>
          <td id="tdmnombredest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmprovinciadest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmlocalidaddest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmcalledest" class="tddatos">-&nbsp;
          </td>
        </tr>
        <tr>
          <td class="subtitulo">Altura<br>
          </td>
          <td class="subtitulo">Piso<br>
          </td>
          <td class="subtitulo">Dpto<br>
          </td>
		  <td class="subtitulo">Tipo de Entrega<br>
          </td>
         
        </tr>
        <tr>
          <td id="tdmalturadest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmpisodest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmdptodest" class="tddatos">-&nbsp;
          </td>
		  <td id="tdmdptoentrega" class="tddatos">-&nbsp;
          </td>
		</tr>  
		
        <tr>
          <td class="subtitulo">Código postal</td>
          <td class="subtitulo">Código Área</td>
          <td class="subtitulo">Teléfono</td>
          <td class="subtitulo">Celular</td>
        </tr>
        <tr>
          <td id="tdmcpdest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmcodareadest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmtelefonodest" class="tddatos">-&nbsp;
          </td>
          <td id="tdmcelulardest" class="tddatos">-&nbsp;
          </td>
        </tr>
		<tr >
          <td colspan=4 class="subtitulo">Observaciones</td>
        </tr>
		<tr >        
		  <td colspan=4 id="tdmobservacionesdest" class="tddatos">-&nbsp&nbsp&nbsp&nbsp;
          </td>
        </tr>
        <tr>
          <td class="titulo">Datos del paquete</td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
          <td class="titulo"><br>
          </td>
        </tr>
        <tr>
          <td class="subtitulo">Tipo de producto</td>
          <td class="subtitulo">Peso (kg)</td>
          <td class="subtitulo">Largo (cm)</td>
          <td class="subtitulo">Ancho (cm)</td>
        </tr>
        <tr>
          <td id="tdmtipoproducto" class="tddatos">-&nbsp;
          </td>
          <td id="tdmpeso" class="tddatos">-&nbsp;
          </td>
          <td id="tdmlargo" class="tddatos">-&nbsp;
          </td>
          <td id="tdmancho" class="tddatos">-&nbsp;
          </td>
        </tr>
        <tr>
          <td class="subtitulo">Altura (cm)</td>
          <td class="subtitulo">Valor del contenido</td>
          <td class="subtitulo">Estado</td>
          <td class="subtitulo">Precio</td>
        </tr>
        <tr>
          <td id="tdmaltura" class="tddatos">-&nbsp;
          </td>
          <td id="tdmdeclarado" class="tddatos">-&nbsp;
          </td>
          <td id="tdmestado" class="tddatos">-&nbsp;
          </td>
		  <td id="tdmprecio" class="tddatos">-&nbsp;
          </td>
        </tr>
      </tbody>
    </table>
 </div>
 

<script>
		function detalles(id) {  
			
			var url= "{{ url('/detalleenvio') }}" + '/' + id;
			var html = '';
			$.ajax({
				type: "get",
				url: url ,
				data:'_token = <?php echo csrf_token() ?>',
				success: function( msg ) {
					//console.log(msg);
					r = {};
					r = msg[0];
					if (! r.error) {
						 
						if (r.oprnombre == undefined || r.oprnombre == null) r.oprnombre = "";	
						if (r.olcnombre == undefined || r.olcnombre == null) r.olcnombre = "";	
						if (r.osunombre == undefined || r.osunombre == null) r.osunombre = "";							
						if (r.destino_mail == undefined || r.destino_mail == null) r.destino_mail = "";	
						if (r.destino_nombre == undefined || r.destino_nombre == null) r.destino_nombre = "";	
						if (r.dprnombre == undefined || r.dprnombre == null) r.dprnombre = "";	
						if (r.dlcnombre == undefined || r.dlcnombre == null) r.dlcnombre = "";	
						if (r.destino_calle == undefined || r.destino_calle == null) r.destino_calle = "";	
						if (r.destino_altura == undefined || r.destino_altura == null) r.destino_altura = "";	
						if (r.destino_piso == undefined || r.destino_piso == null) r.destino_piso = "";	
						if (r.destino_departamento == undefined || r.destino_departamento == null) r.destino_departamento = "";	
						if (r.destino_observaciones == undefined || r.destino_observaciones == null) r.destino_observaciones = "";	
						if (r.destino_cp == undefined || r.destino_cp == null) r.destino_cp = "";	
						if (r.destino_cod_area == undefined || r.destino_cod_area == null) r.destino_cod_area = "";	
						if (r.destino_telefono == undefined || r.destino_telefono == null) r.destino_telefono = "";	
						if (r.destino_cod_area_celular == undefined || r.destino_cod_area_celular == null) r.destino_cod_area_celular = "";	
						if (r.destino_celular == undefined || r.destino_celular == null) r.destino_celular = "";	
						if (r.tpnombre == undefined || r.tpnombre == null) r.tpnombre = "";	
						if (r.peso == undefined || r.peso == null) r.peso = "";	
						if (r.largo == undefined || r.largo == null) r.largo = "";	
						if (r.ancho == undefined || r.ancho == null) r.ancho = "";	
						if (r.altura == undefined || r.altura == null) r.altura = "";	
						if (r.valor == undefined || r.valor == null) r.valor = "";
						if (r.descripcion == undefined || r.descripcion == null) r.descripcion = "";
						if (r.dsunombre == undefined || r.dsunombre == null) r.dsunombre = "";
						if (r.precioTotal == undefined || r.precioTotal == null) r.precioTotal = "";	
						
						
						
						//console.log(r.logistica);
						if(r.logistica == 'pickup'){
							$('.tabladatos .recoleccion').html(r.logistica);
						}
						
						//$('.tabladatos .recoleccion').html(r.recoleccion);
						
						$('.tabladatos #tdmprovincia').html(r.oprnombre);
						
					//	if( r.recoleccion == '' ){
							$('.tabladatos #tdmsucursal').html(r.osunombre);
					//	}else{
					//	    $('.tabladatos .titulos-origen').hide();
					//		$('.tabladatos .datos-origen').hide();
					//	}

						$('.tabladatos #tdmmail').html(r.destino_mail);
						$('.tabladatos #tdmnombredest').html(r.destino_nombre);
						$('.tabladatos #tdmprovinciadest').html(r.dprnombre);
						$('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
						$('.tabladatos #tdmcalledest').html(r.destino_calle);
						$('.tabladatos #tdmalturadest').html(r.destino_altura);
						$('.tabladatos #tdmpisodest').html(r.destino_piso);
						$('.tabladatos #tdmdptodest').html(r.destino_departamento);
						$('.tabladatos #tdmdptoentrega').html(r.tipo_entrega);
						if(r.destino_observaciones){
							$('.tabladatos #tdmobservacionesdest').html(r.destino_observaciones);
						}else{
							$('.tabladatos #tdmobservacionesdest').html("&nbsp;");
						}
						$('.tabladatos #tdmcpdest').html(r.destino_cp);
						$('.tabladatos #tdmcodareadest').html(r.destino_cod_area);
						$('.tabladatos #tdmtelefonodest').html(r.destino_telefono);
						$('.tabladatos #tdmcelulardest').html(r.destino_cod_area_celular + ' ' + r.destino_celular);
						$('.tabladatos #tdmtipoproducto').html(r.tpnombre);
					
						$('.tabladatos #tdmlargo').html(formatNumber.new(r.largo));
						$('.tabladatos #tdmancho').html(formatNumber.new(r.ancho));
						$('.tabladatos #tdmaltura').html(formatNumber.new(r.altura));
						$('.tabladatos #tdmdeclarado').html(formatNumber.new(r.valor));
						
						
						//console.log("dvEstado-"+id);
						
						$('.tabladatos #tdmestado').html($(".dvEstado-"+id).text().trim());
						//$('.tabladatos #tdmestado').html(r.descripcion);
						
						if(r.tn!=null){
							$('#divtabladatos .tituloTN').html('TN:' + r.tn);
						}
						//precio del paquete
						var precioTotal = r.precioTotal;
						if( r.precioTotal != "" ){		
							precioTotal = precioTotal.toString();
							precioTotal = precioTotal.replace( ',', '' );	
							precioTotal = precioTotal.replace( '.', ',' );
						}
						$('.tabladatos #tdmprecio').html( precioTotal);

						var peso = r.peso;
						if( r.peso != "" ){	
							peso = peso/1000;	
							peso = peso.toString();
							peso = peso.replace( '.', ',' );
						}
					
						$('.tabladatos #tdmpeso').html(peso);	
							
										
						var valor = r.valor;
						if( r.valor != "" ){		
							valor = valor.toString();
							
							valor = valor.replace( ',', '' );	
							valor = valor.replace( '.', ',' );
						}
						$('.tabladatos #tdmdeclarado').html(valor);			
										
										
						if (r.dsunombre){ //o tiene sucursal de impo o tiene localidad
							$('.tabladatos #tdmtitulolocalidad').html('Sucursal');
							$('.tabladatos #tdmlocalidaddest').html(r.dsunombre);
						} else {
							$('.tabladatos #tdtitulolocalidad').html('Localidad');
							$('.tabladatos #tdmlocalidaddest').html(r.dlcnombre);
						}
						
						
						
						
						contenido = '';
						contenido = $('#divtabladatos').html();
						
						
						alert3(contenido,undefined,{'lblTitle':'<i class="fa fa-icon fa-search-plus"></i> Detalles del envío','lblAceptar':'Cerrar detalle'},{'transform':'scale(0.5)','transition':'all 0.5s ease'},{'transform':'scale(1)'})
					} else {
						alert2(r.error);
					}
				}
			});
		}

</script>
