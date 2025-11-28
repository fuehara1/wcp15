<table class="mb-1 table table-hover mcr-table table-responsive">

                                    <thead class="text-center align-middle">

                                        <th class="table-header" scope="col"> <div>Código de material (SKU)</div> </th>
                                        <th class="table-header" scope="col">Descripción del material</th>
                                        <th class="table-header" scope="col">Unidad de medida base</th>
                                        <th class="table-header" scope="col">Unidad de peso</th>
                                        <th class="table-header" scope="col">Peso neto</th>
                                        <th class="table-header" scope="col">Largo (cm)</th>
                                        <th class="table-header" scope="col">Ancho (cm)</th>
                                        <th class="table-header" scope="col">Alto (cm)</th>
                                        <th class="table-header" scope="col">Volumen</th>
                                        <th class="table-header" scope="col">Unidad volumen</th>
                                        <th class="table-header" scope="col">Lote</th>
                                        <th class="table-header" scope="col">Días para vto.</th>
                                        <th class="table-header" scope="col">Serie</th>
                                        {{-- <th class="table-header" scope="col">Caja propia</th> --}}
                                        <th class="table-header" scope="col">Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($datos_sku as $dato)
                                        <tr>
                                            <td class="table-text text-center">{{ $dato->sku }}</td>
                                            <td class="table-text text-center">{{ $dato->descripcion_material }}</td>
                                            <td class="table-text text-center">{{ $dato->unidad_medida_base }}</td>
                                            <td class="table-text text-center">{{ $dato->unidad_medida_peso }}</td>
                                            <td class="table-text text-center">{{ $dato->peso_neto }}</td>
                                            <td class="table-text text-center">{{ $dato->largo }}</td>
                                            <td class="table-text text-center">{{ $dato->ancho }}</td>
                                            <td class="table-text text-center">{{ $dato->alto }}</td>
                                            <td class="table-text text-center">{{ $dato->volumen }}</td>
                                            <td class="table-text text-center">{{ $dato->unidad_medida_volumen }}</td>
                                            <td class="table-text text-center"><input type="checkbox" {{ $dato->lote == 1 ? 'checked' : '' }} disabled></td>
                                            <td class="table-text text-center"><input type="checkbox" {{ $dato->tiene_fecha_caducidad == 1 ? 'checked' : '' }} disabled></td>
                                            <td class="table-text text-center"><input type="checkbox" {{ $dato->serie == 1 ? 'checked' : '' }} disabled></td>
                                            {{-- <td class="table-text text-center">{{ $dato->caja_propia }}</td> --}}
                                            <td class="table-text text-center">{{ $dato->precio }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                </table>