var dejarfechavisible = false;

jQuery(document).ready(function(){
	
		$.fn.datepicker.dates['spa'] = {
			days: ["Domingo", "Lunes", "Martes", "Miercoles", "Jueves", "Viernes", "Sabado"],
			daysShort: ["Dom", "Lun", "Mar", "Mie", "Jue", "Vi", "Sab"],
			daysMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
			months: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"],
			monthsShort: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
			today: "Hoy",
			clear: "Limpiar",
			format: "dd/mm/yyyy",
			titleFormat: "DD yyyy",
			weekStart: 0		
		};

		$("#fdesde").datepicker({
			autoclose: true,
			language: 'spa',
		}).on('changeDate', function (selected) {
			var startDate = new Date(selected.date.valueOf());
			$('#fhasta').datepicker('setStartDate', startDate);
			if (dejarfechavisible == false){
				$(this).datepicker('hide');
			}
		}).on('clearDate', function (selected) {
			$('#fhasta').datepicker('setStartDate', null);
		});

		$("#fhasta").datepicker({
			autoclose: true,
			language: 'spa',
		}).on('changeDate', function (selected) {
			var endDate = new Date(selected.date.valueOf());
			$('#fdesde').datepicker('setEndDate', endDate);
			if (dejarfechavisible == false){
				$(this).datepicker('hide');
			}
		}).on('clearDate', function (selected) {
			$('#fdesde').datepicker('setEndDate', null);
		});

		$("#mdesde").datepicker({
			autoclose: true,
			language: 'spa',
			minViewMode: 1,
			format: "mm/yyyy"
		}).on('changeDate', function(selected) {
			var startDate = new Date(selected.date.valueOf());
			$('#mhasta').datepicker('setStartDate', startDate);
			if (dejarfechavisible == false) {
				$(this).datepicker('hide');
			}
		}).on('clearDate', function(selected) {
			$('#mhasta').datepicker('setStartDate', null);
		});
	
		$("#mhasta").datepicker({
			autoclose: true,
			language: 'spa',
			minViewMode: 1, 
			format: "mm/yyyy"
		}).on('changeDate', function(selected) {
			var endDate = new Date(selected.date.valueOf());
			$('#mdesde').datepicker('setEndDate', endDate);
			if (dejarfechavisible == false) {
				$(this).datepicker('hide');
			}
		}).on('clearDate', function(selected) {
			$('#mdesde').datepicker('setEndDate', null);
		});
	
});