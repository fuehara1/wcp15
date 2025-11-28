@extends('layouts.app') 



@section('content')



<div >
    <div class="row">
	<br>




<div class="row"><div style="/*! text-align: left; */"><h1 class="page-header" style="text-align: left;padding-left: 150px;">Configuraciones</h1></div></div>

        <div class="col-md-8 col-md-offset-2">                     
			<div class="panel panel-default">

				<div class="panel-body">
			
				<!-- Nav tabs -->
				<div id="exTab1" >						
						<ul class="nav nav-tabs nav-pills">
						  <li class="active nav-item col-xs-4"><a data-toggle="tab" href="#panel1" role="tab"><!--i class="fa fa-wrench fa-fw"></i--> Configuraciones</a></li>
						  <li class="nav-item col-xs-4"><a data-toggle="tab" href="#panel2" id="destino" role="tab"><!--i class="fa fa-wrench fa-fw"></i---> Cache</a></li>							  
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
										<a href="{{ url('admin/ws') }}"><!--i class='fa fa-list-ol fa-fw'></i--> WS</a>
									</li>
									<li>
										<a href="{{ url('admin/params') }}"><!--i class='fa fa-list-ol fa-fw'></i--> Par&aacute;metros</a>
									</li>
									<li>
										<a href="{{ url('admin/popups') }}"><!--i class='fa fa-list-ol fa-fw'></i--> Pop-pups</a>
									</li>
									<li>
										<a href="{{ url('admin/spsdecidir') }}"><!--i class='fa fa-list-ol fa-fw'></i--> SPS Decidir</a>
									</li>
									<li>
										<a href="{{ url('admin/promociones') }}"><!--i class='fa fa-list-ol fa-fw'></i--> Promociones</a>
									</li>
									<li>
										<a href="#"><!--i class='fa fa-list-ol fa-fw'></i-->Roles</a>
									</li>
									<li>
										<a href="#"><!--i class='fa fa-list-ol fa-fw'></i-->Permisos</a>
									</li>
								</ul>
							@endpermission	
						</div>						
						<div id="panel2" class="tab-pane fade in " role="tabpane2">
								<br>
								<br>								
								@permission('settings')  
								<ul> 
									<li>
										<a href="{{ url('admin/clear-cache') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar Cache</a>
									</li>
																			
									<li>
										<a href="{{ url('admin/view-clear') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar View Cache</a>
									</li>
									
									<li>
										<a href="{{ url('admin/config-cache') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar Config Cache</a>
									</li>
									
									<li>
										<a href="{{ url('admin/optimize') }}"><!--i class='fa fa-refresh fa-fw'></i-->Reoptimized class loader</a>
									</li>

									<li>
										<a href="{{ url('cleanZonas') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar cache de temporal zonas</a>
									</li>
									
									<li>
										<a href="{{ url('cleanPlantas') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar cache de sucursal plantas</a>
									</li>
									
									<li>
										<a href="{{ url('cleanSucursales') }}"><!--i class='fa fa-refresh fa-fw'></i-->Limpiar cache de sucursales</a>
									</li>
								</ul>
								@endpermission  
						</div>

						
						
					</div>	
				</div>	
			</div>
        </div>
    </div>
</div>
@endsection
