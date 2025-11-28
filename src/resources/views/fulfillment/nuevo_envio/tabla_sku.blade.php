<div style="max-height: 375px; overflow: auto;" id="TablaListado">

    <table class="mb-1 table table-hover mcr-table table-responsive">

        <thead class="text-center align-middle">
            <th class="table-header" scope="col">Producto</th>
            <th class="table-header" scope="col">SKU</th>
            <th class="table-header" hidden scope="col">Caja propia</th>
            <th class="table-header" scope="col">Disponible</th>
            <th class="table-header" scope="col">Reservados (envíos pendientes)</th>
            <th class="table-header" scope="col">Cantidad</th>
            </tr>
        </thead>
        <?php
        ?>
        <tbody>
            @if (!empty($datos_sku))
            @foreach ($datos_sku as $dato)
            <?php
            $contadorItem = $contadores->first(function ($item) use ($dato) {
                return isset($item['sku']) && $item['sku'] == $dato->sku;
            });

            $cantidad = $contadorItem ? $contadorItem['cantidad'] : 0; // Si no existe, poner 0
            ?>
            @if(intval($dato->disponible)!=0 && ($dato->habilitado))
            <tr class="">
                <td class="table-text text-center align-middle">{{ $dato->descripcion_material }}</td>
                <td class="table-text text-center align-middle">{{ $dato->sku }}</td>
                <td class="table-text text-center align-middle" hidden>{{ intval($dato->caja_propia) == 1 ? 'Sí' : 'No' }}</td>
                <td class="table-text text-center align-middle cantidad">{{ intval($dato->disponible) }}</td>
                <td class="table-text text-center align-middle cantidad">{{ intval($dato->reservado_pendiente) }}</td>
                <td class="table-text text-center td-conter py-0 align-middle">
                    <div class="d-inline-block">
                        <div class="counter d-flex justify-content-center align-items-center">
                            <button class="btn-decrease py-0">−</button>
                            <input type="text" class="counter-input" value="{{ $cantidad }}" placeholder="0">
                            <button class="btn-increase py-0">+</button>
                        </div>
                    </div>
                </td>
                <td hidden class="table-text text-center align-middle">{{ $dato->alto }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->ancho }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->largo }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->volumen }}</td>
                <td hidden class="peso-neto table-text text-center align-middle">{{ $dato->peso_neto }}</td>
                <td hidden class="precio table-text text-center align-middle">{{$dato->precio }} </td>
                <!-- <td hidden class="precio table-text text-center align-middle">{{ number_format((float) $dato->precio, 2, ',', '.') }} </td> -->
            </tr>
            @endif
            @endforeach
            @else
            <tr>
                <td colspan="5" class="alert alert-danger mt-4">
                    <div class="alert alert-danger mt-4">
                 No tiene sku disponibles. 
                 
            </div>
                </td>
            </tr>
            <!-- <div class="alert alert-danger mt-4">
                <ul>
                    <li>No tiene sku disponibles.</li>
                </ul>
            </div> -->
            @endif

        </tbody>

    </table>


</div>
<div id="loading" class="text-center loading-overlay">
    <div class="spinner-border text-primary " role="status">
        <span class="visually-hidden">Cargando...</span>
    </div>
</div>
@if($paginador->hasPages())
<div id="paginador">
    {{ $paginador->links('vendor.pagination.custom') }}
</div>
@endif
<script>

</script>