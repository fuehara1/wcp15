<div id="div_captcha" style="text-align:center;">
<script>
	function refrescar_captcha(){
		$.ajax({
			type: 'GET',
			url: '{{ url('/captcha') }}',
			success: function(result){
				$('#div_captcha').replaceWith(result);
			},
			error: function(){
				$('#div_captcha').html('<span style="color:red">No se pudo refrescar la imagen. Por favor <a href="{{ url()->current()}}" >recargá la página.</a></span>');
			}
		});
		return false;
	}
</script>
	<div id="div_captcha_container" style="width:160px;height:75px;">
		<img id="image_captcha" src="{{ $img_src }}" style="width:160px;height:75px;border:1px solid #aaa;border-radius:6px;">
		<div id="div_captcha_refresh" style="float: left;margin-top: -19px;position: absolute;margin-left: 3px;">
			<a href="#"  title="refrescar la imagen con código de seguridad" onclick="refrescar_captcha();return false" style="color:#fff;"><i class="fa fa-refresh"></i></a>
		</div>
	</div>
</div>
