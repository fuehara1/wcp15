@include('templates.header')

<script type="text/javascript" src="{{ url('/backend/js/frontend.js') }}"></script>
<body id="app-layout">
@include('templates.google_GTM_body') 
@include('svgs')	
<style>
.panel-heading-saldo{min-height:107px !important;}
</style>
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top *topbackimagen"  style="border-top: solid 4px #152663;/*border-bottom: solid 4px #165394;*/ background: #ffcf17; padding-bottom:4px;" > <?php /* kb-155 */ ?>
            @include('templates.nav_header') 
        </nav>
		<br/>
		<div id="page-wrapper" style="min-height: 340px;margin-left:0px;">
			<div class="row">  
				
			</div>
		</div>
	</div>

	@include('templates.footer') 
	@include('sujnocatcomentarios')
</body>
</html>