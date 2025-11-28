@extends('mcr.menu_completo')
@section('contenido_pagina')
<script src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}">
</script>
<script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
<script src="{{ asset('js/envios/consulta.js') }}?v={{ filemtime(public_path('js/envios/consulta.js')) }}"></script>
<script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>
<link rel="stylesheet"
    href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}"
    type="text/css" media="all" />

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container mt-4">
    <h3 class="fw-semibold">Agregar paquetes al envío</h3>

    <form id="form-agregar-elemento">
        <div class="row">
            <div class="col-md-4">
                <label for="lado1" class="form-label">alto</label>
                <input type="number" class="form-control" id="alto" name="alto" required>
            </div>
            <div class="col-md-4">
                <label for="lado2" class="form-label">ancho</label>
                <input type="number" class="form-control" id="ancho" name="ancho" required>
            </div>
            <div class="col-md-4">
                <label for="lado3" class="form-label">largo</label>
                <input type="number" class="form-control" id="largo" name="largo" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Agregar paquete</button>
    </form>

    <div class="mt-4">
        <!-- <h5>Dimensiones compactadas: <span id="dimensiones-compactadas">0 x 0 x 0</span></h5>
        <h5>Volumen total ocupado: <span id="volumen-compactado">0</span> unidades cúbicas</h5> -->
        <ul id="lista-elementos" class="list-group mt-3"></ul>
    </div>
</div>


<script>
    document.getElementById('form-agregar-elemento').addEventListener('submit', function(e) {
    e.preventDefault(); // Prevent full form submission

    const alto = parseFloat(document.getElementById('alto').value) || 0;
    const ancho = parseFloat(document.getElementById('ancho').value) || 0;
    const largo = parseFloat(document.getElementById('largo').value) || 0;

    const producto = {
        nombre: "paquete", // Optional: you can add a dynamic name or other metadata
        alto: alto,
        ancho: ancho,
        largo: largo
    };

    $.ajax({
        type: 'POST',
        url: la_url + '/fulfillment/agregar-bolsa',
        data: {
            productos: [producto], // Assuming your Laravel controller expects an array
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            console.log(res);
            if (res.exito) {
 
            } else {
                $('#ful_errores_tabla').text('Los productos solicitados superan el tamaño máximo del envío');
                // restaurarValoresAnteriores(); // Optional: define this if needed
            }
        },
        error: function(xhr) {
            console.error(xhr);
            $('#ful_errores_tabla').text('Error inesperado');
        }
    });
});
    function funcionAgregarProducto(rowProducto) {
        if (!rowProducto) return;

        const sku = rowProducto.querySelector("td:nth-child(2)").textContent.trim();
        const alto = parseFloat(rowProducto.querySelector("td:nth-child(6)").textContent.trim()) || 0;
        const ancho = parseFloat(rowProducto.querySelector("td:nth-child(7)").textContent.trim()) || 0;
        const largo = parseFloat(rowProducto.querySelector("td:nth-child(8)").textContent.trim()) || 0;

        const hiddenValue = document.getElementById("hiddenContadores").value;

        if (!hiddenValue) return;

        try {
            agregarProductoBolsa(productos);
        } catch (e) {
            console.error("❌ JSON inválido en hiddenContadores", e);
        }
    }

    function agregarProductoBolsa(productos) {
        console.log("Agrego producto...", productos)
        console.log(la_url)

        $.ajax({
            type: 'POST',
            url: la_url + '/fulfillment/agregar-bolsa',
            data: {
                productos: productos,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
                console.log(res);
                if (res.exito) {
                    const {
                        alto,
                        ancho,
                        largo
                    } = res.dimensiones;
                    document.getElementById('alturaDS').value = alto;
                    document.getElementById('anchoDS').value = ancho;
                    document.getElementById('largoDS').value = largo;
                    console.log(alto, ancho, largo);
                    $('#ful_errores_tabla').text('');

                } else {
                    // alert(res.mensaje);
                    $('#ful_errores_tabla').text('Los productos solicitados superan el tamaño maximo del envio');
                    restaurarValoresAnteriores();
                }
            },
            error: function(xhr) {
                console.error(xhr);
                // alert("❌ Error inesperado");
                $('#ful_errores_tabla').text('Error inesperado');


            }
        });
    }
    // class CompactadorDeEnvioTipoExcel {
    //     constructor() {
    //         this.paquetes = [];
    //     }

    //     agregarPaquete(l1, l2, l3) {
    //         this.paquetes.push([l1, l2, l3]);
    //     }

    //     calcularMedidasCompactadas() {
    //         if (this.paquetes.length === 0) {
    //             return {
    //                 lado1: 0,
    //                 lado2: 0,
    //                 lado3: 0,
    //                 volumenCompactado: 0
    //             };
    //         }

    //         let mayores = [];
    //         let medios = [];
    //         let menores = [];

    //         for (let [a, b, c] of this.paquetes) {
    //             let ordenados = [a, b, c].sort((x, y) => y - x); // descendente
    //             mayores.push(ordenados[0]);
    //             medios.push(ordenados[1]);
    //             menores.push(ordenados[2]);
    //         }

    //         const lado1 = Math.max(...mayores);
    //         const lado2 = Math.max(...medios);
    //         const lado3 = menores.reduce((acc, val) => acc + val, 0);
    //         const volumenCompactado = lado1 * lado2 * lado3;

    //         return {
    //             lado1,
    //             lado2,
    //             lado3,
    //             volumenCompactado
    //         };
    //     }

    //     obtenerPaquetes() {
    //         return this.paquetes;
    //     }

    //     reiniciar() {
    //         this.paquetes = [];
    //     }
    // }


    // $(document).ready(function() {
    //     const almacenamiento = new CompactadorDeEnvioTipoExcel();

    //     $("#form-agregar-elemento").submit(function(event) {
    //         event.preventDefault();

    //         const lado1 = parseFloat($("#lado1").val());
    //         const lado2 = parseFloat($("#lado2").val());
    //         const lado3 = parseFloat($("#lado3").val());

    //         almacenamiento.agregarPaquete(lado1, lado2, lado3);

    //         const resultado = almacenamiento.calcularMedidasCompactadas();

    //         $("#dimensiones-compactadas").text(
    //             `${resultado.lado1} x ${resultado.lado2} x ${resultado.lado3}`
    //         );

    //         $("#volumen-compactado").text(resultado.volumenCompactado);

    //         $("#lista-elementos").append(`
    //     <li class="list-group-item">
    //         📦 Paquete agregado: ${lado1} × ${lado2} × ${lado3}
    //     </li>
    // `);

    //         $("#form-agregar-elemento")[0].reset();

    //         console.log("Paquetes originales:");
    //         console.table(almacenamiento.obtenerPaquetes());
    //     });
    // });
</script>
@endsection