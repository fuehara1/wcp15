<div class="row">

    <div class="col-12">
        <p class="mt-3">Nuevo pedido </p>
    </div>



</div>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="col-12 mb-2 d-flex justify-content-end">

            </div>
        </div>
    </div>
    <?php
    $skusValidos = false;

    ?>
   @isset($datos_sku)
      <?php
   $skusValidos = collect($datos_sku)->contains(function ($item) {
        return intval($item->habilitado) === 1 && intval($item->disponible) > 0;
    });
    ?>
  
@endisset
    <div class="panel-body position-relative" id="divPedido">

        <div class="row">
            <div class="col-6 col-md-4">
                <div class="form-group form-floating">
                    <input id="productoSku" type="text" class="w-100 form-control rounded-pill" placeholder="Producto">
                    <label for="floatingInput">Producto</label>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="form-group form-floating">
                    <input id="sku" type="text" class="w-100 form-control rounded-pill" placeholder="SKU">
                    <label for="floatingInput">SKU</label>
                </div>

            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-correo-tertiary" id="btnLimpiar">
                    Limpiar filtros
                </button>
            </div>
            <div class="col-6 col-md-2">
                <button class="btn btn-correo-primary " id="btnConsulta">
                    Buscar
                </button>
            </div>
        </div>
        <div class="panel-body position-relative" id="divListado">
            @isset($datos_sku)
            @if ($skusValidos)
                @if (!empty($datos_sku))
                    @include('fulfillment.nuevo_envio.tabla_sku')
                @endif
            @endif
            @endisset
        </div>
    </div>
  

    @if ($errors->any())
    <div class="alert alert-danger mt-4">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    
@elseif (!$skusValidos)
     
    <div class="alert alert-danger mt-4">
        <ul>
            <li>No tiene sku disponibles.</li>
        </ul>
    </div>
 
    @endif
</div>