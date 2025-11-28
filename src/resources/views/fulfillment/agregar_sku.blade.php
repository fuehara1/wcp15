<style>

    
    td {
        background-color: #EEEEEE !important;
    }
    .tabla-alta {
        background-color: #FFFFFF !important;
        border-color: #FFFFFF !important;
    }
    input {
        border-color: #EEEEEE !important;
        background-color: #EEEEEE !important;
    }

    input[type="checkbox"] {
        border-color: #C5C5C5 !important;
        width: 20px;
        height: 20px;
        vertical-align: middle;
        margin: 0;
        padding: 0;
    }

    input[type="checkbox"]:checked {
        border-color: #152663 !important;
        background-color: #152663 !important;

    }

    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Para Firefox */
    input[type="number"] {
        -moz-appearance: textfield;
    }

    input {
        /* padding: 0 !important; */
    }
    #mensaje{
        color: #212529;
    }
    .page-link{
    background-color: #D9D9D9;
    color: #2897D4;
    /* padding: 0rem 0.4rem; */
    border-radius: 5px;
    /* padding: 0rem 0.3rem; */
    padding: 0rem 0.3rem;
    border: 0;
}
.page-item.disabled .page-link{
    background-color: #D9D9D9;
    color: #2897D4;

}
.page-item.active .page-link{
    background-color: #2897D4;
    color: #FFFFFF;
}
.page-item{
    z-index: 0;
}
.pagination {
    display: flex; /* Usar flexbox para centrar */
    justify-content: center; /* Centrar horizontalmente */
    align-items: center; /* Centrar verticalmente */
    list-style: none; /* Quitar viñetas de la lista */
    padding: 0; /* Quitar el relleno por defecto de la lista */
}
.pagination li {
    margin: 0 0.15rem;

     text-align: center;
    line-height: 21px;
}

.pagination li a {
    text-decoration: none;
    padding: 0px;
    display: inline-block; /* Cambiado de block a inline-block */
    min-width: 21px;
    height: 21px;
}
.page-item:not(:first-child) .page-link {
    margin-left: 0px;
}
.rotar-180 {
    transform: rotate(180deg);
    padding-top: 0.3rem;
}

input[type="checkbox"]:disabled {
    cursor: not-allowed;
    border: 1px solid #C5C5C5 !important;
}

input:disabled:not([type="checkbox"]) {
    cursor: not-allowed;
    border: none !important;
}

button:disabled {
    background-color: #C5C5C5 !important;
    color: #999 !important;
    cursor: not-allowed;
}

.tabla-inactiva table thead {
    background-color: #D9D9D9 !important;
}


.tabla-inactiva tbody {
    background-color: #EEEEEE !important;
}

.tabla-inactiva input:disabled,
.tabla-inactiva button:disabled {
    background-color: #EEEEEE !important;
    border-color: #C5C5C5 !important;
    cursor: not-allowed;
}

.tabla-inactiva button:disabled {
    background-color: #C5C5C5 !important;
    color: #999 !important;
    cursor: not-allowed;
}
.btn-disabled{
    display: none;
}
select {
    background-color: #EEEEEE !important;
    border-color: #C5C5C5 !important;
}
</style>
@php
    $activador = $activador ?? null;
    $deshabilitar = isset($activador) && is_null($activador) || $activador == 0 ? 'disabled' : '';
    $claseTabla = isset($activador) && is_null($activador) || $activador == 0 ? 'tabla-inactiva' : '';
    $tablaAlta = isset($activador) && is_null($activador) || $activador == 0 ? '' : 'tabla-alta';
@endphp


<form class="mb-0" id="form-oficio" action="{{ url('fulfillment/sku-alta') }}" role="form" method="POST">
    {{ csrf_field() }}
    <div style="max-height: 375px; overflow: auto;">

        <table class="mb-1 table table-hover mcr-table table-responsive {{ $claseTabla }}">
            <!-- <input value="ALTA" hidden id="accion" name="accion" class="form-control text-center" placeholder="-" type="text" /> -->

            <thead class="text-center align-middle">

                <th class="table-header" scope="col">Código de material (SKU)</th>
                <th class="table-header" scope="col">EAN</th>
                <th class="table-header" scope="col">Descripción del material</th>
                <th class="table-header" scope="col">Unidad de medida base</th>
                <th class="table-header" scope="col">Unidad de peso</th>
                <th class="table-header" scope="col">Peso neto</th>
                <th class="table-header" scope="col">Largo (cm)</th>
                <th class="table-header" scope="col">Ancho (cm)</th>
                <th class="table-header" scope="col">Alto (cm)</th>
                <th class="table-header" scope="col">Volumen</th>
                <th class="table-header" scope="col">Unidad volumen</th>
                <th class="table-header" scope="col">Serie</th>
                {{-- <th class="table-header" scope="col">Caja propia</th> --}}
                <th class="table-header" scope="col">Precio</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="table-text text-center  {{ $tablaAlta }}">
                        <input id="codigo_de_material" maxlength="11" name="codigo_de_material" class="form-control text-center {{ $tablaAlta }}" value="{{ old('codigo_de_material') }}" placeholder="-" type="text" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center  {{ $tablaAlta }}">
                        <input id="codigo_de_ean" maxlength="13" name="codigo_de_ean" class="form-control text-center {{ $tablaAlta }}" value="{{ old('codigo_de_ean') }}" placeholder="-" type="number" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input id="descripcion_del_material" maxlength="40" name="descripcion_del_material" class="form-control text-center {{ $tablaAlta }}" value="{{ old('descripcion_del_material') }}" placeholder="-" type="text" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <span class="form-control-plaintext">Unidad</span>
                        <input type="hidden" name="unidad_de_medida_base" id="unidad_de_medida_base" value="1">
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <span class="form-control-plaintext">kg</span>
                        <input type="hidden" name="unidad_de_peso" id="unidad_de_peso" value="2">
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input max="30" id="peso_neto" name="peso_neto" class="form-control text-center {{ $tablaAlta }}" placeholder="-" value="{{ old('peso_neto') }}" type="text" step="any" inputmode="decimal" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input id="largo" name="largo" class="form-control text-center {{ $tablaAlta }}" placeholder="-" value="{{ old('largo') }}" type="text" step="any" inputmode="decimal" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input id="ancho" name="ancho" class="form-control text-center {{ $tablaAlta }}" placeholder="-" value="{{ old('ancho') }}" type="text" step="any" inputmode="decimal" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input id="alto" name="alto" class="form-control text-center {{ $tablaAlta }}" placeholder="-" value="{{ old('alto') }}" type="text" step="any" inputmode="decimal" {{ $deshabilitar }} />
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <span id="volumen_visible" class="form-control-plaintext">-</span>
                        <input type="hidden" name="volumen" id="volumen" value="">
                    </td>

                    <td class="table-text text-center {{ $tablaAlta }}">
                        <span class="form-control-plaintext">cm3</span>
                        <input type="hidden" name="unidad_volumen" id="unidad_volumen" value="1">
                    </td>
                    <td class="table-text text-center {{ $tablaAlta }}" style="vertical-align: middle;">
                        <input id="serie" name="serie" class="form-check-input" type="checkbox" {{ old('serie') ? 'checked' : '' }} {{ $deshabilitar }} />
                    </td>
                    {{-- <td class="table-text text-center">
                        <input id="caja_propia" name="caja_propia" class="form-control text-center" placeholder="-" type="text" />
                    </td> --}}
                    <td class="table-text text-center {{ $tablaAlta }}">
                        <input id="precio" name="precio" class="form-control text-center {{ $tablaAlta }}" placeholder="-" value="{{ old('precio') }}" type="text" {{ $deshabilitar }} />
                    </td>
                </tr>
            </tbody>

        </table>
    </div>
    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-correo-primary btoModal mb-3
        " style="background-color:#FFCC00" id="btnAgregar" {{ $deshabilitar }}>Agregar</button>
    </div>
    <div class="col-12 d-flex justify-content-end">
        <button type="submit" class="btn btn-correo-primary btoModal btn-disabled" style="background-color:#FFCC00" id="btnGuardar">Guardar</button>
    </div>
    <input type="hidden" name="lote" id="lote" value="1">
    <input type="hidden" name="tiene_fecha_caducidad" id="tiene_fecha_caducidad" value="1">
</form>
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif
<div id="mensaje" class="alert" style="display: none;"></div>

@if ($errors->any())
    <div class="alert alert-danger">
        <div>{{ $errors->first() }}</div>
    </div>
@endif

<script>
    var urlModificar = '{{ url("/fulfillment/sku-editar") }}';
    var urlBaja = '{{ url("/fulfillment/sku-baja") }}';
</script>

<script>
    const normalizar = (v) => (v ?? '').toString().replace(/\./g, '').replace(',', '.');
    const n = (s) => {
    const x = parseFloat(normalizar(s));
    return Number.isFinite(x) ? x : NaN;
    };
   document.getElementById("btnAgregar").addEventListener("click", function (e) {
  const divMensaje = document.getElementById("mensaje");
//  e.preventDefault();
  const precioStr = document.getElementById("precio").value.trim();
  const pesoStr   = document.getElementById("peso_neto").value.trim();
  const largoStr  = document.getElementById("largo").value.trim();
  const anchoStr  = document.getElementById("ancho").value.trim();
  const altoStr   = document.getElementById("alto").value.trim();
  const codigoEan   = document.getElementById("codigo_de_ean").value.trim();
  const codigoMaterial   = document.getElementById("codigo_de_material").value.trim();
  const descripcionMaterial   = document.getElementById("descripcion_del_material").value.trim();

  const precio = n(precioStr);
  const peso   = n(pesoStr);
  const largo  = n(largoStr);
  const ancho  = n(anchoStr);
  const alto   = n(altoStr);
// alert(peso)
  const errores = [];
//   const camposTexto = {
//   "El código de material": document.getElementById("codigo_de_material").value.trim(),
//   "La descripción del material": document.getElementById("descripcion_del_material").value.trim()
// };

// for (const [nombre, valor] of Object.entries(camposTexto)) {
//   if (valor === "") {
//     errores.push(`${nombre} es obligatorio.`);
//   }
// }

// Campos numéricos obligatorios
// const camposNumericos = {
//   "Precio": document.getElementById("precio").value.trim(),
//   "Peso neto": document.getElementById("peso_neto").value.trim(),
//   "Largo": document.getElementById("largo").value.trim(),
//   "Ancho": document.getElementById("ancho").value.trim(),
//   "Alto": document.getElementById("alto").value.trim()
// };

// for (const [nombre, valor] of Object.entries(camposNumericos)) {
//   if (valor === "" || isNaN(valor)) {
//     errores.push(`El campo ${nombre} es obligatorio y debe ser un número válido.`);
//   }
// }
//  peso = Number(peso.toString().replace(',', '.'));

if (!codigoMaterial || codigoMaterial.trim() === "") {
    errores.push("El código de material es obligatorio.");
} 
// if (!codigoEan || codigoEan.trim() === "") {
//     errores.push("El código EAN es obligatorio.");
// } 
if (!descripcionMaterial || descripcionMaterial.trim() === "") {
    errores.push("La descripción del material es obligatorio.");
}  
  if (!Number.isFinite(peso))   errores.push("El peso neto es obligatorio.");
  if (!Number.isFinite(largo))  errores.push("El largo es obligatorio.");
  if (!Number.isFinite(ancho))  errores.push("El ancho es obligatorio.");
  if (!Number.isFinite(alto))   errores.push("El alto es obligatorio.");

  // Validar medidas individuales
  if (Number.isFinite(peso)  && peso  > 30) errores.push("El peso debe ser menor o igual a 30 kg.");
  if (Number.isFinite(peso)  && peso <= 0)  errores.push("El peso debe ser mayor a 0 kg.");
  if (Number.isFinite(largo) && largo > 70) errores.push("La largo debe ser menor o igual a 70 cm.");
  if (Number.isFinite(ancho) && ancho > 70) errores.push("La ancho debe ser menor o igual a 70 cm.");
  if (Number.isFinite(alto)  && alto  > 70) errores.push("La alto debe ser menor o igual a 70 cm.");

  // Validar suma total
  if (Number.isFinite(largo) && Number.isFinite(ancho) && Number.isFinite(alto)) {
    if (largo + ancho + alto > 170) errores.push("La suma (largo + ancho + alto) debe ser menor o igual a 170 cm.");
  }
  if (!Number.isFinite(precio)) errores.push("El precio es obligatorio.");
  if (Number.isFinite(precio)  && precio <= 0)  errores.push("El precio debe ser mayor a 0 (cero).");
  
  
  if (errores.length > 0) {
    e.preventDefault(); // Detener envío del formulario

    // divMensaje.innerHTML = errores.map(msg => `<li>${msg}</li>`).join("");
    divMensaje.innerHTML = errores.map(msg => `${msg} <br>`).join("");
    divMensaje.style.display = "block";
    divMensaje.className = "alert alert-danger"; // por si ya tenía otra clase
  } else {
    divMensaje.innerHTML = "";
    divMensaje.style.display = "none";
    divMensaje.classList.remove("alert-danger");
  }
});
document.addEventListener('DOMContentLoaded', function () {
    const largoInput = document.getElementById("largo");
    const anchoInput = document.getElementById("ancho");
    const altoInput = document.getElementById("alto");
    const volumenInput = document.getElementById("volumen");
    const volumenVisible = document.getElementById("volumen_visible");

 
    window.calcularVolumen = function () {
        const largo = n(largoInput.value);
        const ancho = n(anchoInput.value);
        const alto  = n(altoInput.value);

        if (Number.isFinite(largo) && Number.isFinite(ancho) && Number.isFinite(alto)) {
            const volumen = +(largo * ancho * alto).toFixed(2);
            volumenInput.value = volumen;
            volumenVisible.textContent = volumen;
        } else {
            volumenInput.value = '';
            volumenVisible.textContent = '-';
        }
        };

    [largoInput, anchoInput, altoInput].forEach(input => {
        input.addEventListener('input', calcularVolumen);
    });

    calcularVolumen();
 
});
</script>

