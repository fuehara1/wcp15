<?php 
	$data_dif = $data["data_dif"];
	$total	= count($data_dif);
 
	if ( $total > 0 ) {
?>
<hr>
<div class="table-responsive">
	<div class="row">
		<div class="col-sm-12">Total Registros: <?php echo $total; ?></div>
	</div>	
	<br/>
	- En Mi Correo: 
	<button  style="border-radius:25px;border:0px solid silver;background:gainsboro">Si</button>, 
	<button style="border-radius:25px;border:0px solid silver;background:crimson;color:white;">No</button> | 
	- En Sap: 1 (Impacto), 0 (No Impacto), mas de 1 (Impacto mas de una vez)
	| <a href="#" style="color:#333;" onclick="alert('Estados de MercadoPago\n\n- pending - El usuario no completo el proceso de pago todavía.\n- approved - El pago fue aprobado y acreditado.\n- authorized - El pago fue autorizado pero no capturado todavía.\n- in_process - El pago está en revisión.\n- in_mediation - El usuario inició una disputa.\n- rejected - El pago fue rechazado. El usuario podría reintentar el pago.\n- cancelled - El pago fue cancelado por una de las partes o el pago expiró.\n- refunded - El pago fue devuelto al usuario.\n- charged_back - Se ha realizado un contracargo en la tarjeta de crédito del comprador.')">Estados MP</a>
	<br/>
	<table  class="table table-striped envio-table" style="margin-top:7px;">
		<thead> 
			<th></th>
			<th>Portal</th>
			<th>sap</th>
			<th>Msg</th>
			<th>id</th>
			<th>date_created</th>		
			<th>date_approved</th>
			<th>date_last_updated</th>
			<th>external_reference</th>
			<th>status</th>		
			<th>status_detail</th>				
			<th>transaction_amount</th>		
		</thead>											
		<tbody>
			<?php 
				$payment_anterior = "-1";
				for($i = 0; $i < $total; $i++ ) { 
			?>
				<?php 
					$id = $data_dif[$i]->payment_id; 
					$date_created = $data_dif[$i]->date_created;
					$date_created = explode("T", $date_created);
					$date_created = count($date_created) > 1 ? $date_created[0] . "<br/><small>" . $date_created[1] ."</small>" : $date_created[0];	
					$date_approved = $data_dif[$i]->date_approved;
					$date_approved = explode("T", $date_approved);			
					$date_approved = count($date_approved) > 1 ? $date_approved[0] . "<br/><small>" . $date_approved[1] ."</small>" : $date_approved[0];			
					$date_last_updated = $data_dif[$i]->date_last_updated;			
					$date_last_updated = explode("T", $date_last_updated);			
					$date_last_updated = count($date_last_updated) > 1 ? $date_last_updated[0] . "<br/><small>" . $date_last_updated[1] ."</small>" : $date_last_updated[0];							
					$status = $data_dif[$i]->payment_status;
					$portal_fecha = $data_dif[$i]->portal_fecha;
					$styleTD = "";
					if ( $status != "approved" ) {
						$styleTD = "style='background:#fbeaac;'";
					}
					$textRepetido = "";
					if ( $payment_anterior == $id ) {
						$styleTD = "style='background:#d9edf7;'";						
						$textRepetido = " [R]";
					}
					$payment_anterior = $id;
					$sap = $data_dif[$i]->sap; // 1 = OK, null = NO impacto en SAP y Mayor a 1 = Impacto mas de una vez en SAP.
					$bg_sap = "crimson";
					$txt_sap = "white";
					if ( $sap == "1" ) {
						$bg_sap = "gainsboro";	
						$txt_sap = "black";
					}
					$OK_PAGO = "ERR";
					$MI_CORREO_IMPACTO = ($data_dif[$i]->MSG == "" ? "No" : "Si");
					if ( $MI_CORREO_IMPACTO == "Si" && $sap == "1" ) 
						$OK_PAGO = "OK";
				?>
				<tr>
					<td <?php echo $styleTD;?> class="text-right" ><?php echo ($i+1) . " " . $textRepetido;?></td>
					<td <?php echo $styleTD;?>>
						<a href="#" style="
							text-align:center;border-radius:50px;border:0px solid silver;
							background:<?php echo ($data_dif[$i]->MSG == "" ? "crimson" : "gainsboro");?>;
							color:<?php echo ($data_dif[$i]->MSG == "" ? "white" : "black");?>;
							font-weight:bold;display:block;width:24px;height:24px;padding:4px;">
								<?php echo ($data_dif[$i]->MSG == "" ? "No" : "Si");?>
						</a>
					</td>
					<td <?php echo $styleTD;?>>
						<a href="#" style="
							margin-left:4px;text-align:center;border-radius:50px;border:0px solid silver;
							background:<?php echo $bg_sap;?>;color:<?php echo $txt_sap;?>;
							font-weight:bold;display:block;width:24px;height:24px;padding:4px;">
								<?php echo (($sap == null) ? "0" : $sap);?>
						</a>
					</td>					
					<td <?php echo $styleTD;?>>
						<?php echo $OK_PAGO; ?>
					</td>
					<td <?php echo $styleTD;?>><?php echo $id;?></small></td>
					<td <?php echo $styleTD;?>><?php echo $date_created;?></td>
					<td <?php echo $styleTD;?>><?php echo $date_approved;?></td>
					<td <?php echo $styleTD;?>><?php echo $date_last_updated;?></td>
					<td <?php echo $styleTD;?>><?php echo $data_dif[$i]->external_reference;?></td>
					<td <?php echo $styleTD;?>><?php echo $status;?></td>
					<td <?php echo $styleTD;?>><?php echo $data_dif[$i]->payment_status_detail;?></td>
					<td <?php echo $styleTD;?> class="text-right"><?php echo $data_dif[$i]->transaction_amount;?></td>
				</tr>
			<?php } ?>		
		</tbody>
	</table>
</div>
<?php } else { ?> La búsqueda no arrojo resultados. <?php } ?>