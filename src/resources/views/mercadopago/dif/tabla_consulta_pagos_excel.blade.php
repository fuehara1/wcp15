<?php 
	$data_dif = $data["data_dif"];
	$total	= count($data_dif);
?>
<table  class="table table-striped envio-table" style="margin-top:7px;">
	<tr>
		<td colspan="6" style="background:#ffc300;color:#005397;border-bottom:1px solid silver;">
			<strong>MI CORREO - REPORTE DIFERENCIAS MP</strong> ({{$fecha_actual}})
		</td>
		<td colspan="6" style="background:#ffc300;color:#005397;font-weight:bold;text-align:right;border-right:1px solid silver;border-bottom:1px solid silver;">
			Registros: {{ $total }}
		</td>
	</tr>
	<thead> 
		<?php $styleTH = "style='background:gray;color:white;font-weight:bold;border-right:1px solid silver;border-bottom:1px solid silver;'"; ?>
		<th <?php echo $styleTH; ?>></th>
		<th <?php echo $styleTH; ?>>En Portal</th>
		<th <?php echo $styleTH; ?>>En SAP</th>
		<th <?php echo $styleTH; ?>>Msg</th>
		<th <?php echo $styleTH; ?>>id</th>
		<th <?php echo $styleTH; ?>>date_created</th>		
		<th <?php echo $styleTH; ?>>date_approved</th>
		<th <?php echo $styleTH; ?>>date_last_updated</th>
		<th <?php echo $styleTH; ?>>external_reference</th>
		<th <?php echo $styleTH; ?>>status</th>		
		<th <?php echo $styleTH; ?>>status_detail</th>				
		<th <?php echo $styleTH; ?>>transaction_amount</th>		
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
				$date_created = count($date_created) > 1 ? $date_created[0] . " " . $date_created[1] : $date_created[0];	
				$date_approved = $data_dif[$i]->date_approved;
				$date_approved = explode("T", $date_approved);			
				$date_approved = count($date_approved) > 1 ? $date_approved[0] . " " . $date_approved[1] : $date_approved[0];			
				$date_last_updated = $data_dif[$i]->date_last_updated;			
				$date_last_updated = explode("T", $date_last_updated);			
				$date_last_updated = count($date_last_updated) > 1 ? $date_last_updated[0] . " " . $date_last_updated[1] : $date_last_updated[0];							
				$status = $data_dif[$i]->payment_status;
				$portal_fecha = $data_dif[$i]->portal_fecha;
				$styleTD = "style='border-right:1px solid silver;border-bottom:1px solid silver;'";
				if ( $status != "approved" ) {
					$styleTD = "style='background:#fbeaac;border-right:1px solid silver;border-bottom:1px solid silver;'";
				}
				$textRepetido = "";
				if ( $payment_anterior == $id ) {
					$styleTD = "style='background:#d9edf7;border-right:1px solid silver;border-bottom:1px solid silver;'";						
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
				<td <?php echo $styleTD;?> class="text-right" ><?php echo ($i+1);?></td>
				<td <?php echo $styleTD;?>>
					<?php echo ($data_dif[$i]->MSG == "" ? "No" : "Si" . $textRepetido );?>
				</td>
				<td <?php echo $styleTD;?>>
					<?php echo (($sap == null) ? "0" : $sap);?>
				</td>					
				<td <?php echo $styleTD;?>><?php echo $OK_PAGO; ?></td>
				<td <?php echo $styleTD;?>><?php echo $id;?></small></td>
				<td <?php echo $styleTD;?> class="text-center"><?php echo $date_created;?></td>
				<td <?php echo $styleTD;?> class="text-center"><?php echo $date_approved;?></td>
				<td <?php echo $styleTD;?> class="text-center"><?php echo $date_last_updated;?></td>
				<td <?php echo $styleTD;?> class="text-center"><?php echo $data_dif[$i]->external_reference;?></td>
				<td <?php echo $styleTD;?>><?php echo $status;?></td>
				<td <?php echo $styleTD;?>><?php echo $data_dif[$i]->payment_status_detail;?></td>
				<td <?php echo $styleTD;?> class="text-right">{{  $data_dif[$i]->transaction_amount }}</td>
			</tr>
		<?php } ?>		
	</tbody>
</table>