<div class="panel-body" id="divListado">
    @if (!empty($error_sap))
        <div class="alert alert-danger text-center mt-5">
            {{ $error_sap }}
        </div>
    @else
        @if (!empty($datos_sku))
            <div style="max-height: 375px; overflow: auto;" id="TablaListado">
                <table class="mb-1 table table-hover mcr-table table-responsive" id="tablaProductos">
                    <thead class="text-center align-middle">
                        <tr>
                            <th class="table-header" scope="col">Producto</th>
                            <th class="table-header" scope="col">SKU</th>
                            <th class="table-header" scope="col">Disponible</th>
                            <th class="table-header" scope="col">Reservado / En tratamiento</th>
                            <th class="table-header" scope="col">Reservados (envíos pendientes)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datos_sku as $dato)
                            <tr>
                                <td class="table-text text-center producto">{{ $dato->descripcion_material }}</td>
                                <td class="table-text text-center sku">{{ $dato->sku }}</td>
                                <td class="table-text text-center">{{ intval($dato->disponible) }}</td>
                                <td class="table-text text-center">{{ intval($dato->comprometido) }}</td>
                                <td class="table-text text-center">{{ intval($dato->reservado_pendiente) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- <div id="loading" class="text-center loading-overlay">
                <div class="spinner-border text-primary " role="status">
                    <span class="visually-hidden">Cargando...</span>
                </div>
            </div> --}}
            @if ($paginador->hasPages())
                <div id="paginador">
                    {{ $paginador->links('vendor.pagination.custom') }}
                </div>
            @endif
        @else
            <p class="text-center text-muted mt-3">No se encontraron datos para la búsqueda.</p>
        @endif

    @endif
</div>


<script>
    function filtrarTabla() {
        let inputSKU = document.getElementById("buscarSKU").value.toLowerCase();
        let inputProducto = document.getElementById("buscarProducto").value.toLowerCase();
        let table = document.getElementById("tablaProductos");
        let rows = table.getElementsByTagName("tr");

        for (let i = 1; i < rows.length; i++) {
            let sku = rows[i].getElementsByClassName("sku")[0]?.textContent.toLowerCase() || "";
            let producto = rows[i].getElementsByClassName("producto")[0]?.textContent.toLowerCase() || "";

            if (sku.includes(inputSKU) && producto.includes(inputProducto)) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
</script>
