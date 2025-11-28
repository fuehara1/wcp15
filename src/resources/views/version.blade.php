@extends('layouts.app') 

@section('content')

<div class="">
	<div >
		<h1 class="page-header" style="    text-align: left;    padding-left: 100px;"><span class="fa fa-flag fa-fw" style="font-size:2em;vertical-align:middle;color:#aaa"></span>Versión de CWP</h1>
	</div>
</div>
<div>
    <div class="row">
	<br>
        <div class="col-md-8 col-md-offset-2">                     
			<div class="panel panel-default">
				<div class="panel-body">
				<!-- Nav tabs -->
					<div id="exTab1" >						
							<ul class="nav nav-tabs nav-pills">
							  <li class="active nav-item col-xs-4"><a data-toggle="tab" href="#panel1" role="tab"><i class="fa fa-cogs fa-fw"></i> Código</a></li> <li class="nav-item col-xs-4"><a data-toggle="tab" href="#panel2" id="db" role="tab"><i class="fa fa-database fa-fw"></i> DB</a></li>						  
							</ul>	
					</div>
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
					<!-- Tab panels -->
					<div class="tab-content clearfix">
						<div id="panel1" class="tab-pane fade in active" role="tabpanel">
							<br>
							<br>	
							@permission('settings') 
								<ul>
									<li>
									   v {{ config('version.v') }} - {{ config('version.fecha') }}
										 - 
										<?php 
											echo "(" . date('m/d/Y h:i:s a', time()) . " - " . date_default_timezone_get() . ")";
										?>
									</li>									
									<li>Release 2</li>
									<li>Entorno: {{ config('app.env', 'local') }}</li>
									<li>Memcache: {{ Cache::tags('test')->put( 1, 'activo', 1) }} {{ Cache::tags('test')->get( 1 ) }}</li>
								</ul> 
							@endpermission	
						</div>						
						<div id="panel2" class="tab-pane fade in " role="tabpane2">
							<br>
							<br>	
							@permission('settings')
								<ul><li>V 1.0.1</li><li>Servidor: {{  env('DB_HOST', '10.1.10.210') }}</li></ul>
							@endpermission	
						</div>							
					</div>	
				</div>	
			</div>
        </div>
    </div>
</div>
@endsection
