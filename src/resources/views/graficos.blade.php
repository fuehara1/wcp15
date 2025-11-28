        <?php //echo $valoreslineastr,'<br>',$valoresbarrastr,'<br>',$etiquetasbarrastr, '<br>T:', $valorestortastr, '<br>', $etiquetastortastr; ?>
			
        <!-- bar chart canvas element -->
        <div class="divcontenedorgraficos mb-3">
         
        <div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px;">
			<h5 class="text-center" data-title="Totalizado por semana" >Tus envíos confirmados en los últimos 60 días</h5>
			<?php if($mensaje_barra) {?>
					<p class="text-danger"><?php echo $mensaje_barra; ?></p>
			<?php } ?>			
			<canvas class="align-self-center" id="grfenvios" width="400" height="270"></canvas>
        </div>
        <!--div class="row"-->
			<div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px;">
				<h5 class="text-center">Movimiento de tu saldo en los últimos 30 días</h5>
				<?php if($mensaje_linea) {?>
						<p class="text-danger"><?php echo $mensaje_linea; ?></p>
				<?php } ?>
				   <canvas class="align-self-center px-3" id="grfmontopedidos" width="400" height="270"></canvas><br>
				   <small class="text-center mt-auto pb-2" style="color:#79747e; font-size:12px;margin-bottom:15px;">*valores expresados en $ ARS</small>
			</div>
        <!--/div-->
        <div class="mb-md-4 mb-lg-0 col-lg-4 col-md-6 divgraficos card card-body shadow-sm rounded-panel mx-lg-4" style="max-width: 450px;">
			<h5 class="text-center" data-title="Proporcional de los envíos ingresados por su estado">Distribucion de los envíos</h5>
			<?php if($mensaje_torta) {?>
					<p class="text-danger"><?php echo $mensaje_torta; ?></p>
			<?php } ?>
			<canvas class="align-self-center px-3" id="grfestados" width="400" height="270"></canvas>
			<?php echo $etiquetastortastr; ?> {{-- ETIQUETAS TORTA --}}
        </div>
        
        </div>
        

        <!-- pie chart canvas element -->
        <script>
			function activarGrafos(){
				var montosData = {
					labels : [<?php echo $etiquetaslineastr; ?>],
					datasets : [
						{
							fillColor : "#ffce00" ,
							strokeColor : "#ffce00",
							pointColor : "#152663",
							pointStrokeColor : "#152663",
							data : [<?php echo $valoreslineastr; ?>]
						}
					]
				};
				//"rgba(172,194,132,0.4)"
				{{-- ********* graph.js si tiene un sólo valor dont draw!! *********  --}}
				var opciones1 = {};
				<?php if ($graficar_iguales_linea) { ?>
					var opciones1 = {
					  scaleOverride : true,
					  scaleSteps : 3,
					  scaleStepWidth : 1,
					  scaleStartValue : <?php echo $graficar_iguales_linea; ?>
					};            
				<?php } ?>

				var chartMontos = document.getElementById('grfmontopedidos').getContext('2d');
				// document.getElementById('grfmontopedidos').style.height ='180px !important; ';

				new Chart(chartMontos).Line(montosData, opciones1);
				var pieData = [
					/*{
						value: 20,
						color:"#878BB6"
					},*/
					
					<?php echo $valorestortastr; ?>
				];
				// pie chart options
				var pieOptions = {
					 segmentShowStroke : false,
					 animateScale : true
				}
				var chartEstados= document.getElementById("grfestados").getContext("2d");
				// draw pie chart
				new Chart(chartEstados).Pie(pieData, pieOptions);
				// bar chart data
				var barData = {
					labels : [<?php echo $etiquetasbarrastr;  ?>],
					datasets : [
						{
							fillColor : "#ffce00",
							strokeColor : "#ffce00",
							data : [<?php echo $valoresbarrastr; ?>]
						}/*,
						{
							fillColor : "rgba(73,188,170,0.4)",
							strokeColor : "rgba(72,174,209,0.4)",
							data : [364,504,605,400,345,320]
						} */
					]
				}


				var baropciones = { 
						scaleOverride:true,
						scaleSteps:<?php echo $cantidad_maxima / 2; ?>,
						scaleStartValue:0,
						scaleStepWidth:2
								};	
				// get bar chart canvas
				var chartEnvios = document.getElementById("grfenvios").getContext("2d");
				// draw bar chart
				new Chart(chartEnvios).Bar(barData,baropciones);
			}

        </script>


