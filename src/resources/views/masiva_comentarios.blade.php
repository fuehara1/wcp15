				<div class="form-group row pt-2">
					<div class=" align-text-top col-sm-2 " style="font-weight: bolder;">Campo</div>
					<div class=" align-text-top col-sm-7 " style="font-weight: bolder;">Descripci&oacute;n</div>
					<div class=" align-text-top col-sm-3  text-center" style="font-weight: bolder;">Condiciones</div>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" >
					<div class="col-lg-6" ></div>
				<div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">tipo_producto</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el tipo de env&iacute;o que quiere realizar: <?php echo $tipoProductosSucursal; ?>, UP (PAQ.AR HOY).</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">largo</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el largo del paquete en cent&iacute;metros. S&oacute;lo se aceptan valores num&eacute;ricos con hasta 3 decimales separados por un punto (.)</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">ancho</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el ancho del paquete en cent&iacute;metros. S&oacute;lo se aceptan valores num&eacute;ricos con hasta 3 decimales separados por un punto (.).</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">altura</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el ancho del paquete en cent&iacute;metros. S&oacute;lo se aceptan valores num&eacute;ricos con hasta 3 decimales separados por un punto (.).</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">peso</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el peso del paquete en Kilos. S&oacute;lo se aceptan valores num&eacute;ricos con hasta 3 decimales separados por un punto (.).<br>
						<div class='spImportantComment' >Es importante que el peso del paquete sea informado correctamente ya que ante diferencias podr&iacute;a ser rechazado en la sucursal.</div>
					</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">valor_del_contenido</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el valor del contenido del paquete en pesos argentinos (<b>No constituye un seguro</b>). S&oacute;lo se aceptan valores num&eacute;ricos con hasta 2 decimales separados por un punto (.).</label>  <!-- kb-53 -->
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">provincia_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el c&oacute;digo de la provincia de destino a la que solicita que se dirija el env&iacute;o.<br>Para conocer el c&oacute;digo correspondiente, descarg&aacute; el archivo de c&oacute;digos de sucursales y busc&aacute; en la primer columna aquel que corresponda a la provincia de destino.</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">sucursal_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el c&oacute;digo de la sucursal de destino a la que quer&eacute;s que se dirija el env&iacute;o.<br>Para conocer el c&oacute;digo correspondiente, descarg&aacute; el archivo de c&oacute;digos de sucursales.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Completar únicamente si el destinatario retirar&aacute; el env&iacute;o en sucursal o en un locker.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">localidad_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar la localidad del domicilio a la que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Se omitir&aacute; si se ingresa sucursal_destino. Solo se aceptan números, letras y puntos.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">calle_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar la calle del domicilio al que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Se omitir&aacute; si se ingresa sucursal_destino.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">altura_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar la altura del domicilio al que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Se omitir&aacute; si se ingresa sucursal_destino.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">piso</label>
					<label class=" align-text-top col-sm-7 ">De corresponder, ingresar piso del domicilio al que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Se omitir&aacute; si se ingresa sucursal_destino.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">dpto</label>
					<label class=" align-text-top col-sm-7 ">De corresponder, ingresar el departamento del domicilio al que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Se omitir&aacute; si se ingresa sucursal_destino.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">codpostal_destino</label>
					<label class=" align-text-top col-sm-7 ">Ingresar c&oacute;digo postal del domicilio al que solicita que se dirija el env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center">Se omitir&aacute; si se ingresa sucursal_destino.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">destino_nombre</label>
					<label class=" align-text-top col-sm-7 ">Ingresar nombre y apellido del destinatario del env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">destino_email</label>
					<label class=" align-text-top col-sm-7 ">Ingresar direcci&oacute;n de e-mail del destinatario del env&iacute;o. Debe ser v&aacute;lido.</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">cod_area_tel</label>
					<label class=" align-text-top col-sm-7 ">Ingresar c&oacute;digo de &aacute;rea correspondiente al destinatario del env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Opcional.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">tel</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el tel&eacute;fono del destinatario del env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center lbltypefield">Opcional.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">cod_area_cel</label>
					<label class=" align-text-top col-sm-7 ">Ingresar c&oacute;digo de &aacute;rea del celular del destinatario.</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>
				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">cel</label>
					<label class=" align-text-top col-sm-7 ">Ingresar celular del destinatario del env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>

				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">numero_orden</label>
					<label class=" align-text-top col-sm-7 ">Ingresar el Número de Órden del env&iacute;o.</label>
					<label class=" align-text-top col-sm-3  text-center">Opcional.</label>
				</div>
				<div class="row pb-3 row-div dvsep_commentmas" ><div class="col-lg-6" ></div><div class="col-lg-6" ></div></div>

				<div class="form-group  row">
					<label class=" align-text-top col-sm-2 ">El archivo:</label>
					<label class=" align-text-top col-sm-7 ">
						<div class='spImportantComment' >Es importante que el sistema que usted utilice para generar el archivo, lo genere con codificaci&oacute;n UTF-8.<br>No son aceptados caracteres como: &ntilde;, acentos y caracteres especiales (Ej: # $ % etc.)</div>
					</label>
					<label class=" align-text-top col-sm-3  text-center">Obligatorio.</label>
				</div>
				<br>
				<!-- DEPRECATED
						V201805301049
						La primer fila del archivo debe tener los t&iacute;tulos de los campos.<br>
						La cantidad m&aacute;xima de env&iacute;os por archivo es de 100 filas.<br>
						Se permite la carga del archivo descargado de la p&aacute;gina <span style="font-weight:bold;" >(Plantilla_Carga_Masiva.csv)</span>, archivos con distinto formato no ser&aacute;n validados.<br>
						No deje filas vac&iacute;as intermedias.<br>
						La &uacute;ltima fila no debe ser vac&iacute;a ni presentar salto de l&iacute;nea.<br>
						Los c&oacute;digos de tipos de productos son:<?php echo $tipoProductosSucursal; ?><br>
						Los valores de peso (en kilos), ancho (en cmts), largo(en cmts), altura(en cmts) y valor declarado (en pesos argentinos) son obligatorios, deben ser num&eacute;ricos de hasta 3 decimales (ej 23.403).<br>
						Tener en cuenta que si ingresa la sucursal de destino, se omitir&aacute;n los valores: localidad, calle, altura de calle, piso, departamento y c&oacute;digo postal.<br>
						La provincia es obligatoria.<br>
						El tipo de producto es obligatorio.<br>
						Si ingresa provincia y sucursal de destino, la calle y altura no es obligatoria.<br>
						Si ingresa provincia, localidad, calle y altura la sucursal de destino no es obligatoria.<br>
						El piso y departamento es opcional y s&oacute;lo debe ingresarse cuando ingrese localidad, calle y altura.<br>
						La localidad s&oacute;lo acepta letras y n&uacute;meros.<br>
						El c&oacute;digo postal de destino es obligatoro cuando no se ingresa sucursal de destino.<br>
						El nombre del destino es obligatorio.<br>
						El campo email es obligatorio y debe ser v&aacute;lido.<br>
						El c&oacute;digo de area del tel&eacute;fono es opcional.<br>
						El tel&eacute;fono es opcional.<br>
						El celular es obligatorio.<br>
				-->		
						