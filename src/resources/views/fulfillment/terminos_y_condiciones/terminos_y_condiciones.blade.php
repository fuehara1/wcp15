@extends('mcr.menu_completo')

@section('contenido_pagina')

    {{-- Scripts --}}
    <script
        src="{{ asset('js/datelang_bootstrap.js') }}?v={{ filemtime(public_path('js/datelang_bootstrap.js')) }}"></script>
    <script src="{{ asset('js/envios.js') }}?v={{ filemtime(public_path('js/envios.js')) }}"></script>
    <script src="{{ asset('js/envios/consulta.js') }}?v={{ filemtime(public_path('js/envios/consulta.js')) }}"></script>
    <script src="{{ asset('js/pager.js') }}?v={{ filemtime(public_path('js/pager.js')) }}"></script>

    {{-- Estilos --}}
    <link rel="stylesheet"
        href="{{ asset('css/envios/consulta.css') }}?v={{ filemtime(public_path('css/envios/consulta.css')) }}"
        type="text/css" media="all" />
    <link rel="stylesheet" href="{{ asset('css/faqs.css') }}?v={{ filemtime(public_path('css/faqs.css')) }}" type="text/css"
        media="all" />

    <style>
        .titulo-seccion {
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-weight: bold;
            font-size: 20px;
            color: #191919;
        }

        .texto {
            text-align: justify;
        }

        .subtitulo-seccion {
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 18px;
            color: #191919;
        }

        .subsubtitulo-seccion {
            margin-top: 0.75rem;
            font-weight: 600;
            font-size: 16px;
            color: #191919;
        }

        .titulo {
            font-size: 26px;
        }
    </style>


    <div class="minHContainer container-fluid bg-correo-very-light-grey px-5 envio">

        <h2 class="titulo pt-5 pb-3" style="color: #191919;">Paq.Ar Full</h2>

        <div class="cuerpo-texto">
            <p class="texto">
                El Servicio Paq.Ar Full es un servicio adicional, optativo y complementario al Servicio Paq.Ar y requiere e
                implica la aceptación y cumplimiento del presente documento, los Términos y Condiciones MiCorreo y de todas
                las demás políticas y principios incorporados a los mismos por referencia. Cualquier modificación del
                presente documento será notificada a los Usuarios a través del Sitio Web o mediante correo electrónico al
                email que se informe.
            </p>
        </div>

        <h2 class="titulo-seccion">1. Alcance del Servicio Paq.Ar Full</h2>
        <div class="cuerpo-texto">
            <p class="texto">
                El Servicio Paq.Ar Full comprende la recepción, clasificación, resguardo temporal, recolección, empaque,
                embalaje exterior (en los casos en los que aplique), etiquetado y preparación de pedidos sobre los Bienes
                recibidos en el Centro de Almacenamiento del Correo Argentino, todo ello de acuerdo con la información
                suministrada por los usuarios; y la entrega de dichos bienes a Correo Argentino dentro del marco del
                servicio Paq.Ar para su entrega al destinatario final.
            </p>
        </div>

        <h2 class="titulo-seccion">2. Funcionamiento del Servicio Paq.Ar Full</h2>

        <h3 class="subtitulo-seccion">2.a. Acceso al Servicio Paq.Ar Full</h3>
        <div class="cuerpo-texto">
            <p class="texto">
                El acceso al Servicio Paq.Ar Full requiere que el Usuario lo solicite a Correo Argentino, y que Correo
                Argentino acepte dicha solicitud.<br>

                Correo Argentino se reserva el derecho de rechazar dicha solicitud, sin que tal decisión genere para el
                Usuario derechos de indemnización o resarcimiento.<br>

                La utilización del Servicio Paq.Ar Full por parte del usuario requiere la utilización del Servicio Paq.Ar
                para la entrega de los Bienes al Usuario una vez que dichos Bienes se hayan vendido. Las características de
                distribución (modalidades y estándar de entrega) se encuentran disponibles en el apartado “descripción del
                Producto” de los términos y condiciones generales de la Plataforma
                https://micorreo.correoargentino.com.ar/MiCorreo/public/infopaqarpymes
            </p>
        </div>

        <h3 class="subtitulo-seccion">2.b. Entrega de Bienes</h3>

        <h4 class="subsubtitulo-seccion">2.b.1. Lugar de entrega</h4>
        <div class="cuerpo-texto">
            <p class="texto">
                El Usuario deberá entregar, por sí o a través de un tercero, los Bienes objeto del Servicio Paq.Ar Full en
                la ubicación que Correo Argentino le indique (el “Centro de Almacenamiento”) o podrá elegir el pick up en un
                solo domicilio de retiro.<br>

                El pick up estará sujeto a costos, que serán informados al Usuario al momento del agendamiento del mismo.
            </p>
        </div>

        <h4 class="subsubtitulo-seccion">2.b.2. Limitación de uso del Centro de Almacenamiento</h4>
        <div class="cuerpo-texto">
            <p class="texto">
                El Usuario no podrá utilizar el domicilio del Centro de Almacenamiento a efectos de recibir ningún tipo de
                correspondencia o paquetería ajenos al Servicio Paq.ArFull. El Usuario no tendrá acceso al Centro de
                Almacenamiento por lo que tampoco podrá utilizarlo para realizar tareas sobre sus Bienes (Ej.: etiquetado,
                armado de kits, separación, embalaje).<br>

                El Usuario reconoce y acepta que el Servicio Paq.Ar Full en el Centro de Almacenamiento de Correo Argentino
                no implica el servicio de locación de espacios, depósito o cualquier otra figura similar o análoga. Por el
                contrario, al tratarse de un espacio limitado, los Bienes se resguardan temporalmente para su pronta venta
                en el Sitio. Por ello, el Usuario declara conocer y aceptar que, si los Bienes permanecen en su stock
                disponible para la venta sin que ello ocurra durante el plazo establecido en la sección 2.d.6, deberá
                retirarlos de este lugar antes de cumplido dicho plazo conforme lo dispuesto en la sección 2.d.5, o el
                Correo Argentino podrá proceder a aplicar los cargos por almacenamiento prolongado que se indica en el
                presente documento.
            </p>
        </div>

        <h4 class="subsubtitulo-seccion">2.b.3. Bienes elegibles para el Servicio Paq.Ar Full</h4>
        <div class="cuerpo-texto">
            <p class="texto">
                Correo Argentino sólo recibirá los Bienes (i) respecto de los que el usuario haya solicitado el Servicio de
                Paq.Ar Full, (ii) en las cantidades en las que Correo Argentino haya confirmado previamente la
                disponibilidad de espacio, (iii) que sean entregados en el día y horario acordados con Correo Argentino,
                (iv) siempre que dichos Bienes cumplan con todos los requisitos previstos en el presente documento, en los
                Términos y Condiciones MiCorreo y en todas las demás políticas y principios incorporados a los mismos por
                referencia,
            </p>
        </div>

        <h3 class="subtitulo-seccion">
            2.c. Requisitos para la recepción de Bienes en el Centro de Almacenamiento.
        </h3>
        <h4 class="subsubtitulo-seccion">
            2.c.1. Requisitos sobre los Bienes:
        </h4>
        <div class="cuerpo-texto">
            <p class="texto">
                1. Ser Bienes cuya comercialización y almacenaje no esté prohibida por las leyes aplicables y/o por los
                Términos y Condiciones MiCorreo. (Artículos Prohibidos y Restringidos) y/o cualquier otro elemento que ponga
                en peligro la seguridad de los bienes del Correo Argentino, de las personas y de los envíos postales en
                general.<br>

                2. Ser auténticos y no infringir ningún derecho de propiedad intelectual.<br>

                3. Cumplir con todos los requisitos para su comercialización, contando con cualquier permiso o autorización
                que resultara necesaria.<br>

                4. No precisar ninguna condición especial para su resguardo.<br>

                5. Cumplir con las dimensiones, peso y cantidades máximas indicadas por Correo Argentino.<br>

                6. Ser bienes de propiedad del usuario y sobre los que dicho usuario tiene pleno derecho de disposición.
                <br>
                7. Estar en perfectas condiciones (incluyendo sin limitación, no haber sufrido ningún tipo de daño) y
                encontrarse aptos para su almacenamiento seguro y comercialización (incluyendo sin limitación, no estar
                vencido ni contaminado con plagas u hongos, entre otros), a criterio de Correo Argentino.<br>

                8. Estar debidamente embalados con su caja o envoltorio propio original y en condiciones de protección
                adecuadas para su transporte hacia el Centro de Almacenamiento. Se hace la salvedad que, si el Bien no
                cuenta con embalaje propio original, el mismo se introducirá igual en la bolsa de mensajería del Correo
                Argentino según se indica en la sección 2.d.2.<br>

                9. Todos los Bienes que contengan identificación con numero de serie impreso, Correo no realizará ninguna
                acción sobre los mismos. En caso de no contener dicha identificación se generará y se le adicionará a cada
                bien.<br>
                Correo Argentino no tendrá acceso sobre el contenido de los Bienes y por lo tanto no se hará responsable del
                contenido, naturaleza, y originalidad de la mercadería enviada por el Usuario a su Centro de Almacenamiento.
            </p>
        </div>

        <h4 class="subsubtitulo-seccion">2.c.2. Detección de Bienes Prohibidos y Restringidos</h3>
            <div class="cuerpo-texto">
                <p class="texto">
                    Correo Argentino en ningún momento será responsable ante cualquier autoridad o frente a cualquier
                    tercero por el envío de Bienes por parte del Usuario que estén prohibidos conforme a la ley, el presente
                    documento, los Términos y Condiciones MiCorreo y todas las demás políticas y principios incorporados a
                    los mismos por referencia. Tampoco será responsable Correo Argentino por el envío de Bienes por parte
                    del Usuario respecto de los cuales Correo Argentino ha expresado al Usuario que no prestará los
                    Servicios.<br>

                    En el caso de que, en el Centro de Almacenamiento, en cualquier momento, sea detectado un paquete que
                    represente un peligro para la prestación del Servicio Paq.Ar Full o que de alguna manera pudiera
                    comprometer a Correo Argentino, a juicio de Correo Argentino, y sin que dicha decisión pueda ser
                    cuestionada por el Usuario, dicho paquete no será entregado al destinatario. Correo Argentino podrá
                    entregar el paquete afectado a la autoridad competente o destruirlo, sin responsabilidad alguna para
                    Correo Argentino frente al usuario o cualquier tercero de buena fe. Todo ello sin necesidad de
                    comunicación, orden, o cualquier tipo de autorización, previa del Usuario, ni consentimiento expreso de
                    este último.<br>

                    Sin perjuicio de ello, el Usuario queda obligado al cumplimiento del pago del Servicio Paq.Ar Full que
                    haya utilizado.<br>

                    Ante cualquier averiguación, inspección y/o investigación por parte de la autoridad, el Usuario y/o
                    cualquier otra persona con interés legítimo deberá proporcionar toda la información, cooperación y apoyo
                    que las autoridades competentes soliciten.
                </p>
            </div>

            <h3 class="subtitulo-seccion">2.d. Tareas comprendidas en el Servicio Paq.Ar Full</h3>

            <h4 class="subsubtitulo-seccion">2.d.1. Recepción y resguardo temporal del Bien</h4>
            <div class="cuerpo-texto">
                <p class="texto">
                    Correo Argentino recibirá y resguardará temporalmente el Bien desde el momento de su entrega por parte
                    del Usuario o un tercero designado por este hasta el momento de la entrega del Bien al destinatario.<br>

                    Asimismo, la recepción podría verse afectada por dificultades de procesamiento debidas, por ejemplo, a
                    falta de etiquetado o etiqueta en mal estado que complique su lectura, diferencias entre Bienes
                    declarados y recibidos, entre otros. Esto podría causar demoras en la finalización del proceso de
                    recepción y guardado, repercutiendo en demoras en la disponibilidad del Bien para ser enviado.<br>

                    En caso de que Correo Argentino detecte que un Bien está dañado, que posee faltantes de algún tipo y/o
                    incumple con los requisitos previstos en la sección 2.c.1, no avanzará con el proceso de recepción del
                    mismo.<br>

                    En caso de que Correo Argentino detecte diferencias de volumetrías o pesos, entre lo declarado por el
                    Usuario y lo recibido en planta, Correo Argentino tendrá la potestad de modificarlo en la plataforma en
                    el momento de realizar el ingreso a stock. El Usuario podrá visualizarlo en la plataforma.
                </p>
            </div>

            <h4 class="subsubtitulo-seccion">2.d.2. Embalaje secundario (exterior)</h4>
            <div class="cuerpo-texto">
                <p class="texto">
                    Correo Argentino introducirá el Bien con el embalaje propio original, en una bolsa de mensajería del
                    Correo Argentino. Se hace la salvedad que el Bien se introducirá en la bolsa de mensajería del Correo
                    Argentino, aunque no cuente con el embalaje propio original.<br>

                    Sin perjuicio de ello, el usuario es responsable de que el embalaje propio del Bien sea adecuado y
                    suficiente para proteger al mismo en el proceso de manipulación y transporte de dicho Bien, y reconoce y
                    acepta que cualquier daño o perjuicio relacionado con un incumplimiento a esta obligación lo hace
                    responsable en forma exclusiva frente a Correo Argentino y frente a cualquier tercero, debiendo mantener
                    indemne a Correo Argentino de cualquier reclamo y/o daño que pueda sufrir en relación a un embalaje
                    propio no adecuado o insuficiente del Bien.<br>

                    En consecuencia, el Usuario reconoce y acuerda que el embalaje que el Correo Argentino adicione en todos
                    los casos es para una mejor presentación del bien y que únicamente no se utilizarán bolsas de mensajería
                    del Correo Argentino para aquellos envíos que excedieran el tamaño de estas.<br>

                    Cabe destacar que Correo Argentino cuenta con 3 medidas de bolsas (a-20x32 cm; b-30x45 cm; c-43x54cm) y
                    en caso de que el Bien, por sus medidas, no pueda introducirse en las mismas, se enviará con el
                    packaging original del mismo.
                </p>
            </div>
            <h4 class="subsubtitulo-seccion">2.d.3. Procesamiento de órdenes: pick & pack, y preparación de pedidos</h4>

            <div class="cuerpo-texto">
                <p class="texto">
                    Correo Argentino procesará las órdenes que reciba de los Bienes que se hayan vendido a través del Sitio
                    Web de los Usuarios. <strong>La distribución de los Bienes de acuerdo con el SLA que se detalla en la
                        sección 2.d.8. En el armado, si los pedidos ingresan hasta las 15:00 hs, se considera el día D ese
                        mismo día. Si en cambio, ingresa luego a las 15.00 hs el día D se considera el día hábil
                        posterior.</strong> A esos efectos tomará el Bien del lugar donde estuviera dentro del Centro de
                    Almacenamiento y lo preparará para su despacho con las limitaciones mencionadas en el punto 2.d.2.
                <h4 class="subsubtitulo-seccion">2.d.4. Elaboración y colocación de una etiqueta/rótulo para el envío</h4>
                <div class="cuerpo-texto">
                    <p class="texto">
                        Correo Argentino elaborará y colocará en el embalaje exterior del Bien la etiqueta/rótulo que
                        corresponda para el envío del mismo a su destino final, de acuerdo a la información que reciba de la
                        venta ocurrida. Al efecto, Correo Argentino se limitará a replicar de forma automática y sin
                        intervención ni modificación alguna, en dicha etiqueta la información (identificación, domicilios,
                        etc.) que los mismos usuarios y destinatarios hayan indicado previamente (sólo a modo de ejemplo, al
                        efectuar la operación de compraventa en cuestión, en la sección de Datos Personales de su cuenta,
                        etc.).
                    </p>
                </div>

                <h4 class="subsubtitulo-seccion">2.d.5. Retiro o disposición de los Bienes</h4>
                <div class="cuerpo-texto">
                    <p class="texto">
                        <br>
                        <u>(a) Solicitud de retiro de los Bienes</u><br><br> El retiro de los Bienes podrá ser solicitado
                        por el
                        Usuario.<br>
                        El retiro de cada Bien estará sujeto a costos, que serán informados al Usuario al momento del
                        agendamiento del retiro.<br><br>
                        <u>(b) Procedimiento de retiro de los Bienes</u><br><br> Para poder recibir sus Bienes, el Usuario
                        deberá solicitarlo a través del sistema que Correo Argentino habilite al efecto. Una vez recibida la
                        solicitud, Correo Argentino agendará fecha y horario en que se el Usuario deba retirarlos.<br>
                        <br><u>(c) Renuncia a los Bienes por decisión del Usuario</u><br><br> El Usuario podrá optar por
                        informar a
                        Correo Argentino que no retirará los Bienes y autorizar expresamente a Correo Argentino a su libre
                        disposición trasmitiéndole todos los derechos sobre los mismos. Correo Argentino podrá, a su
                        discreción, disponer de ellos procediendo a su venta, donación, destrucción o reciclaje; todo ello
                        sin responsabilidad para Correo Argentino. Adicionalmente, cuando un Bien se encuentre en estado de
                        “no apto”, “no identificable”, “dañado al ingreso”, “no disponible para la venta” o similar, por un
                        plazo mayor a 20 (veinte) días corridos sin que el Usuario genere una solicitud de retiro, Correo
                        Argentino considerará que el usuario no desea retirarlo y procederá a su disposición de acuerdo con
                        la normativa aplicable. Este proceso no será reversible y podrá estar sujeto a costos que serán
                        informados al Usuari<br>
                        <br><u>(d) Disposición de Bienes no retirados y sin posibilidad de entrega</u><br><br>
                        Luego de que el Correo Argentino intentara sin éxito entregar el retiro de los Bienes en el
                        domicilio del Usuario sin que este se contactará con Correo Argentino para coordinar un nuevo
                        intento de entrega dentro del plazo indicado al efecto, o venciera el plazo máximo señalado por
                        Correo Argentino en la sección 2.b.2 para que el Usuario retire los Bienes del Centro de
                        Almacenamiento; Correo Argentino procederá a la disposición de los Bienes de acuerdo con la
                        normativa aplicable.<br>
                        <br><u>(e) Reclamos del Usuario por retiro de Bienes</u><br><br>
                        Una vez recibidos los Bienes por el Usuario, aquel tendrá un plazo de 1 (un) día hábil desde que los
                        Bienes se encontrasen en su posesión para notificar a Correo Argentino de cualquier problema, daño,
                        desperfecto, deficiencia o diferencia cuantitativa o cualitativa en los Bienes recibidos a través
                        del sector reclamos dentro de MICorreo, y debiendo proporcionar toda aquella documentación
                        (incluyendo fotos y/o videos) que sirva como evidencia de su reclamo a fin de que Correo Argentino
                        pueda analizarla e informarle si procede, o no, su reclamo. Pasado dicho plazo, se entenderá que el
                        usuario recibió la totalidad de los Bienes retirados de conformidad.<br>
                    </p>
                </div>

                <h4 class="subsubtitulo-seccion">2.d.6. Cargos por almacenamiento prolongado</h4>
                <div class="cuerpo-texto">
                    <p class="texto">
                        Correo Argentino podrá aplicar cargos adicionales mensuales al Usuario en caso que el Bien haya
                        permanecido en el Centro de Almacenamiento por más de 90 (noventa) días corridos desde su recepción.
                    </p>
                </div>

                <h4 class="subsubtitulo-seccion">2.d.7. Cargos por evento</h4>
                <div class="cuerpo-texto">
                    <p class="texto">
                        Correo Argentino podrá aplicar al Usuario ciertos cargos adicionales por: (i) no presentarse a
                        ingresar sus Bienes del Centro de Almacenamiento en la fecha y hora agendadas; (ii) cancelar un
                        agendamiento de ingreso de sus Bienes sin la antelación razonable que Correo Argentino determine; y
                        (iii) diferencias cuantitativas y/o cualitativas entre los Bienes que el Usuario declaró incluidos
                        en un agendamiento de ingreso al Centro de Almacenamiento y los Bienes efectivamente recibidos en el
                        Centro de Almacenamiento por Correo Argentino
                    </p>
                </div>

                <h4 class="subsubtitulo-seccion">2.d.8. SLA (Acuerdo de Nivel de Servicio)</h4>
                <div class="cuerpo-texto">
                    <p class="texto">
                        SLA Distribución<br><br>


                        Se utilizan los mismos std del servicio de distribución de Paq.ar, dependiendo del servicio
                        seleccionado, sea Next Day para Zona 1, Clásico o Expreso para Zona 2, 3 o 4.
                        https://micorreo.correoargentino.com.ar/MiCorreo/public/infopaqarpymes (en SLA distribución)<br>


                        SLA Armado<br><br>


                        Descripto en el punto 2.d.3<br><br>


                        Donde el día D es el día de armado
                    </p>
                </div>

                <h2 class="titulo-seccion">3. Precio</h2>
                <div class="cuerpo-texto">
                    <p class="texto">
                        Los precios del Servicio Paq.Ar Full, incluyendo sin limitación los cargos adicionales por
                        almacenamiento prolongado que se indican en la sección 2.d.6 y los cargos adicionales por evento
                        detallados en la sección 2.d.7, serán notificados en el momento de realizar el pedido.<br>

                        Los precios podrán ser modificados por el Correo Argentino en cualquier momento.
                    </p>
                </div>

                <h2 class="titulo-seccion">4. Plazo de vigencia - Aceptación y Cumplimiento de los Términos y Condiciones
                </h2>
                <div class="cuerpo-texto">
                    <p class="texto">
                        La utilización del Servicio Paq.Ar Full implica la aceptación y cumplimiento del presente documento,
                        los Términos y Condiciones MiCorreo y todas las demás políticas y principios incorporados a los
                        mismos por referencia, sin plazo definido y hasta su terminación conforme se establece a
                        continuación.
                    </p>
                </div>

                <h2 class="titulo-seccion">5. Terminación</h2>
                <div class="cuerpo-texto">
                    <p class="texto">
                        Correo Argentino y el Usuario podrán en cualquier oportunidad dar por terminado el Servicio Paq.Ar
                        Full sin expresión de causa alguna, lo que implicará la devolución de los Bienes al Usuario, pero no
                        suspenderá el cumplimiento de todas las órdenes en curso, debiendo las partes cumplir con sus
                        obligaciones pendientes al momento de la terminación. Para dar por terminado el Servicio es
                        necesario que el Usuario no tenga deudas con Correo Argentino o con ningún tercero relacionado a
                        Correo Argentino.<br>

                        Para eso, (i) el Usuario deberá notificar su deseo de terminar la relación contractual y de retirar
                        la totalidad de sus Bienes del Centro de Almacenamiento mediante un reclamo formal desde su cuenta
                        de Correo Argentino, a través de la plataforma MiCorreo.<br>

                        La cancelación de la cuenta del usuario en la plataforma MiCorreo significará dar por terminado el
                        Servicio Paq.Ar Full. Por eso, para cancelar su cuenta, deberá retirar previamente todo su stock del
                        Centro de Almacenamiento. Si el Usuario cancela su cuenta sin retirar el stock, Correo Argentino
                        procederá a la disposición de los Bienes de conformidad con la sección 2.d.5 e) del presente
                        documento. El Usuario reconoce y acepta que deberá pagar el precio del Servicio Paq.Ar y los cargos
                        que correspondan hasta el día de efectivo retiro o disposición de los Bienes o de la cancelación de
                        su cuenta.<br>

                        Asimismo, Correo Argentino podrá, en caso de incumplimiento del Usuario sobre el presente documento,
                        los Términos y Condiciones MiCorreo y todas las demás políticas y principios incorporados a los
                        mismos por referencia, o a la legislación aplicable, suspender o dar por terminada la prestación del
                        Servicio Paq.Ar Full sin ningún tipo de aviso previo y sin responsabilidad alguna para Correo
                        Argentino frente al Usuario por dicha terminación, reservándose Correo Argentino el derecho de
                        reclamar los daños y perjuicios que tal incumplimiento le haya causado.
                    </p>
                </div>

                <h2 class="titulo-seccion">6. Responsabilidad</h2>
                <div class="cuerpo-texto">
                    <p class="texto">
                        El Usuario es el único y exclusivo responsable de los Bienes, y asimismo garantiza la propiedad,
                        legitimación para vender, la veracidad, exactitud, y autenticidad de la información y documentación
                        que brinde a cualquier interesado sobre los mismos. En ese sentido, el Usuario asegura y garantiza
                        que los Bienes cumplen con todo lo previsto en el presente documento, en los Términos y Condiciones
                        MiCorreo y demás políticas y principios incorporados a los mismos, y se obliga a mantener a Correo
                        Argentino, sus sociedades relacionadas, y sus respectivos funcionarios, empleados, accionistas y
                        agentes, así como a otras Personas usuarias, indemnes y a salvo de y contra toda y cualquier
                        reclamación (administrativa, judicial u otra) de cualquier tercero (incluyendo, sin limitación, a
                        cualquier acción, pérdida, daño o responsabilidad de terceros que surja conforme a cualquier ley,
                        decreto, resolución, disposición ya fuera nacional, local u otra y gastos, incluyendo, sin limitar
                        honorarios y costos razonables de abogados), que surjan de o en relación con cualquier acto u
                        omisión del Usuario (o cualquier persona o entidad que actúe en nombre del usuario) en relación al
                        Servicio Paq.Ar.

                        Asimismo, el Usuario asume a su cargo los gastos, erogaciones o costos extraordinarios que deba
                        afrontar Correo Argentino en virtud de condiciones propias de los Bienes o propias del uso del
                        Servicio Paq.Ar Full.<br>

                        El Usuario reconoce y acepta que Correo Argentino no será responsable por daños, merma y deterioro
                        que sufran los Bienes por defecto o vicio propio de dichos Bienes, y que el único responsable por
                        los daños causados a Correo Argentino o a sus bienes por dichos defectos o vicios propios de los
                        Bienes será el Usuario.
                        <br>
                        Correo Argentino sólo será responsable de los faltantes o daños a los Bienes comprobados por Correo
                        Argentino y ocasionados exclusivamente en el período que comienza luego de la recepción de los
                        Bienes por parte de Correo Argentino en el Centro de Almacenamiento y finaliza con la entrega de
                        dichos Bienes a los destinatarios o la entrega al Usuario o a la persona designada por este, para su
                        recepción o retiro o la disposición de acuerdo a lo establecido en el presente documento , siempre
                        que el faltante y/o el daño sean directa y exclusivamente imputables a Correo Argentino y no sean
                        consecuencia de un caso fortuito o fuerza mayor o de un incumplimiento del Usuario y/o un tercero
                        por quien Correo Argentino no está obligado a responder

                    </p>
                </div>

                <h2 class="titulo-seccion">7. Autorización</h2>
                <div class="cuerpo-texto">
                    <p class="texto">
                        El Usuario autoriza a Correo Argentino a retener y debitar de su cuenta de la plataforma “MiCorreo”
                        los fondos existentes y/o futuros para atender al pago del precio del Servicio Paq.Ar Full más los
                        impuestos que lo graven, así como para recuperar gastos, multas, erogaciones, costos o cualquier
                        otra suma adeudada a Correo Argentino en virtud de las promesas de indemnidad hechas por el Usuario
                        del Servicio Paq.Ar Full.<br>

                        Correo Argentino podrá, asimismo, ejercer derecho de retención sobre los Bienes del usuario hasta
                        tanto éste salde cualquier deuda por los conceptos indicados en el párrafo precedente.
                    </p>
                </div>


            </div>

            @include('modals_containers', ['fade' => 'fade', 'size' => 'modal-lg'])

@endsection