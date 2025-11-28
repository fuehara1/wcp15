@extends('layouts.app_correo') 

@section('content')



<div class="">
    <div class="row">
	<br>
        <div class="col-md-8 col-md-offset-2">                     
			<div class="panel panel-default">

				<div class="panel-body">
			
				<!-- Nav tabs -->
				<div id="exTab1" >						
						<ul class="nav nav-tabs nav-pills">
						  <li class="active nav-item col-xs-3"><a data-toggle="tab" href="#panel1" role="tab">Sub Users</a></li>
						  <li class="nav-item col-xs-4"><a data-toggle="tab" href="#panel2" id="destino" role="tab">Crear Sub Users</a></li>						 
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
			
							<div class="panel-heading">Sub Users</div>

						@permission('edit_sub_user')
						<ul>
                         <li>
                            <a href="#"><i class="fa fa-users fa-fw"></i>Subuser<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>                              
								
									<a href="#"><i class='fa fa-plus fa-fw'></i>Agregar Sub User</a>
															
                                </li>
								<li>
                                    <a href="{{ url('admin/user/switch/start/39') }}"><i class='fa fa-plus fa-fw'>
                                        </i>Login as 39</a>
                                </li>
                                <li>
                                    @if( Session::has('orig_user') )
                                    <a href="{{ url('admin/user/switch/stop') }}"><i class='fa fa-plus fa-fw'></i>Switch back to 3</a>
                                    @endif
                                </li>        
                                    @if( Auth::id() == 3 )
                                <li>    User 3 </li> 
                                    @endif

									{{Auth::id()}}
									
                                    @if( Auth::id() == 39 )
                                <li>    User 39 </li> 
                                    @endif
    
                                </li>
                               
                            </ul>
                        </ul>
                        @endpermission

							
						</div>						
						<div id="panel2" class="tab-pane fade in " role="tabpane2">
							<div class="panel-heading">Crear Sub Users</div>
								 
						</div>
						
	
						</div>	
				</div>	
								
					
			</div>
        </div>
    </div>
</div>
@endsection
