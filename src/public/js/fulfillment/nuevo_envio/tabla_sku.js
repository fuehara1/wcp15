class CompactadorDeEnvioTipoExcel {
    constructor() {
        this.paquetes = [];
    }

    agregarPaquete(l1, l2, l3) {
        this.paquetes.push([l1, l2, l3]);
    }

    calcularMedidasCompactadas() {
        if (this.paquetes.length === 0) {
            return {
                lado1: 0,
                lado2: 0,
                lado3: 0,
                volumenCompactado: 0
            };
        }

        let mayores = [];
        let medios = [];
        let menores = [];

        for (let [a, b, c] of this.paquetes) {
            let ordenados = [a, b, c].sort((x, y) => y - x); // descendente
            mayores.push(ordenados[0]);
            medios.push(ordenados[1]);
            menores.push(ordenados[2]);
        }

        const lado1 = Math.max(...mayores);
        const lado2 = Math.max(...medios);
        const lado3 = menores.reduce((acc, val) => acc + val, 0);
        const volumenCompactado = lado1 * lado2 * lado3;

        return {
            lado1,
            lado2,
            lado3,
            volumenCompactado
        };
    }

    obtenerPaquetes() {
        return this.paquetes;
    }

    reiniciar() {
        this.paquetes = [];
    }
} const almacenamiento = new CompactadorDeEnvioTipoExcel();
document.addEventListener("DOMContentLoaded", function () {
    let itemsSeleccionados = [];

    function actualizarHiddenInput() {
        console.log(itemsSeleccionados)
        // document.getElementById("hiddenContadores").value = JSON.stringify(itemsSeleccionados);
        // document.getElementById("hiddenContadoresAnterior").value = JSON.stringify(itemsSeleccionados);
        const hiddenContadores = document.getElementById("hiddenContadores");
        const hiddenContadoresAnterior = document.getElementById("hiddenContadoresAnterior");

        const nuevoValor = JSON.stringify(itemsSeleccionados);

        if (hiddenContadores.value) {
            const valorAnterior = hiddenContadores.value;

            if (valorAnterior !== nuevoValor) {
                hiddenContadoresAnterior.value = valorAnterior;
                hiddenContadores.value = nuevoValor;
                console.log("valor anteriore :");
                const rawHtml = document.getElementById("hiddenContadoresAnterior").value;

                const decodedJson = rawHtml.replace(/&quot;/g, '"');
                const objeto = JSON.parse(decodedJson);
                console.log(objeto);
            }
        } else {
            hiddenContadores.value = nuevoValor;
        }
        // console.log(hiddenContadoresAnterior);

    }
    document.body.addEventListener("input", function (event) {
        const target = event.target;

        if (target.classList.contains("counter-input")) {
            const row = target.closest("tr");
            if (!row) return;

            const disponible = parseInt(row.querySelector("td:nth-child(4)").textContent.trim(), 10) || 0;
            let value = parseInt(target.value, 10) || 0;

            if (value < 0) {
                value = 0;
            } else if (value > disponible) {
                value = disponible;
            }

            target.value = value;

            // También actualizar `itemsSeleccionados`
            const sku = row.querySelector("td:nth-child(2)").textContent.trim();
            const descripcion = row.querySelector("td:first-child").textContent.trim();
            let index = itemsSeleccionados.findIndex(item => item.sku === sku);
            const pesoUnitario = parseFloat(row.querySelector(".peso-neto").textContent.trim()) || 0;
            const precioUnitario = parseFloat(row.querySelector(".precio").textContent.trim()) || 0;
            const pesoTotal = +(pesoUnitario * value).toFixed(2);
            const precioTotal = +(precioUnitario * value).toFixed(2);

            const alto = parseFloat(row.querySelector("td:nth-child(6)").textContent.trim()) || 0;
            const ancho = parseFloat(row.querySelector("td:nth-child(7)").textContent.trim()) || 0;
            const largo = parseFloat(row.querySelector("td:nth-child(8)").textContent.trim()) || 0;


            if (value > 0) {
                if (index !== -1) {
                    itemsSeleccionados[index].cantidad = value;
                    itemsSeleccionados[index].peso = pesoTotal;
                    itemsSeleccionados[index].precio = precioTotal;
                    itemsSeleccionados[index].alto = alto;
                    itemsSeleccionados[index].ancho = ancho;
                    itemsSeleccionados[index].largo = largo;
                } else {
                    itemsSeleccionados.push({
                        sku,
                        descripcion,
                        cantidad: value,
                        peso: pesoTotal,
                        precio: precioTotal,
                        alto,
                        ancho,
                        largo
                    });
                }
            } else {
                if (index !== -1) {
                    itemsSeleccionados.splice(index, 1);
                }
            }

            actualizarHiddenInput();
        }
    });

    document.body.addEventListener("click", function (event) {
        const target = event.target;

        if (target.classList.contains("btn-decrease") || target.classList.contains("btn-increase")) {
            const row = target.closest("tr");
            if (!row) return;

            const disponible = parseInt(row.querySelector("td:nth-child(4)").textContent.trim(), 10) || 0;
            const alto = parseFloat(row.querySelector("td:nth-child(6)").textContent.trim()) || 0;
            const ancho = parseFloat(row.querySelector("td:nth-child(7)").textContent.trim()) || 0;
            const largo = parseFloat(row.querySelector("td:nth-child(8)").textContent.trim()) || 0;
            const counterContainer = target.closest(".counter");
            const counterInput = counterContainer.querySelector(".counter-input");
            const precioUnitario = parseFloat(row.querySelector(".precio").textContent.trim()) || 0;
            const pesoUnitario = parseFloat(row.querySelector(".peso-neto").textContent.trim()) || 0;
            let value = parseInt(counterInput.value, 10) || 0;
            console.log("peso unitario. " + pesoUnitario)
            if (target.classList.contains("btn-decrease") && value > 0) {
                value -= 1;
            } else if (target.classList.contains("btn-increase")) {
                if (value < disponible) {
                    value += 1;
                }
            }

            counterInput.value = value;

            // Actualizar array itemsSeleccionados
            const sku = row.querySelector("td:nth-child(2)").textContent.trim();
            const descripcion = row.querySelector("td:first-child").textContent.trim();
            const pesoTotal = +(pesoUnitario * value).toFixed(2); // 2 decimales
            const precioTotal = +(precioUnitario * value).toFixed(2);

            let index = itemsSeleccionados.findIndex(item => item.sku === sku);
console.log("PESO TOTAL NO MAYOR A 30")
console.log(pesoTotal)

                          

            if (value > 0) {
                if (index !== -1) {
                    itemsSeleccionados[index].cantidad = value;
                    itemsSeleccionados[index].peso = pesoTotal;
                    itemsSeleccionados[index].precio = precioTotal;
                    itemsSeleccionados[index].alto = alto;
                    itemsSeleccionados[index].ancho = ancho;
                    itemsSeleccionados[index].largo = largo;
                } else {
                    itemsSeleccionados.push({
                        sku,
                        descripcion,
                        cantidad: value,
                        peso: pesoTotal,
                        precio: precioTotal,
                        alto,
                        ancho,
                        largo
                    });
                }
            } else {
                if (index !== -1) {
                    itemsSeleccionados.splice(index, 1);
                }
            }

            actualizarHiddenInput();
// let pesoTotal1 = obtenerPesoTotal1(document.getElementById("hiddenContadores").value);
// console.log(pesoTotal1)
            // 👉 Calcular dimensiones y volumen compactado
            almacenamiento.reiniciar();

            itemsSeleccionados.forEach(item => {
                const fila = [...document.querySelectorAll("tr")].find(tr =>
                    tr.querySelector("td:nth-child(2)")?.textContent.trim() === item.sku
                );

                if (fila) {
                    const alto = parseFloat(fila.querySelector("td:nth-child(6)").textContent) || 0;
                    const ancho = parseFloat(fila.querySelector("td:nth-child(7)").textContent) || 0;
                    const largo = parseFloat(fila.querySelector("td:nth-child(8)").textContent) || 0;

                    for (let i = 0; i < item.cantidad; i++) {
                        almacenamiento.agregarPaquete(alto, ancho, largo);
                    }
                }
            });

            const resultado = almacenamiento.calcularMedidasCompactadas();

            // document.getElementById("lado1").value = resultado.lado1;
            // document.getElementById("lado2").value = resultado.lado2;
            // document.getElementById("lado3").value = resultado.lado3;
            // document.getElementById("resultado-volumen").value = resultado.volumenCompactado;
            let totalPeso = 0;
            let totalPrecio = 0;
            itemsSeleccionados.forEach(item => {
                const fila = [...document.querySelectorAll("tr")].find(tr =>
                    tr.querySelector("td:nth-child(2)")?.textContent.trim() === item.sku
                );

                if (fila) {

                    const pesoUnitario = parseFloat(fila.querySelector(".peso-neto").textContent.trim()) || 0;
                    totalPeso += pesoUnitario * item.cantidad;
                    const precioUnitario = parseFloat(fila.querySelector(".precio").textContent.trim()) || 0;
                    totalPrecio += precioUnitario * item.cantidad;
                }
            });

            // document.getElementById("peso-total").value = totalPeso;
            funcionAgregarProducto(row)

        }
    });



    // Capturar cambios manuales en el input
    document.body.addEventListener("input", function (event) {
        if (event.target.classList.contains("counter-input")) {
            let value = parseInt(event.target.value, 10) || 0;
            const row = event.target.closest("tr");
            const sku = row.querySelector("td:nth-child(2)").textContent.trim();
            const descripcion = row.querySelector("td:first-child").textContent.trim();
            const pesoUnitario = parseFloat(row.querySelector(".peso-neto").textContent.trim()) || 0;
            const pesoTotal = +(pesoUnitario * value).toFixed(2); // 2 decimales
            const precioUnitario = parseFloat(row.querySelector(".precio").textContent.trim()) || 0;
            const precioTotal = +(precioUnitario * value).toFixed(2); // 2 decimales
            let index = itemsSeleccionados.findIndex(item => item.sku === sku);

            if (value > 0) {
                if (index !== -1) {
                    itemsSeleccionados[index].cantidad = value;
                    itemsSeleccionados[index].peso = pesoTotal;
                    itemsSeleccionados[index].precio = precioTotal;
                } else {
                    itemsSeleccionados.push({
                        sku,
                        descripcion,
                        cantidad: value,
                        peso: pesoTotal,
                        precio: precioTotal
                    });
                }
            } else {
                if (index !== -1) {
                    itemsSeleccionados.splice(index, 1);
                }
            }

            actualizarHiddenInput();

            // 👉 Calcular dimensiones y volumen compactado
            almacenamiento.reiniciar();

            itemsSeleccionados.forEach(item => {
                const fila = [...document.querySelectorAll("tr")].find(tr =>
                    tr.querySelector("td:nth-child(2)")?.textContent.trim() === item.sku
                );

                if (fila) {
                    const alto = parseFloat(fila.querySelector("td:nth-child(6)").textContent) || 0;
                    const ancho = parseFloat(fila.querySelector("td:nth-child(7)").textContent) || 0;
                    const largo = parseFloat(fila.querySelector("td:nth-child(8)").textContent) || 0;

                    for (let i = 0; i < item.cantidad; i++) {
                        almacenamiento.agregarPaquete(alto, ancho, largo);
                    }
                }
            });

            const resultado = almacenamiento.calcularMedidasCompactadas();

            // document.getElementById("lado1").value = resultado.lado1;
            // document.getElementById("lado2").value = resultado.lado2;
            // document.getElementById("lado3").value = resultado.lado3;
            // document.getElementById("resultado-volumen").value = resultado.volumenCompactado;
            let totalPeso = 0;
            let totalPrecio = 0;
            itemsSeleccionados.forEach(item => {
                const fila = [...document.querySelectorAll("tr")].find(tr =>
                    tr.querySelector("td:nth-child(2)")?.textContent.trim() === item.sku
                );

                if (fila) {
                    const pesoUnitario = parseFloat(fila.querySelector(".peso-neto").textContent.trim()) || 0;
                    totalPeso += pesoUnitario * item.cantidad;
                    const precioUnitario = parseFloat(fila.querySelector(".precio").textContent.trim()) || 0;
                    totalPrecio += precioUnitario * item.cantidad;
                }

            });
            funcionAgregarProducto(row)
            // document.getElementById("peso-total").value = totalPeso;
        }
    });
    function agregarProductoBolsa(productos) {
        console.log("Agrego producto...", productos)
        console.log(la_url)
        // let pesoTotal = obtenerPesoTotal1(document.getElementById("hiddenContadores").value);
        // if(pesoTotal >= 30){
        //     $('#ful_errores_tabla').text('Los productos solicitados superan el peso maximo de 30kg del envio');
        //     restaurarValoresAnteriores();
        //     return false
        // }
        $.ajax({
            type: 'POST',
            url: la_url + '/fulfillment/agregar-bolsa',
            data: {
                productos: productos,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                console.log(res);
                if (res.exito) {
                    const { alto, ancho, largo } = res.dimensiones.dimensiones;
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
            error: function (xhr) {
                console.error(xhr);
                // alert("❌ Error inesperado");
                $('#ful_errores_tabla').text('Error inesperado');

                if (xhr.status === 401) {
                    // alert('Tu sesión ha expirado. Serás redirigido al login.');
                    window.location.href = 'sesion-expirada';
                    return;
                }
            }
        });
    }
    // document.body.addEventListener("click", function (event) {
    //     const btn = event.target;

    //     if (btn.classList.contains("btn-increase")) {
    //         const row = btn.closest("tr");
    //         if (!row) return;

    //         const sku = row.querySelector("td:nth-child(2)").textContent.trim();
    //         const alto = parseFloat(row.querySelector("td:nth-child(6)").textContent.trim()) || 0;
    //         const ancho = parseFloat(row.querySelector("td:nth-child(7)").textContent.trim()) || 0;
    //         const largo = parseFloat(row.querySelector("td:nth-child(8)").textContent.trim()) || 0;

    //         agregarProductoBolsa(JSON.parse(document.getElementById("hiddenContadores").value));
    //     }
    // });

    function funcionAgregarProducto(rowProducto) {
        if (!rowProducto) return;

        const sku = rowProducto.querySelector("td:nth-child(2)").textContent.trim();
        const alto = parseFloat(rowProducto.querySelector("td:nth-child(6)").textContent.trim()) || 0;
        const ancho = parseFloat(rowProducto.querySelector("td:nth-child(7)").textContent.trim()) || 0;
        const largo = parseFloat(rowProducto.querySelector("td:nth-child(8)").textContent.trim()) || 0;

        const hiddenValue = document.getElementById("hiddenContadores").value;

        if (!hiddenValue) return;

        try {
            const productos = JSON.parse(hiddenValue);
            if (Array.isArray(productos) && productos.length > 0) {
                agregarProductoBolsa(productos);
            }
        } catch (e) {
            console.error("❌ JSON inválido en hiddenContadores", e);
        }
    }
    function restaurarValoresAnteriores() {
        const inputAnterior = document.getElementById("hiddenContadoresAnterior");
        if (!inputAnterior || !inputAnterior.value) return;

        try {
            const productosAnteriores = JSON.parse(inputAnterior.value);

            // Resetear TODOS los inputs de cantidad a 0 antes de restaurar
            const filas = document.querySelectorAll("table tr");
            filas.forEach(fila => {
                const inputCantidad = fila.querySelector(".counter-input");
                if (inputCantidad) inputCantidad.value = 0;
            });

            // Restaurar cantidades anteriores
            productosAnteriores.forEach(producto => {
                filas.forEach(fila => {
                    const skuCell = fila.querySelector("td:nth-child(2)");
                    const inputCantidad = fila.querySelector(".counter-input");

                    if (skuCell && inputCantidad && skuCell.textContent.trim() === producto.sku) {
                        inputCantidad.value = producto.cantidad;
                    }
                });
            });

            // Restaurar hidden y itemsSeleccionados
            document.getElementById("hiddenContadores").value = inputAnterior.value;
            itemsSeleccionados = productosAnteriores;

            console.log("✅ Valores anteriores restaurados correctamente.");

        } catch (e) {
            console.error("❌ Error al restaurar valores anteriores:", e);
        }
    }

   function obtenerPesoTotal1(valor) {
  let itemsSeleccionados = JSON.parse(valor); // Convertir string a array de objetos

  let totalPeso = 0;
  itemsSeleccionados.forEach(function (item) {
    totalPeso += parseFloat(item.peso); // Sumamos el campo 'peso'
  });

  console.log("Peso total:", totalPeso);
  return totalPeso;
}
});
