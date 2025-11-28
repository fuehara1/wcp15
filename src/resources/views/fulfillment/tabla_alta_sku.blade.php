<style>
    /* Cambiar el color del switch cuando está activado */
    .form-check-input.custom-switch:checked {
        background-color: #008F39 !important;
        border-color: #008F39 !important;
    }

    /* Cambiar el color del switch cuando no está activado */
    .form-check-input.custom-switch {
        background-color: lightgray;
        border-color: gray;
    }

    .tabla-disabled table thead,
    .tabla-disabled table tbody {
        display: none;
    }

    .tr-disabled td:not(.no-disable) {
    background-color: lightgray !important;
    opacity: 0.5;
}

.botoneditar:disabled {
        opacity: 0.5;
        pointer-events: none;
}

</style>

@php
    $activador = ($activador ?? 0);
    $claseTabla = isset($activador) && (is_null($activador) || $activador == 0) ? 'tabla-disabled' : '';
@endphp

<div class="tab-content clearfix" id="myTabContent">
    <div id="" class=" tab-pane fade show active" role="tabpane5">
        <div class="col-12 pt-2">
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default row">
                        <div class="col-6 mb-2 d-flex ">
                            <div class="row">
                                <div style="font-family:'Gilroy-regular'; size:16px; font-weight:600" class="col-12 ">
                                    <p>Activación del servicio Fulfillment</p>
                                </div>
                                <div style="font-family:'Gilroy-regular'; size:13px; font-weight:400" class="col-12 ">
                                    {{-- <p>Lorem ipsum lorem ipsum</p> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 mb-2 d-flex justify-content-end">
                            <div class="row">
                                <div class="col-9 pe-0">
                                    <label id="servicioLabel" style="font-family:'Gilroy-regular'; size:14px; font-weight:600" class="form-check-label" for="flexSwitchCheckDefault">Servicio desactivado</label>
                                </div>
                                <div class="col-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input custom-switch" type="checkbox" role="switch" id="flexSwitchCheckDefault" {{ $activador == 1 ? 'checked' : '' }}>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="activador" value="{{ $activador }}">                
                        <div class="panel-body " id="divListado">
                            <!-- <div class="dvEnvios" style="max-height: 375px; overflow: auto;">
                            </div> -->
        

                            @include('fulfillment.agregar_sku')
                            @if(!empty($datos_sku))
                            <div style="max-height: 375px; overflow: auto;" id="TablaListado">

                                <table class="mb-1 table table-hover mcr-table table-responsive {{ $claseTabla }}">

                                    <thead class="text-center align-middle">

                                        <th></th>
                                        <th class="table-header" scope="col"> <div>Código de material (SKU)</div> </th>
                                        <th class="table-header" scope="col"> <div>EAN</div> </th>
                                        <th class="table-header" scope="col">Descripción del material</th>
                                        <!-- <th class="table-header" scope="col">Unidad de medida base</th>
                                        <th class="table-header" scope="col">Unidad de peso</th> -->
                                        <th class="table-header" scope="col">Peso neto</th>
                                        <th class="table-header" scope="col">Largo (cm)</th>
                                        <th class="table-header" scope="col">Ancho (cm)</th>
                                        <th class="table-header" scope="col">Alto (cm)</th>
                                        <th class="table-header" scope="col">Volumen</th>
                                        <!-- <th class="table-header" scope="col">Unidad volumen</th> -->
                                        <th class="table-header" scope="col">Serie</th>
                                        {{-- <th class="table-header" scope="col">Caja propia</th> --}}
                                        <th class="table-header" scope="col">Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datos_sku as $dato)
                                        @php
                                            $isDisabled = $dato->habilitado == 0 ? 'tr-disabled' : '';
                                        @endphp
                                        {{-- <input type="hidden" id='habilitado' value="{{ $dato->habilitado }}"> --}}
                                        <tr class="{{ $isDisabled }}">

                                            <td class="table-text text-center no-disable">
                                                <div class="btn-group dropend ">
                                                    <button class="btn btn-outline rounded " type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><button class="dropdown-item botoneditar" type="button" {{ $dato->habilitado == 0 ? 'disabled' : '' }}>Editar</button></li>
                                                        <li><button class="dropdown-item botoneliminar" id="eliminarBtn" type="button">{{ $isDisabled == 1 ? 'Inhabilitar' : 'Habilitar' }}</button></li>
                                                    </ul>
                                                </div>  
                                            </td>
                                            <td class="table-text text-center" id="sku">{{ $dato->sku }}</td>
                                            <td class="table-text text-center">{{ $dato->ean }}</td>
                                            <td class="table-text text-center">{{ $dato->descripcion_material }}</td>
                                            <!-- <td class="table-text text-center">{{ $dato->unidad_medida_base }}</td>
                                            <td class="table-text text-center">{{ $dato->unidad_medida_peso }}</td> -->
                                            <td class="table-text text-center">
                                                {{ is_numeric($dato->peso_neto) ? number_format((float) $dato->peso_neto, 2, ',', '.') : '—' }}
                                            </td>
                                            <td class="table-text text-center">
                                                {{ is_numeric($dato->largo) ? number_format((float) $dato->largo, 2, ',', '.') : '—' }}
                                            </td>
                                            <td class="table-text text-center">
                                                {{ is_numeric($dato->ancho) ? number_format((float) $dato->ancho, 2, ',', '.') : '—' }}
                                            </td>
                                            <td class="table-text text-center">
                                                {{ is_numeric($dato->alto) ? number_format((float) $dato->alto, 2, ',', '.') : '—' }}
                                            </td>
                                            <td class="table-text text-center">
                                                {{  is_numeric($dato->volumen) ? number_format((float) $dato->volumen, 2, ',', '.') : '—' }}
                                            </td>

                                            <!-- <td class="table-text text-center">{{ $dato->unidad_medida_volumen }}</td> -->

                                            <td class="table-text text-center"><input type="checkbox" {{ $dato->serie == 1 ? 'checked' : '' }} disabled data-keep-disabled="true"></td>
                                            {{-- <td class="table-text text-center">{{ $dato->caja_propia }}</td> --}}
                                            <td class="table-text text-center">{{  is_numeric($dato->precio) ? number_format((float) $dato->precio, 2, ',', '.') : '—' }}</td>
                                            <td style="display: none;">
                                                <input type="hidden" id="habilitado" value="{{ $dato->habilitado }}">
                                            </td>
                                            <td style="display: none;">
                                                <input type="hidden" id="validado" value="{{ $dato->validado }}">
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                                @if($paginador->hasPages())
                                <div id="paginador">
                                    {{ $paginador->links('vendor.pagination.custom') }}
                                </div>
                            @endif
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
 var urlActivador = '{{ url("/fulfillment/actualizar-activador") }}';
 var urlPaginador = '{{ url("/fulfillment/sku-alta/") }}';

//  $(document).ready(function() {
//     $(document).on('click', '.page-link', function(e) {
//         e.preventDefault();

//         let pageUrl = $(this).attr('href');
//         console.log('URL de paginación:', pageUrl);

//         $.ajax({
//             url: pageUrl,
//             method: 'GET',
//             success: function(response) {
//                 console.log("Página cargada:", pageUrl);

//                 $('#TablaListado').html($(response).find('#TablaListado').html());

//                 $('#paginador').html($(response).find('#paginador').html());

//                 window.history.pushState(null, '', pageUrl);
//             },
//             error: function() {
//                 alert('Error al cargar los datos');
//             }
//         });
//     });
// });
</script>

