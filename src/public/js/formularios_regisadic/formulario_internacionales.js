const paises = [
  { codigo: "AF", descripcion: "Afganistán", paraiso: "N" },
  { codigo: "AL", descripcion: "Albania", paraiso: "N" },
  { codigo: "DE", descripcion: "Alemania", paraiso: "N" },
  { codigo: "AD", descripcion: "Andorra", paraiso: "S" },
  { codigo: "AO", descripcion: "Angola", paraiso: "N" },
  { codigo: "AI", descripcion: "Anguila", paraiso: "S" },
  { codigo: "AG", descripcion: "Antigua y Barbuda", paraiso: "S" },
  { codigo: "SA", descripcion: "Arabia Saudita", paraiso: "N" },
  { codigo: "AR", descripcion: "Argentina", paraiso: "N" },
  { codigo: "AM", descripcion: "Armenia", paraiso: "N" },
  { codigo: "AW", descripcion: "Aruba", paraiso: "S" },
  { codigo: "AU", descripcion: "Australia", paraiso: "N" },
  { codigo: "AT", descripcion: "Austria", paraiso: "N" },
  { codigo: "BS", descripcion: "Bahamas", paraiso: "S" },
  { codigo: "BH", descripcion: "Baréin", paraiso: "S" },
  { codigo: "BB", descripcion: "Barbados", paraiso: "S" },
  { codigo: "BE", descripcion: "Bélgica", paraiso: "N" },
  { codigo: "BZ", descripcion: "Belice", paraiso: "S" },
  { codigo: "BM", descripcion: "Bermudas", paraiso: "S" },
  { codigo: "BO", descripcion: "Bolivia", paraiso: "N" },
  { codigo: "BR", descripcion: "Brasil", paraiso: "N" },
  { codigo: "VG", descripcion: "Islas Vírgenes Británicas", paraiso: "S" },
  { codigo: "KY", descripcion: "Islas Caimán", paraiso: "S" },
  { codigo: "CL", descripcion: "Chile", paraiso: "N" },
  { codigo: "CN", descripcion: "China", paraiso: "N" },
  { codigo: "CO", descripcion: "Colombia", paraiso: "N" },
  { codigo: "CR", descripcion: "Costa Rica", paraiso: "S" },
  { codigo: "CU", descripcion: "Cuba", paraiso: "N" },
  { codigo: "CW", descripcion: "Curazao", paraiso: "S" },
  { codigo: "CY", descripcion: "Chipre", paraiso: "S" },
  { codigo: "DK", descripcion: "Dinamarca", paraiso: "N" },
  { codigo: "DO", descripcion: "República Dominicana", paraiso: "N" },
  { codigo: "EC", descripcion: "Ecuador", paraiso: "N" },
  { codigo: "EG", descripcion: "Egipto", paraiso: "N" },
  { codigo: "SV", descripcion: "El Salvador", paraiso: "N" },
  { codigo: "ES", descripcion: "España", paraiso: "N" },
  { codigo: "US", descripcion: "Estados Unidos", paraiso: "N" },
  { codigo: "AE", descripcion: "Emiratos Árabes Unidos", paraiso: "S" },
  { codigo: "FR", descripcion: "Francia", paraiso: "N" },
  { codigo: "GB", descripcion: "Reino Unido", paraiso: "N" },
  { codigo: "GI", descripcion: "Gibraltar", paraiso: "S" },
  { codigo: "GR", descripcion: "Grecia", paraiso: "N" },
  { codigo: "GT", descripcion: "Guatemala", paraiso: "N" },
  { codigo: "HN", descripcion: "Honduras", paraiso: "N" },
  { codigo: "HK", descripcion: "Hong Kong", paraiso: "S" },
  { codigo: "HU", descripcion: "Hungría", paraiso: "N" },
  { codigo: "IE", descripcion: "Irlanda", paraiso: "S" },
  { codigo: "IL", descripcion: "Israel", paraiso: "N" },
  { codigo: "IT", descripcion: "Italia", paraiso: "N" },
  { codigo: "JM", descripcion: "Jamaica", paraiso: "S" },
  { codigo: "JP", descripcion: "Japón", paraiso: "N" },
  { codigo: "JE", descripcion: "Jersey", paraiso: "S" },
  { codigo: "JO", descripcion: "Jordania", paraiso: "N" },
  { codigo: "KW", descripcion: "Kuwait", paraiso: "S" },
  { codigo: "LU", descripcion: "Luxemburgo", paraiso: "S" },
  { codigo: "MO", descripcion: "Macao", paraiso: "S" },
  { codigo: "MY", descripcion: "Malasia", paraiso: "N" },
  { codigo: "MT", descripcion: "Malta", paraiso: "S" },
  { codigo: "MX", descripcion: "México", paraiso: "N" },
  { codigo: "MC", descripcion: "Mónaco", paraiso: "S" },
  { codigo: "NI", descripcion: "Nicaragua", paraiso: "N" },
  { codigo: "NL", descripcion: "Países Bajos", paraiso: "N" },
  { codigo: "PA", descripcion: "Panamá", paraiso: "S" },
  { codigo: "PY", descripcion: "Paraguay", paraiso: "N" },
  { codigo: "PE", descripcion: "Perú", paraiso: "N" },
  { codigo: "PH", descripcion: "Filipinas", paraiso: "N" },
  { codigo: "PT", descripcion: "Portugal", paraiso: "N" },
  { codigo: "PR", descripcion: "Puerto Rico", paraiso: "S" },
  { codigo: "QA", descripcion: "Qatar", paraiso: "S" },
  { codigo: "DO", descripcion: "República Dominicana", paraiso: "N" },
  { codigo: "SG", descripcion: "Singapur", paraiso: "S" },
  { codigo: "SE", descripcion: "Suecia", paraiso: "N" },
  { codigo: "CH", descripcion: "Suiza", paraiso: "S" },
  { codigo: "TR", descripcion: "Turquía", paraiso: "N" },
  { codigo: "UA", descripcion: "Ucrania", paraiso: "N" },
  { codigo: "UY", descripcion: "Uruguay", paraiso: "N" },
  { codigo: "VE", descripcion: "Venezuela", paraiso: "S" },
];
$(document).ready(function () {
  function cargarPaises() {
    const select = document.getElementById("internacionales_pais_destino");

    paises.forEach(pais => {
      const option = document.createElement("option");
      option.value = pais.descripcion;
      option.textContent = pais.descripcion;
      select.appendChild(option);
    });
  }
  let pasoActual = 1;
  const totalPasos = 4;
  function resetearServicios() {
    $("#internacionales_panel4 input[type='checkbox']").prop("disabled", true).prop("checked", false);
  }
  function mostrarPaso(paso) {
    // console.log("Paso actual:", paso);

    // Oculta todos los paneles y muestra solo el actual
    $(".internacionales_panel").hide();
    $("#internacionales_panel" + paso).show();

    // Reinicia el estado de todos los pasos (quita clases y restaura íconos vacíos)
    $("#li_internacionales_envio, #li_internacionales_destino, #li_internacionales_producto, #li_internacionales_servicio")
      .removeClass("active visited")
      .find("i").removeClass("bi-circle-fill").addClass("bi-circle");

    // Ajusta el texto del botón y el título según el paso
    if (paso === 4) {
      $("#btnSiguiente").text("Generar Rótulo");
      $("#titulo-internacionales").text("Paquete");
    } else {
      $("#btnSiguiente").text("Siguiente");
      $("#titulo-internacionales").text("Internacionales");
    }

    // Marca los pasos anteriores como visitados
    for (let i = 1; i < paso; i++) {
      const liId =
        i === 1 ? "#li_internacionales_envio" :
          i === 2 ? "#li_internacionales_destino" :
            i === 3 ? "#li_internacionales_producto" :
              i === 4 ? "#li_internacionales_servicio" : "";

      if (liId) {
        $(liId).addClass("visited");
        $(liId + " i").removeClass("bi-circle").addClass("bi-circle-fill");
      }
    }

    // Define cuál es el paso activo
    const activeLiId =
      paso === 1 ? "#li_internacionales_envio" :
        paso === 2 ? "#li_internacionales_destino" :
          paso === 3 ? "#li_internacionales_producto" :
            paso === 4 ? "#li_internacionales_servicio" : "";

    // Aplica la clase "active" al paso actual y cambia su ícono
    if (activeLiId) {
      $(activeLiId).addClass("active");
      $(activeLiId + " i").removeClass("bi-circle").addClass("bi-circle-fill");

      // Si estamos en el paso 2, carga los países
      if (paso === 2) cargarPaises();
    }

    // Si estamos en el paso 4, muestra los productos
    if (paso === 4) {
      mostrarProductos();
    }
  }


  $("#internacional_btn_siguiente").on("click", function () {
    if (checkFieldsComplete('internacionales_panel' + pasoActual))
      return;
    if (pasoActual === 4) {
      const selectServicio = $("#tipo_form");

      selectServicio.prop("disabled", false);
      $("#internacionales_form1").submit();
    } else {

      if (pasoActual < totalPasos) {

        pasoActual++;
        mostrarPaso(pasoActual);
        if (pasoActual === 4) {
          const servicioData = determinarServicioInternacional();

          console.log("Servicio: ", servicioData.servicio);

          const selectServicio = $("#tipo_form");

          // Limpia el select por si ya tenía opciones previas
          selectServicio.empty();

          // Crea una opción con el servicio calculado
          const opcion = $("<option>")
            .val(servicioData.value)
            .text("Servicio: " + servicioData.servicio);

          // Agrega la opción al select y la selecciona
          selectServicio.append(opcion);
          selectServicio.val(servicioData.value);

        }
      }
    }
  });

  $("#internacional_btn_atras").on("click", function () {
    if (pasoActual > 1) {
      pasoActual--;
      mostrarPaso(pasoActual);
    }
  });

  // inicializar
  mostrarPaso(pasoActual);

  // function habilitarServicios() {
  //   resetearServicios();

  //   let peso = parseFloat($("#internacionales_peso_paquete").val()) || 0;
  //   let valor = parseFloat($("#internacionales_valor_paquete").val()) || 0;
  //   let medidas = $("#internacionales_medidas_paquete").val().split("/").map(Number);
  //   let largo = medidas[0] || 0;
  //   let alto = medidas[1] || 0;
  //   let ancho = medidas[2] || 0;
  //   let sumaMedidas = largo + alto + ancho;
  //   // console.log(peso);
  //   // console.log(medidas);
  //   // console.log(sumaMedidas);
  //   //Condición 1 (Rótulo Prime + CN22, SOLO si destino = USA)
  //   // if (destino === "US" && peso > 0 && peso < 2 && valor < 300 && sumaMedidas < 90 && largo <= 60 && alto <= 60 && ancho <= 60) {
  //   //   $("#chk_prime_cn22").prop("disabled", false);
  //   // }

  //   //Condición 2 (Rótulo + CN22, aplica general)
  //   if (peso > 0 && peso < 2 && valor < 300 && sumaMedidas < 90 && largo <= 60 && alto <= 60 && ancho <= 60) {
  //     $("#chk_rotulo_cn22").prop("disabled", false);
  //   }

  //   //Condición 3 (Rótulo + CN23)
  //   if (peso > 0 && peso < 20) {
  //     $("#chk_rotulo_cn23").prop("disabled", false);
  //   }

  //   //Condición 4 (+ CP71)
  //   let contorno = 2 * (alto + ancho);
  //   if (largo <= 105 && (largo + contorno) <= 200) {
  //     $("#chk_cp71").prop("disabled", false);
  //   }
  // }

  function mostrarError() {
    $("#internacionales-errors1").removeClass("d-none");
  }
  function ocultarError() {
    $("#internacionales-errors1").addClass("d-none");

  }

  //VALIDACIONES 
  //PASO 1
  $("#internacionales_nombre_origen").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });
  $("#internacionales_empresa_origen").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });
  $("#internacionales_telefono_origen").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 12) {
      this.value = this.value.slice(0, 12);
    }
  });
  $("#internacionales_direccion_origen").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });

  $("#internacionales_codigo_postal_origen").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 4) {
      this.value = this.value.slice(0, 4);
    }
  });

  //PASO 2

  $("#internacionales_nombre_destino").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });
  $("#internacionales_razon_social_destino").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });
  $("#internacionales_direccion_destino").on("input", function () {
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '');
    if (this.value.length > 35) {
      this.value = this.value.slice(0, 35);
    }
  });
  $("#internacionales_telefono_destino").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 12) {
      this.value = this.value.slice(0, 12);
    }
  });
  $("#internacionales_codigo_postal_destino").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, '');
    if (this.value.length > 4) {
      this.value = this.value.slice(0, 4);
    }
  });
  //PASO 3
  $(document).on("input", 'input[name="valor_paquete[]"], input[name="cantidad_paquete[]"], #internacionales_peso_paquete, #internacionales_largo, #internacionales_alto, #internacionales_ancho', function () {
    // Permitir solo números y un solo punto decimal
    this.value = this.value.replace(/[^0-9.]/g, '');
    // Evita más de un punto
    if ((this.value.match(/\./g) || []).length > 1) {
      this.value = this.value.replace(/\.+$/, '');
    }
    const id = this.id;
    const name = $(this).attr("name");
    let max = null;

    // Asigna longitud máxima según el campo
    switch (true) {
      case name === "valor_paquete[]":
        max = 6; // Ej: máximo 6 caracteres
        break;
      case name === "cantidad_paquete[]":
        max = 3; // Ej: máximo 3 dígitos
        break;
      case id === "internacionales_peso_paquete":
        max = 5; // Ej: 99.99
        break;
      case id === "internacionales_largo":
      case id === "internacionales_ancho":
      case id === "internacionales_alto":
        max = 4; // Ej: 999.9
        break;
    }

    // Aplica el límite si está definido
    if (max && this.value.length > max) {
      this.value = this.value.slice(0, max);
    }
  });

 $(document).on("input", 'input[name="valor_letra_paquete[]"], input[name="detalle_paquete[]"], input[name="observaciones_paquete[]"]', function () {
  const name = $(this).attr("name");
  let max = null;

   if (name === "valor_letra_paquete[]") {
    // Solo letras, espacios, tildes y ñ
    this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');
  } else {
    // Letras, números, espacios, tildes y ñ
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s]/g, '');
  }

   switch (name) {
    case "valor_letra_paquete[]":
      max = 30;
      break;
    case "detalle_paquete[]":
      max = 30;
      break;
    case "observaciones_paquete[]":
      max = 50;
      break;
  }
  if (max && this.value.length > max) {
    this.value = this.value.slice(0, max);
  }
});



  let productIndex = 0;

  function agregarProducto() {
    productIndex++;

    const template = document.getElementById('productoTemplate');
    const clone = template.cloneNode(true);

    // Mostrar el producto
    clone.classList.remove('d-none');
    clone.removeAttribute('id'); // eliminamos el id del template

    // IDs únicos solo para el acordeón
    const collapseId = `productoCollapse${productIndex}`;
    const headerId = `productoHeader${productIndex}`;

    const button = clone.querySelector('.accordion-button');
    const collapse = clone.querySelector('.accordion-collapse');

    button.setAttribute('data-bs-target', `#${collapseId}`);
    button.setAttribute('aria-controls', collapseId);
    button.setAttribute('aria-expanded', productIndex === 1 ? 'true' : 'false');
    collapse.id = collapseId;
    clone.querySelector('.accordion-header').id = headerId;

    // Actualizamos título
    clone.querySelector('.titulo-producto').textContent = `Producto ${productIndex}`;
    clone.querySelectorAll('input, select').forEach(el => {
      el.disabled = false;
      el.value = '';
      if (el.name !== 'observaciones_paquete[]') {
        el.setAttribute('data-checkfield', 'true');
      }
    });
    // Limpia los valores de todos los campos
    clone.querySelectorAll('input, select').forEach(el => {
      el.value = '';
    });

    // Mostramos el primer producto expandido automáticamente
    if (productIndex === 1) {
      button.classList.remove('collapsed');
      collapse.classList.add('show');
    } else {
      button.classList.add('collapsed');
      collapse.classList.remove('show');
    }

    // Agregamos al contenedor
    document.getElementById('productosAccordion').appendChild(clone);

    // Botón eliminar con confirmación
    // clone.querySelector('.eliminar-producto').addEventListener('click', function () {
    //   Swal.fire({
    //     title: '¿Eliminar producto?',
    //     text: 'Esta acción no se puede deshacer.',
    //     icon: 'warning',
    //     showCancelButton: true,
    //     confirmButtonText: 'Sí, eliminar',
    //     cancelButtonText: 'Cancelar',
    //     confirmButtonColor: '#d33',
    //     cancelButtonColor: '#3085d6'
    //   }).then((result) => {
    //     if (result.isConfirmed) {
    //       clone.remove();
    //       actualizarTitulosProductos();
    //       Swal.fire({
    //         title: 'Eliminado',
    //         text: 'El producto fue eliminado correctamente.',
    //         icon: 'success',
    //         timer: 1500,
    //         showConfirmButton: false
    //       });
    //     }
    //   });
    // });
    clone.querySelector('.eliminar-producto').addEventListener('click', function () {
      clone.remove();
      actualizarTitulosProductos();
    });
  }

  // Actualiza los títulos de los productos (por ejemplo, después de eliminar uno)
  function actualizarTitulosProductos() {
    const productos = document.querySelectorAll('.producto-item:not(#productoTemplate)');
    productos.forEach((item, index) => {
      const titulo = item.querySelector('.titulo-producto');
      if (titulo) titulo.textContent = `Producto ${index + 1}`;
    });
  }


  // Función auxiliar para actualizar los títulos cuando se elimina un producto
  // function actualizarTitulosProductos() {
  //   const productos = document.querySelectorAll('.producto-item:not(#productoTemplate)');
  //   productos.forEach((item, index) => {
  //     item.querySelector('.titulo-producto').textContent = `Producto ${index + 1}`;
  //   });
  // }


  // Botón para agregar productos
  $('#addProducto').click(agregarProducto);

  // Agregar automáticamente el primer producto al cargar la página
  agregarProducto();
  function mostrarProductos() {
    // const productos = [];

    //  $(".producto-item:not(#productoTemplate)").each(function (index) {
    //   const producto = {
    //     valor: $(this).find('input[name="valor_paquete[]"]').val(),
    //     valor_letras: $(this).find('input[name="valor_letra_paquete[]"]').val(),
    //     contenido: $(this).find('select[name="contenido_paquete[]"]').val(),
    //     detalle: $(this).find('input[name="detalle_paquete[]"]').val(),
    //     cantidad: $(this).find('input[name="cantidad_paquete[]"]').val(),
    //     categoria: $(this).find('select[name="categoria_paquete[]"]').val(),
    //     observaciones: $(this).find('input[name="observaciones_paquete[]"]').val()
    //   };

    //   productos.push(producto);
    // });

    // console.log("📦 Productos cargados:");
    // console.log(productos);
    const servicioData = determinarServicioInternacional();
    console.log("Servicio:", servicioData.servicio);
    console.log("Resultado:", servicioData.resultado);
  }

  function determinarServicioInternacional() {
    let totalValor = 0;
    let totalCantidad = 0;
    $(".producto-item:not(#productoTemplate)").each(function () {
      const valor = parseFloat($(this).find('input[name="valor_paquete[]"]').val()) || 0;
      const cantidad = parseInt($(this).find('input[name="cantidad_paquete[]"]').val()) || 0;

      totalValor += valor;
      totalCantidad += cantidad;
    });
    const destino = $("#internacionales_pais_destino").val(); // código o nombre del país
    const peso = parseFloat($("#internacionales_peso_paquete").val()) || 0;
    const valor = parseFloat($("#valor_total").val()) || 0; // suponiendo que calculás el valor total
    const largo = parseFloat($("#internacionales_largo").val()) || 0;
    const alto = parseFloat($("#internacionales_alto").val()) || 0;
    const ancho = parseFloat($("#internacionales_ancho").val()) || 0;

    const sumaDimensiones = largo + alto + ancho;
    const mayorDimension = Math.max(largo, alto, ancho);

    //  1) Pequeño paquete internacional con seguimiento (solo EE.UU.)
    if (
      destino?.toLowerCase() === "estados unidos" &&
      peso < 2 &&
      totalValor < 300 &&
      sumaDimensiones < 90 &&
      mayorDimension <= 60
    ) {
      return {
        servicio: "Pequeño paquete internacional con seguimiento",
        value: "pequeño_paquete_internacional",
        resultado: "Rótulo (Prime) + CN22"
      };
    }

    //  2) Pequeño Paquete (otros destinos)
    if (
      peso < 2 &&
      valor < 300 &&
      sumaDimensiones < 90 &&
      mayorDimension <= 60
    ) {
      return {
        servicio: "Pequeño Paquete",
        value: "pequeño_paquete_internacional",
        resultado: "Rótulo + CN22"
      };
    }

    //  3) Servicio Encomienda (peso entre 0 y 20 kg)
    if (peso > 0 && peso < 20) {
      return {
        servicio: "Encomienda internacional",
        value: "encomienda_internacional",
        resultado: "Rótulo + CN23"
      };
    }

    //  4) Internacional + CP71 (dimensiones especiales)
    if (largo <= 105 && largo + (alto + ancho) <= 200) {
      return {
        servicio: "Internacional",
        value: "internacional",
        resultado: "CP71"
      };
    }

    //  No cumple ninguna condición
    return {
      servicio: "Condiciones fuera de rango",
      resultado: "-"
    };
  }


});
