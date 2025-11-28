@extends('layouts.app_correo')

@section('content')
    <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Atención</h1>
                </div>
                <!-- /.col-lg-12 -->
    </div>

    <!-- Bootstrap Boilerplate... -->
    <div class="row">
        <div class="col-lg-12">
            
            <h2>No se pudo realizar la operación. El pago ha sido rechazado.</h2>
        <!-- Current Envios -->
          </div>
        <form action="{{ url('/dashboard') }}" method="GET">
        
        <button type="submit" class="btn btn-success">
            <!--i class="fa fa-btn fa-cart"></i-->Continuar
        </button>
        </form>
    </div>
@endsection


    
