@extends('layouts.app_correo')
@section('content')
<script>
    jQuery(document).ready(function(){
		$(".alert-danger").hide();
		if ("<?php echo $error; ?>" != ""){
			$(".alert-danger").show();
		}
	}); 
</script>
    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Facturas</h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>

    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">	
				 <div class="panel panel-default">
                    <div class="panel-heading">
                        Facturas Actuales
						
                    </div>
                    <div class="panel-body">
						<div class="alert alert-danger" role="alert">
							<?php echo $error; ?>
						</div>
						
						
					
						@if (count($facturas) > 0)
                        <div class="table-responsive">
							<table class="table table-striped envio-table">
								<thead>
									<th>nroLegalFactura</th>
									<th>nroDocSAP</th>
									<th></th>
								
								</thead>
								<tbody>
									@foreach ($facturas as $factura)
										<tr >
											<td class="table-text"><div>{{ $factura->nroLegalFactura }}</div></td>
											<td class="table-text"><div>{{ $factura->nroDocSAP }}</div></td>
											 <td class="table-text">
											 <div>
												<form class="form-descargar" target="_blank" action="{{ url('/facturas/'. $factura->nroLegalFactura. '/'. $factura->nroDocSAP.'/'.csrf_token()) }}" method="GET">
													{{ method_field('descargar') }}  
													{{ csrf_field() }}												
													<button type="submit" class="btn btn-success">
														<i class="fa fa-btn fa fa-download"></i>
													</button>
												</form>
											  </div>
											 </td>     	
														
										</tr>
									@endforeach
								</tbody>
							</table>
                        </div>
						@endif						 
                    </div>
                </div>	 
        </div>   
    </div>
@endsection


    