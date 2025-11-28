
<div id="TablaListado" class="table-responsive">

    <table class="table table-hover mcr-table">

        <thead class="text-center align-middle">
            <th class="table-header" scope="col">Producto</th>
            <th class="table-header" scope="col">SKU</th>
            <th class="table-header" scope="col">Caja propia</th>
            {{-- <th class="table-header" scope="col">Disponible</th> --}}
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
            <tr class="">

                <td class="table-text text-center align-middle">{{ $dato->descripcion_material }}</td>
                <td class="table-text text-center align-middle">{{ $dato->sku }}</td>
                <td class="table-text text-center align-middle">{{ intval($dato->caja_propia) == 1 ? 'Sí' : 'No' }}</td>
                {{-- <td class="table-text text-center align-middle cantidad">{{ intval($dato->disponible) }}</td> --}}
                <td class="table-text text-center td-conter py-0 align-middle">
                    <div class="d-inline-block">
                        <div class="counter d-flex justify-content-center align-items-center">
                            <button class="btn-decrease py-0">−</button>
                            <input type="text" class="counter-input" data-sku="{{ $dato->sku }}" value="{{ $cantidad }}" placeholder="0" maxlength="3">
                            <button class="btn-increase py-0">+</button>
                        </div>
                    </div>
                </td>
                <td hidden class="table-text text-center align-middle">{{ $dato->alto }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->ancho }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->largo }}</td>
                <td hidden class="table-text text-center align-middle">{{ $dato->volumen }}</td>

            </tr>

            @endforeach
            @endif

        </tbody>

    </table>

</div>
<div id="loading" class="text-center loading-overlay">
    <div class="spinner-border text-primary " role="status">
        <span class="visually-hidden">Cargando...</span>
    </div>
</div>
@if(isset($paginador) && $paginador->hasPages())
<div id="paginador" class="d-flex justify-content-center mt-3">
    {{ $paginador->links('vendor.pagination.custom') }}
</div>
@endif
<script>

</script>