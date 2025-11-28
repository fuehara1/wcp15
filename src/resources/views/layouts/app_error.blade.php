<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
<head>
<title>CWP | Home | Correo Argentino</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- css -->
<link href="{{ url('/front/css/bootstrap.css') }}" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/front/css/style.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/front/css/flexslider.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/front/css/lightbox.css') }}">
<link rel="stylesheet" href="{{ url('/backend/css/font-awesome.min.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/front/css/font-awesome.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/css/app.css') }}" type="text/css" media="all" />
<link rel="stylesheet" href="{{ url('/css/extras.css') }}" type="text/css" media="all" />
	<link rel="stylesheet" href="{{ url('/inicio/css/footer.css') }}" type="text/css" media="all" />
<link rel="shortcut icon" href="{{ url('/img/favicon.png') }}">

<style>
.banner-text-agileinfo {
    opacity: 0.9;
    padding: 10px;
	margin: 14% 0 0 50%;
	margin-top:2%;
	background: #153d87;
	width:45%;
	border-radius:15px;
}
.bienvenido{
	color:white;	
}
.footer {
    background: #153d87;
}
.navbar-header{width:60%;float:left;padding-top:8px;}
.navbar-collapse{width:40% !important;}
.imgLogoCorreo{width:166px;float:left;margin-right:15px;margin-top:6px;}
.navbar-brand h5 {color:#000;}

.panel-default{padding-top:50px;padding-bottom:50px;}
.labelWelcomeTitle{font-size:18px;}
.dvMainOptionsContainer{width:100%;}
.dvLOptionsContainer{width:50%;float:left;font-size:18px;padding-right:25px;text-align:right;}
.dvROptionsContainer{width:50%;float:left;font-size:18px;padding-left:25px;text-align:left;}



</style>
<!--// css -->
<!-- font -->
<link href="//fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,300italic,400italic,600,600italic,700,700italic,800,800italic' rel='stylesheet' type='text/css'>
<!-- //font -->
<script src="{{ url('/front/js/jquery-1.11.1.min.js') }}"></script>
<script src="{{ url('/front/js/bootstrap.js') }}"></script>

			<!-- FlexSlider-JavaScript -->
	<script defer src="{{ url('/front/js/jquery.flexslider.js') }}"></script>
	<script type="text/javascript">
/*		$(function(){
			SyntaxHighlighter.all();
				});
				$(window).load(function(){
				$('.flexslider').flexslider({
					animation: "slide",
					start: function(slider){
						$('body').removeClass('loading');
					}
			});
		}); */
	</script>
	<!-- //FlexSlider-JavaScript -->
@include('templates.google_GTM_head') 	
@include('templates.google_analitycs') 

<style>
.navbar-header, .imgLogoCorreo{
	padding-top:0px !important;
	margin-top: 0px !important;

}
.navbar-toggle {
	margin:20px 0 10px 0 !important;
}


#myNavbar{
	margin:5px 0 5px 0 !important;
}
</style>

</head>


<body class="app-layout" >
	@include('templates.google_GTM_body') 
	<div id="container">
        <div class="region region-leaderboard" style="background: #152663; color: #FFF; text-align: right;padding: 0 0;border-bottom: solid 4px #FFF;height: 39px;"> <?php /* kb-155 */ ?>
			<div class="region-inner clearfix">
				<div id="block-block-1" class="block block-block no-title odd first last block-count-3 block-region-leaderboard block-1">
					<div class="block-inner clearfix">  
						<div class="block-content " style="color: #FFF;text-align: right;padding-top:5px;">
							<p>
								<a href="{{ url('/faqs') }}" style="color: #FFF;text-decoration: none;font-size: 13px; font-family: Arial;font-weight:lighter;margin-right:10px">Preguntas Frecuentes</a>
								|
								<a href="{{ url('/contacto') }}" style="color: #FFF;text-decoration: none;font-size: 13px; font-family: Arial;font-weight:lighter;margin-left:10px;margin-right:10px">Contacto</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		  
		<div class="container" style="background: #FFC300;width:100%;">
				<div class="navbar-header" style="min-height: 68px;">
					<!-- Collapsed Hamburger -->
					<button type="button" class="navbar-toggle collapsed" data-toggle="" estado="" onclick="clickhamburguesa()" data-target="#app-navbar-collapse" style="border-color:transparent !important; background-color:transparent !important;" >
						<span class="sr-only">Toggle Navigation</span>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
						<span class="icon-bar" style="background-color: #152663;height:3px"></span> <?php /* kb-155 */ ?>
					</button>
					
					
					<a href="{{ route('dashboard') }}" ><img alt="" src="{{ url('/img/logo-correo-argentino-png.png') }}" class="site-logo image-style-none imgLogoCorreo1" style="max-width: 100%;height: auto;border: 0;margin-top: 12px;margin-left: 1%;" width="180" height="48"></a>

			
				</div> 

				

		</div>



		<div id="page-wrapper" style="min-height: 285px; margin-left: 0px; text-align:center">
        @yield('content')
		</div>	
	</div>
	@include('templates.footer') 
	</body>
</html>
