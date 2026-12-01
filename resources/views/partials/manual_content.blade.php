<div class="container-fluid">
    @include('partials.messages')

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3>Manual del Sistema SCCI</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('manual.pdf') }}" class="btn btn-sm btn-outline-primary" target="_blank"><i class="fas fa-file-pdf me-1"></i> Descargar manual PDF</a>
                <span class="badge bg-primary">Edición 2026 · Uso interno</span>
            </div>
        </div>
        <div class="card-body">
            <p class="lead">Manual operativo completo del Sistema de Control de Contratación e Importaciones (SCCI). Cubre los 15 grupos del menú, sus 60 pantallas, las acciones disponibles, los perfiles de usuario y las tareas de operación.</p>

            <nav class="nav nav-pills flex-wrap gap-2 mb-4">
                <a class="btn btn-sm btn-outline-primary" href="#m1">1. Acceso</a>
                <a class="btn btn-sm btn-outline-primary" href="#m2">2. Interfaz</a>
                <a class="btn btn-sm btn-outline-primary" href="#m3">3. Dashboard</a>
                <a class="btn btn-sm btn-outline-primary" href="#m4">4. Inteligencia</a>
                <a class="btn btn-sm btn-outline-primary" href="#m5">5. Solicitudes</a>
                <a class="btn btn-sm btn-outline-primary" href="#m6">6. Salir al Mercado</a>
                <a class="btn btn-sm btn-outline-primary" href="#m7">7. Contratos</a>
                <a class="btn btn-sm btn-outline-primary" href="#m8">8. Asignaciones</a>
                <a class="btn btn-sm btn-outline-primary" href="#m9">9. Logística</a>
                <a class="btn btn-sm btn-outline-primary" href="#m10">10. Clientes y Proveedores</a>
                <a class="btn btn-sm btn-outline-primary" href="#m11">11. DITEC</a>
                <a class="btn btn-sm btn-outline-primary" href="#m12">12. Finanzas</a>
                <a class="btn btn-sm btn-outline-primary" href="#m13">13. Operaciones</a>
                <a class="btn btn-sm btn-outline-primary" href="#m14">14. Organización</a>
                <a class="btn btn-sm btn-outline-primary" href="#m15">15. Usuarios y seguridad</a>
                <a class="btn btn-sm btn-outline-primary" href="#m16">16. Servicios transversales</a>
                <a class="btn btn-sm btn-outline-primary" href="#m17">17. Operación</a>
                <a class="btn btn-sm btn-outline-primary" href="#m18">18. Galería y video</a>
                <a class="btn btn-sm btn-outline-primary" href="#m19">19. IA y automatización</a>
                <a class="btn btn-sm btn-outline-primary" href="#m20">20. Glosario aduanero</a>
                <a class="btn btn-sm btn-outline-primary" href="#m21">21. Operación avanzada</a>
                <a class="btn btn-sm btn-outline-primary" href="#m22">22. Idiomas y entornos</a>
                <a class="btn btn-sm btn-outline-primary" href="#m23">23. Calidad empresarial</a>
                <a class="btn btn-sm btn-outline-primary" href="#m24">24. Suites empresariales</a>
                <a class="btn btn-sm btn-outline-primary" href="#m25">25. Versión actual</a>
                <a class="btn btn-sm btn-outline-primary" href="#m26">26. Ventaja competitiva</a>
            </nav>

            <h4 id="m1" class="mt-4">1. Acceso y seguridad</h4>
            <div class="row g-2 mb-4">@foreach(['tema_light.jpg','tema_dark.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>En la pantalla de ingreso se escriben el <strong>Usuario</strong> y la <strong>Contraseña</strong>. El sistema bloquea la cuenta durante 15 minutos tras 5 intentos fallidos y exige actualizar la contraseña cada 90 días. La sesión se almacena en Redis. Todas las altas, cambios y borrados de los modelos principales quedan registrados en la bitácora de Auditoría con usuario, IP y fecha.</p>

            <h4 id="m2" class="mt-4">2. Elementos comunes de la interfaz</h4>
            <div class="row g-2 mb-4">@foreach(['dashboard.jpg','tema_light.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <div class="table-responsive"><table class="table table-sm table-striped">
                <thead><tr><th>Elemento</th><th>Función</th></tr></thead><tbody>
                    <tr><td>Menú lateral</td><td>Agrupa los 15 módulos. Los submenús se despliegan y resaltan la página activa.</td></tr>
                    <tr><td>Buscador global</td><td>Busca en solicitudes, contratos, proveedores y clientes desde cualquier pantalla.</td></tr>
                    <tr><td>Campana</td><td>Notificaciones no leídas; permite marcar una o todas como leídas.</td></tr>
                    <tr><td>Selector de tema</td><td>Alterna modo claro/oscuro y recuerda la preferencia.</td></tr>
                    <tr><td>Búsqueda local</td><td>Cada listado filtra por sus campos principales; “Limpiar” restablece.</td></tr>
                    <tr><td>Selección</td><td>Casilla por fila, “Seleccionar todo”, “Limpiar selección” y contador.</td></tr>
                    <tr><td>Exportación</td><td>Excel, PDF e Imprimir, junto con “Seleccionar todo” y “Limpiar selección”, se encuentran en la cabecera de la tarjeta de todas las vistas, de forma homogénea, y respetan la selección y los filtros vigentes.</td></tr>
                    <tr><td>Paginación</td><td>Primera, anterior, página actual, siguiente y última; muestra “Mostrando X–Y de Z”.</td></tr>
                </tbody></table></div>

            <h4 id="m3" class="mt-4">3. Dashboard</h4>
            <div class="row g-2 mb-4">@foreach(['dashboard.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Pantalla de inicio con 11 indicadores: Solicitudes, Contratos, Proveedores, Usuarios, Asignaciones, Logística, DITEC, Clientes, Finanzas, Operaciones y Vencimientos CC (30 días). Incluye el gráfico “Resumen General del Sistema” con el detalle de registros por módulo, actualizable con el botón “Actualizar”. Cada tarjeta enlaza con su listado.</p>

            <h4 id="m4" class="mt-4">4. Inteligencia Comercial</h4>
            <div class="row g-2 mb-4">@foreach(['intelligence.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Consulta KPIs calculados sobre los datos reales: porcentaje de indicadores generados, decisiones soportadas, precisión de pronósticos y registros recientes. La <strong>visión integral</strong> incorpora totales de solicitudes, contratos, B/L y contenedores, tasa de aprobación, valor total de contratos y ticket promedio; gráficos de solicitudes por estado, contenedores por estado y B/L por mes; y rankings de clientes por solicitudes y proveedores por contratos. Servicios disponibles: pronóstico de demanda (<code>demandForecast</code>), pronóstico de precios (<code>priceForecast</code>), matriz cross-selling (<code>crossSell</code>), tendencias (<code>trends</code>), visión integral (<code>overview</code>) y actualización de caché (<code>refresh</code>). Los resultados se cachean 10 minutos.</p>

            <h4 id="m5" class="mt-4">5. Solicitudes</h4>
            <div class="row g-2 mb-4">@foreach(['solicitudes.jpg','descripcion_solicitud.jpg','asigporsolic.jpg','solicitudes_proveedores.jpg','nomencladores_classifications.jpg','nomencladores_operation_types.jpg','nomencladores_financing_sources.jpg','nomencladores_credit_lines.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>Pantalla</th><th>Qué hace</th></tr></thead><tbody>
                <tr><td>Lista de Solicitudes</td><td>Alta y edición de solicitudes con número correlativo automático, fecha, descripción, especialista, centro de balance, cliente, OSDE, destino, clasificación, tipo de operación, línea de crédito y fuente de financiamiento. Búsqueda por número, correo, descripción y observaciones. Filtros por cliente, tipo de cliente y fechas. Exporta Excel/PDF e imprime. Gestiona estados (borrador, en revisión, aprobada, contratada, cancelada, cerrada) con transiciones válidas y notificación a administradores.</td></tr>
                <tr><td>Descripción Solicitudes</td><td>Detalle de productos de cada solicitud: producto, UM, cantidad y precios. Permite agregar, editar y eliminar líneas.</td></tr>
                <tr><td>Asignaciones por Solicitud</td><td>Registro de asignaciones por solicitud: año financiero y montos MCUC; selección múltiple y exportación.</td></tr>
                <tr><td>Proveedores por Solicitud</td><td>Ofertas presentadas por proveedor: respuesta, selección, fecha de oferta, DITEC y contrato asociado.</td></tr>
                <tr><td>Clasificaciones</td><td>Nomenclador de clasificaciones usado en solicitudes.</td></tr>
                <tr><td>Tipos de Operación</td><td>Catálogo de tipos de operación comercial.</td></tr>
                <tr><td>Fuentes Financiamiento</td><td>Catálogo de fuentes de financiamiento.</td></tr>
                <tr><td>Líneas de Crédito</td><td>Catálogo de líneas de crédito.</td></tr>
            </tbody></table></div>

            <h4 id="m6" class="mt-4">6. Salir al Mercado</h4>
            <div class="row g-2 mb-4">@foreach(['proveedor_salir_mercado.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Registro de proveedores que salen al mercado por solicitud: usuario, número de solicitud, año, tipo de producto, proveedor y momento. Búsqueda de tipo de producto y carga dinámica de proveedores por tipo (<code>searchTipoProducto</code>, <code>getProveedoresByTipo</code>). Permite imprimir, exportar y generar reportes; sus datos alimentan Inteligencia Comercial.</p>

            <h4 id="m7" class="mt-4">7. Contratos</h4>
            <div class="row g-2 mb-4">@foreach(['contratos.jpg','descripcion_contrato.jpg','contratos_suministro.jpg','datos_soe.jpg','datos_cc.jpg','datos_ctto_suministro.jpg','ctto_cvi_ctto_sum.jpg','sol_ctto.jpg','nomencladores_tipo_ctto_cubano.jpg','nomencladores_momento_soe.jpg','nomencladores_momento_cc.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>Pantalla</th><th>Qué hace</th></tr></thead><tbody>
                <tr><td>Lista de Contratos</td><td>Contratos con número, proveedor, moneda, forma de pago, valor en moneda del proveedor y CUC, conclusión y cancelación. Búsqueda por número, forma de pago y observaciones.</td></tr>
                <tr><td>Descripción Contratos</td><td>Líneas de producto del contrato con UM, cantidad y precios.</td></tr>
                <tr><td>Contratos Suministro</td><td>Contratos de suministro y su relación con el contrato principal.</td></tr>
                <tr><td>Datos SOE</td><td>Información del sistema de operaciones de exportación.</td></tr>
                <tr><td>Datos CC</td><td>Datos de la cuenta corriente asociada.</td></tr>
                <tr><td>Datos Ctto Suministro</td><td>Detalle adicional de contratos de suministro.</td></tr>
                <tr><td>CVI vs Ctto Sum</td><td>Comparativa entre el valor del contrato y el suministro.</td></tr>
                <tr><td>Solicitud-Contrato</td><td>Vinculación entre solicitudes y contratos.</td></tr>
                <tr><td>Tipos Contrato Cubano</td><td>Catálogo de tipos de contrato cubano.</td></tr>
                <tr><td>Momentos SOE</td><td>Catálogo de momentos del SOE.</td></tr>
                <tr><td>Momentos CC</td><td>Catálogo de momentos de la cuenta corriente.</td></tr>
            </tbody></table></div>

            <h4 id="m8" class="mt-4">8. Asignaciones</h4>
            <div class="row g-2 mb-4">@foreach(['asignaciones.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Consulta centralizada de las asignaciones por especialista y solicitud. Muestra el detalle de cada asignación, permite filtrar y exportar a Excel y PDF e imprimir.</p>

            <h4 id="m9" class="mt-4">9. Logística / Aduana</h4>
            <div class="row g-2 mb-4">@foreach(['logistica_dashboard.jpg','logistica_contenedores.jpg','logistica_bl.jpg','logistica_navieras.jpg','logistica_puertos.jpg','logistica_reportes_generales.jpg','logistica_calendario.jpg','logistica_parte_diario.jpg','logistica_reportes.jpg','logistica_documentos.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Módulo incorporado desde la app de Aduana. Sus tablas se almacenan con prefijo <code>aduana_</code> en la misma base de datos y usan el remitente <code>aduana@imeco.cu</code>. Los catálogos de clientes, proveedores, países y productos están unificados con los nomencladores del sistema (módulo <strong>Clientes y Proveedores</strong> y <strong>Organización</strong>), de modo que se gestionan en un único lugar y Logística solo los consume.</p>
            <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>Pantalla</th><th>Qué hace</th></tr></thead><tbody>
                <tr><td>Dashboard</td><td>Indicadores de contenedores por estado, tránsito, descarga, habilitación, B/L totales y pendientes, canal rojo y arribos del mes; gráficos de estados y arribos mensuales.</td></tr>
                <tr><td>Contenedores</td><td>Registro de contenedores con número, tipo, estado, canal, cubicaje, peso, C/C, B/L asociado, áreas y fechas de arribo, recepción de documentos, entrega, extracción y devolución de vacío.</td></tr>
                <tr><td>Bills of Lading</td><td>Registro de B/L con desplegables de mes de reporte (enero a diciembre, más los valores históricos), navieras, puertos de carga/descarga, países, clientes, proveedores, productos, especialistas, programas y monedas. Los desplegables de clientes, proveedores, países y productos toman sus datos de los nomencladores del módulo <strong>Clientes y Proveedores</strong>; si se escribe un nombre nuevo, se da de alta automáticamente en ese nomenclador. Los B/L existentes fueron remapeados a esos catálogos.</td></tr>
                <tr><td>Navieras / Puertos de Carga</td><td>Catálogos propios de Logística usados por los formularios de B/L y contenedores; altas, edición, búsqueda, exportación e impresión. Los catálogos de clientes, proveedores, países y productos se gestionan en el módulo <strong>Clientes y Proveedores</strong> (Lista Proveedores, Países, Tipos de Producto y Clientes de Organización).</td></tr>
                <tr><td>Reportes Generales</td><td>Filtros por mes, año, estado, especialista y programa; tarjetas de totales, en aduana, canal rojo y valor factura; exportación Excel y PDF.</td></tr>
                <tr><td>Calendario de Arribos</td><td>Listado de contenedores con fecha de arribo, búsqueda y paginación.</td></tr>
                <tr><td>Parte Diario</td><td>Estadísticas de arribos, selección de contenedores, descarga de PDF y envío por correo con adjunto.</td></tr>
                <tr><td>Reportes CSV</td><td>Carga de CSV, estadísticas por organismo/naviera/provincia/rango de días, alertas por antigüedad, filtro por empresa, exportación CSV/PDF e historial.</td></tr>
                <tr><td>Documentos</td><td>Subida, descarga y borrado de archivos de logística.</td></tr>
                <tr><td>Alertas CSV</td><td>Avisos de contenedores críticos (más de 90 días) y antiguos (más de 2 años); marcar leída o todas.</td></tr>
            </tbody></table></div>

            <h4 id="m10" class="mt-4">10. Clientes y Proveedores</h4>
            <div class="row g-2 mb-4">@foreach(['proveedores.jpg','datos_bancos_proveedores.jpg','datos_personal_extranjero.jpg','datos_personal_cubano.jpg','proveedor_marcas.jpg','clientes_estatales.jpg','clientes_fgne.jpg','proveedor_emp_imp.jpg','documentos_proveedor.jpg','proveedor_ditec.jpg','tipo_producto_proveedor.jpg','paises_proveedor.jpg','nomencladores_tipo_proveedor.jpg','nomencladores_paises.jpg','nomencladores_bancos.jpg','nomencladores_currencies.jpg','nomencladores_documents.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>Pantalla</th><th>Qué hace</th></tr></thead><tbody>
                <tr><td>Lista Proveedores</td><td>Nomenclador de proveedores con datos generales, vigencia de CC, actividad y búsqueda.</td></tr>
                <tr><td>Datos Bancarios</td><td>Cuentas bancarias de cada proveedor.</td></tr>
                <tr><td>Personal Extranjero / Cubano</td><td>Datos del personal vinculado a proveedores.</td></tr>
                <tr><td>Marcas</td><td>Marcas representadas por los proveedores.</td></tr>
                <tr><td>Clientes Estatales / FGNE</td><td>Registros de clientes estatales y del Fondo de Garantía; búsqueda por nombre, REEUP/NIT y códigos.</td></tr>
                <tr><td>Empresas Importadoras</td><td>Catálogo de importadoras.</td></tr>
                <tr><td>Documentos Proveedores</td><td>Documentos exigidos a cada proveedor, con control de caducidad.</td></tr>
                <tr><td>Proveedor vs DITEC</td><td>Relación entre proveedores y dictámenes DITEC.</td></tr>
                <tr><td>Tipo Producto vs Proveedor</td><td>Productos que comercializa cada proveedor.</td></tr>
                <tr><td>Países vs Proveedores</td><td>Países de origen por proveedor.</td></tr>
                <tr><td>Tipos de Proveedor / Países / Bancos / Monedas / Documentos</td><td>Nomencladores auxiliares utilizados por los formularios del sistema.</td></tr>
            </tbody></table></div>

            <h4 id="m11" class="mt-4">11. DITEC</h4>
            <div class="row g-2 mb-4">@foreach(['ditec.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Registro de solicitudes y dictámenes de la Dirección de Tecnología e Información: número, fechas, resultado y observaciones. Búsqueda, alta, edición, borrado, exportación e impresión.</p>

            <h4 id="m12" class="mt-4">12. Finanzas</h4>
            <div class="row g-2 mb-4">@foreach(['pagos.jpg','nomencladores_balance_centers.jpg','nomencladores_capacities.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p><strong>Pagos Cliente</strong>: registro de pagos por cliente con montos y fechas. <strong>Centros de Balance</strong>: catálogo de centros utilizado en solicitudes. <strong>Capacidades</strong>: catálogo de capacidades financieras. Todos permiten filtrar, exportar e imprimir.</p>

            <h4 id="m13" class="mt-4">13. Operaciones</h4>
            <div class="row g-2 mb-4">@foreach(['operaciones.jpg','nomencladores_tipo_producto_general.jpg','nomencladores_tipo_producto.jpg','nomencladores_tipo_respuesta.jpg','nomencladores_actualizar.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p><strong>Operaciones</strong> (salidas al mercado y su seguimiento), <strong>Tipos de Producto General</strong>, <strong>Tipos de Producto</strong>, <strong>Tipos de Respuesta</strong> y <strong>Tipos Actualización</strong>: catálogos y registros que soportan las operaciones comerciales. Cada pantalla permite alta, edición, borrado múltiple, búsqueda, exportación e impresión.</p>

            <h4 id="m14" class="mt-4">14. Organización</h4>
            <div class="row g-2 mb-4">@foreach(['nomencladores_clientes.jpg','nomencladores_specialists.jpg','nomencladores_user_types.jpg','nomencladores_osde.jpg','nomencladores_areas.jpg','nomencladores_ministries.jpg','nomencladores_destinations.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p><strong>Clientes</strong>, <strong>Especialistas</strong>, <strong>Tipos de Usuario</strong>, <strong>OSDEs</strong>, <strong>Áreas</strong>, <strong>Ministerios</strong> y <strong>Destinos</strong>: nomencladores estructurales. El área y el tipo de usuario determinan los permisos; el especialista se asocia a solicitudes y al cálculo de notificaciones.</p>

            <h4 id="m15" class="mt-4">15. Usuarios, perfiles y permisos</h4>
            <div class="row g-2 mb-4">@foreach(['usuarios.jpg','usuarios_administrador_permisos.jpg','profile.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>Los usuarios y especialistas tienen un campo <strong>Correo</strong> que determina el destinatario de las notificaciones y avisos (por ejemplo, el parte diario o los contenedores retrasados).</p>
            <p>Desde el listado de Usuarios, el administrador puede abrir <strong>Permisos</strong> y marcar el acceso a cada menú y submenú. Los cambios ocultan las opciones del sidebar y bloquean la ruta directa con un error 403 para ese usuario.</p>
            <p><strong>Usuarios</strong>: alta, edición, activación/desactivación y asignación de tipo y área (acceso restringido a Informática). <strong>Mi Perfil</strong>: datos personales y cambio de contraseña. <strong>Tipos de Usuario</strong> (1 administrador, 2 editor, 3 lector) y <strong>Permisos</strong> por área y módulo: el área Informática tiene acceso total; el middleware verifica ver/crear/editar/eliminar.</p>

            <h4 id="m16" class="mt-4">16. Servicios transversales</h4>
            <div class="row g-2 mb-4">@foreach(['auditoria.jpg','documentos.jpg','vencimientos.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>Servicio</th><th>Qué hace</th></tr></thead><tbody>
                <tr><td>Auditoría</td><td>Bitácora de altas, cambios y borrados con filtros por usuario, acción, modelo y fecha.</td></tr>
                <tr><td>Documentos</td><td>Gestión documental general de SCCI con subida, descarga y borrado.</td></tr>
                <tr><td>Vencimientos</td><td>Proveedores cuya vigencia de CC vence en 30 o 90 días o ya está vencida.</td></tr>
                <tr><td>Notificaciones</td><td>Avisos in-app y por correo, por ejemplo al cambiar el estado de una solicitud.</td></tr>
                <tr><td>Búsqueda global</td><td>Resultados agrupados por solicitudes, contratos, proveedores y clientes.</td></tr>
                <tr><td>API REST</td><td>Token Sanctum en <code>POST /api/token</code> y consultas de solicitudes, contratos y proveedores.</td></tr>
                <tr><td>Correo</td><td>Dos cuentas SMTP: <code>aduana@imeco.cu</code> para Logística y <code>scci@imeco.cu</code> para el resto de módulos. Los formularios y notificaciones usan la cuenta correspondiente según el módulo.</td></tr>
            </tbody></table></div>

            <h4 id="m17" class="mt-4">17. Operación y mantenimiento</h4>
            <div class="row g-2 mb-4">@foreach(['manual.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <ul>
                <li><strong>Health check</strong>: <code>/health</code> verifica base de datos, almacenamiento y caché.</li>
                <li><strong>Backups</strong>: diarios a las 02:00 en <code>/var/backups/scci</code>, retención de 7 días.</li>
                <li><strong>Logs</strong>: <code>storage/logs/laravel-AAAA-MM-DD.log</code>, nivel error.</li>
                <li><strong>Cachés</strong>: Redis; ejecutar <code>php artisan optimize</code> tras cambios.</li>
                <li><strong>Importación C2026</strong>: reemplazar <code>storage/app/imports/C2026.xlsx</code> y ejecutar <code>php artisan logistica:import-c2026</code>.</li>
                <li><strong>Notificación de retrasos</strong>: <code>php artisan logistica:notificar-retrasados</code>, cron diario a las 08:00.</li>
                <li><strong>Pruebas</strong>: <code>php artisan test</code>. 44 pruebas y 98 aserciones sobre lógica crítica (importación, deduplicación, permisos por campo, aprobaciones, API, cumplimiento comercial, matching, sourcing, flujos y notificaciones), ejecutadas contra una base de datos de pruebas aislada.</li>
                <li><strong>Colas</strong>: <code>QUEUE_CONNECTION=database</code> y worker systemd <code>scci-queue</code>. La exportación PDF puede encolarse en <code>/logistica/export/{modulo}/pdf-queue</code>.</li>
                <li><strong>API</strong>: el endpoint <code>POST /api/token</code> está limitado a 6 intentos por minuto; los tokens Sanctum expiran a los 30 días.</li>
                <li><strong>Restauración</strong>: <code>/usr/local/bin/scci-restore-test.sh</code> restaura el backup más reciente en una base temporal y valida tablas y registros antes de borrarla.</li>
                <li><strong>Correo</strong>: servidor <code>correo.imeco.cu:587</code> con TLS; cuentas <code>aduana@imeco.cu</code> y <code>scci@imeco.cu</code> configuradas en <code>.env</code> y <code>config/mail.php</code>.</li>
            </ul>

            <h4 id="m18" class="mt-4">18. Video promocional y galer�a completa</h4>
            <p class="small text-muted">Dos videos promocionales completos (ES/EN), con narración profesional, capturas reales, logo, colores SCCI y recorrido lógico de toda la app.</p>
            <div class="card mb-4">
                <div class="card-header"><h5>Video promocional SCCI — Español</h5></div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ asset('videos/SCCI_Promocional_ES.mp4') }}" class="btn btn-primary btn-sm" download><i class="fas fa-download me-1"></i>Descargar video ES</a>
                    </div>
                    <video controls preload="metadata" poster="{{ asset('images/manual/all/dashboard_dark.jpg') }}" style="width:100%;max-height:480px;border-radius:8px;background:#000">
                        <source src="{{ asset('videos/SCCI_Promocional_ES.mp4') }}" type="video/mp4">
                    </video>
                    <p class="text-muted small mt-2 mb-0">Narración: es-MX-JorgeNeural · Crédito: <strong>Yosnan Freyre González</strong></p>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h5>Video promocional SCCI — English</h5></div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="{{ asset('videos/SCCI_Promocional_EN.mp4') }}" class="btn btn-primary btn-sm" download><i class="fas fa-download me-1"></i>Download EN video</a>
                    </div>
                    <video controls preload="metadata" poster="{{ asset('images/manual/all/dashboard_dark.jpg') }}" style="width:100%;max-height:480px;border-radius:8px;background:#000">
                        <source src="{{ asset('videos/SCCI_Promocional_EN.mp4') }}" type="video/mp4">
                    </video>
                    <p class="text-muted small mt-2 mb-0">Narration: en-US-GuyNeural · Credit: <strong>Yosnan Freyre González</strong></p>
                </div>
            </div>

            <h5 class="mt-4">Galer�a de todos los m�dulos</h5>
            <div class="row g-2">
                @foreach([
                    ['Dashboard', 'dashboard.jpg'],
                    ['Inteligencia Comercial', 'intelligence.jpg'],
                    ['Lista de Solicitudes', 'solicitudes.jpg'],
                    ['Descripción Solicitudes', 'descripcion_solicitud.jpg'],
                    ['Asignaciones por Solicitud', 'asigporsolic.jpg'],
                    ['Proveedores por Solicitud', 'solicitudes_proveedores.jpg'],
                    ['Clasificaciones', 'nomencladores_classifications.jpg'],
                    ['Tipos de Operación', 'nomencladores_operation_types.jpg'],
                    ['Fuentes Financiamiento', 'nomencladores_financing_sources.jpg'],
                    ['Líneas de Crédito', 'nomencladores_credit_lines.jpg'],
                    ['Salir al Mercado', 'proveedor_salir_mercado.jpg'],
                    ['Lista de Contratos', 'contratos.jpg'],
                    ['Descripción Contratos', 'descripcion_contrato.jpg'],
                    ['Contratos Suministro', 'contratos_suministro.jpg'],
                    ['Datos SOE', 'datos_soe.jpg'],
                    ['Datos CC', 'datos_cc.jpg'],
                    ['Datos Ctto Suministro', 'datos_ctto_suministro.jpg'],
                    ['CVI vs Ctto Sum', 'ctto_cvi_ctto_sum.jpg'],
                    ['Solicitud-Contrato', 'sol_ctto.jpg'],
                    ['Tipos Contrato Cubano', 'nomencladores_tipo_ctto_cubano.jpg'],
                    ['Momentos SOE', 'nomencladores_momento_soe.jpg'],
                    ['Momentos CC', 'nomencladores_momento_cc.jpg'],
                    ['Asignaciones', 'asignaciones.jpg'],
                    ['Dashboard Logística', 'logistica_dashboard.jpg'],
                    ['Contenedores', 'logistica_contenedores.jpg'],
                    ['Bills of Lading', 'logistica_bl.jpg'],
                    ['Navieras', 'logistica_navieras.jpg'],
                    ['Puertos de Carga', 'logistica_puertos.jpg'],
                    ['Reportes Generales', 'logistica_reportes_generales.jpg'],
                    ['Calendario de Arribos', 'logistica_calendario.jpg'],
                    ['Parte Diario', 'logistica_parte_diario.jpg'],
                    ['Reportes CSV', 'logistica_reportes.jpg'],
                    ['Documentos Aduana', 'logistica_documentos.jpg'],
                    ['Lista Proveedores', 'proveedores.jpg'],
                    ['Datos Bancarios', 'datos_bancos_proveedores.jpg'],
                    ['Personal Extranjero', 'datos_personal_extranjero.jpg'],
                    ['Personal Cubano', 'datos_personal_cubano.jpg'],
                    ['Marcas', 'proveedor_marcas.jpg'],
                    ['Clientes Estatales', 'clientes_estatales.jpg'],
                    ['Clientes FGNE', 'clientes_fgne.jpg'],
                    ['Empresas Importadoras', 'proveedor_emp_imp.jpg'],
                    ['Documentos Proveedores', 'documentos_proveedor.jpg'],
                    ['Proveedor vs DITEC', 'proveedor_ditec.jpg'],
                    ['Tipo Producto vs Proveedor', 'tipo_producto_proveedor.jpg'],
                    ['Países vs Proveedores', 'paises_proveedor.jpg'],
                    ['Tipos de Proveedor', 'nomencladores_tipo_proveedor.jpg'],
                    ['Países', 'nomencladores_paises.jpg'],
                    ['Bancos', 'nomencladores_bancos.jpg'],
                    ['Monedas', 'nomencladores_currencies.jpg'],
                    ['Documentos', 'nomencladores_documents.jpg'],
                    ['DITEC', 'ditec.jpg'],
                    ['Pagos Cliente', 'pagos.jpg'],
                    ['Centros de Balance', 'nomencladores_balance_centers.jpg'],
                    ['Capacidades', 'nomencladores_capacities.jpg'],
                    ['Operaciones', 'operaciones.jpg'],
                    ['Tipos Producto General', 'nomencladores_tipo_producto_general.jpg'],
                    ['Tipos de Producto', 'nomencladores_tipo_producto.jpg'],
                    ['Tipos de Respuesta', 'nomencladores_tipo_respuesta.jpg'],
                    ['Tipos Actualización', 'nomencladores_actualizar.jpg'],
                    ['Clientes', 'nomencladores_clientes.jpg'],
                    ['Especialistas', 'nomencladores_specialists.jpg'],
                    ['Tipos de Usuario', 'nomencladores_user_types.jpg'],
                    ['OSDEs', 'nomencladores_osde.jpg'],
                    ['Áreas', 'nomencladores_areas.jpg'],
                    ['Ministerios', 'nomencladores_ministries.jpg'],
                    ['Destinos', 'nomencladores_destinations.jpg'],
                    ['Usuarios', 'usuarios.jpg'],
                    ['Permisos por usuario', 'usuarios_administrador_permisos.jpg'],
                    ['Auditoria', 'auditoria.jpg'],
                    ['Documentos SCCI', 'documentos.jpg'],
                    ['Vencimientos', 'vencimientos.jpg'],
                    ['Asistente IA', 'ai_asistente.jpg'],
                    ['Anomalías e IA', 'ai_alertas.jpg'],
                    ['Autocorrección IA', 'ai_sugerencias.jpg'],
                    ['Manual', 'manual.jpg'],
                    ['Mi Perfil', 'profile.jpg'],
                    ['Modo claro', 'tema_light.jpg'],
                    ['Modo oscuro', 'tema_dark.jpg'],
                ] as [$label, $img])
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100"><img src="{{ asset('images/manual/all/'.$img) }}" class="card-img-top" alt="{{ $label }}">
                        <div class="card-body p-2"><small>{{ $label }}</small></div></div>
                </div>
                @endforeach
            </div>

            <h4 id="m19" class="mt-4">19. Inteligencia artificial local y automatización</h4>
            <div class="row g-2 mb-4">@foreach(['ai_asistente.jpg','ai_alertas_new.jpg','ai_sugerencias_new.jpg','bl_validacion_new.jpg','dashboard_light.jpg','dashboard_dark.jpg'] as $img)
                <div class="col-md-3 col-sm-6"><img src="{{ asset('images/manual/all/'.$img) }}" class="img-fluid rounded border" alt=""></div>
            @endforeach</div>

            <p>El módulo <strong>Asistente IA</strong> responde preguntas sobre datos del sistema y sobre este manual usando un modelo local (llama.cpp + qwen3-8b) que se ejecuta en el propio servidor: no envía información a servicios externos ni tiene coste de API. Las preguntas de datos se resuelven con herramientas de solo lectura (indicadores, solicitudes, contratos, B/L, clientes, proveedores, alertas) y las preguntas abiertas usan búsqueda semántica sobre el manual.</p>
            <p>La pantalla <strong>Autocorrección IA</strong> genera propuestas para nombres duplicados, variantes conocidas de clientes y proveedores, normalización de países y productos en B/L y fechas incoherentes. Cada propuesta indica confianza y valor anterior. Las correcciones seguras (confianza de 90 o más: alias y nombres canónicos, país de origen inferido del proveedor o de otros B/L, y fechas con error de año) se aplican <strong>automáticamente</strong> y cierran la alerta relacionada; el botón <strong>Aplicar automáticamente</strong> permite ejecutarlas también bajo demanda, y solo está visible para el administrador. El resto se revisa y se aplica de forma manual. El comando <code>scci:autocorregir-datos</code> (diario 03:30) analiza, aplica lo seguro y sincroniza el cierre de alertas.</p>
            <p>En <strong>Anomalías e IA</strong> cada alerta ofrece el botón <strong>Arreglar</strong>: abre un panel en la misma vista con el formulario según el tipo de problema (campos de B/L, fechas, valor atípico, estado de contenedor, vigencia de CC o fusión de duplicados). El botón aparece solo para el <strong>administrador</strong> o para <strong>quien creó la alerta</strong>;cualquier otro usuario no puede modificarla y el servidor rechaza el intento. Las alertas corregidas muestran la insignia «Corregida» con la resolución.</p>
            <p>Para evitar que estos problemas aparezcan de nuevo existe <strong>validación obligatoria al crear o editar</strong>: en B/L se exigen número, cliente, proveedor, país de origen y producto, y la fecha de descarga no puede ser anterior al embarque (con aviso en el navegador y en el formulario). Un middleware valida también contenedores, navieras, puertos, clientes, proveedores (vigencia de CC no vencida), países, tipos de producto y contratos: campos obligatorios, unicidad normalizada para impedir duplicados y coherencia de fechas.</p>
            <p>La pantalla <strong>Anomalías e IA</strong> aplica reglas automáticas para detectar B/L incompletos o con fechas incoherentes, valores atípicos, nombres duplicados en los catálogos, contenedores estancados y vencimientos de CC próximos. El comando programado <code>scci:analizar-anomalias</code> ejecuta el análisis cada hora, registra los hallazgos y puede enviar un correo resumen. Existen además <code>scci:notificar-vencimientos</code> (diario 07:00), <code>scci:reporte-semanal</code> (lunes 08:00, con opción <code>--ia</code> para redactarlo con qwen3) y <code>scci:doctor</code> (diario 06:00, ahora con <code>--fix</code>), que revisa migraciones, permisos, servicios de IA, jobs fallidos, logs y cron, verifica los índices reales por columna, crea automáticamente los que falten de su lista blanca y cierra la alerta de SQL cuando EXPLAIN ya no detecta escaneos completos. Deja su informe en <code>storage/app/ai/doctor.json</code>. Desde <strong>Bills of Lading</strong> se puede importar una imagen o PDF con <strong>OCR local</strong> (Tesseract) para precargar el formulario antes de guardar.</p>

            <p>El buscador global utiliza embeddings locales para encontrar registros por significado (por ejemplo, “contenedor retrasado” localiza B/L y alertas relacionadas), con respaldo al filtro tradicional. Las notificaciones in-app reflejan alertas y correcciones pendientes filtradas por área. La <strong>Importación inteligente</strong> reconoce automáticamente las columnas de Excel/CSV y normaliza clientes, proveedores, países y productos antes de guardar. Desde Logística se puede escanear un código QR o de barras para precargar un B/L. El asistente también expone un webhook de solo lectura para WhatsApp/Teams protegido por token. La gestión de <strong>firmas de contratos</strong> registra estado, fecha y usuario. La aplicación es instalable como PWA con modo offline para consultas ligeras, y el Doctor sugiere índices a partir de EXPLAIN. Los KPIs del dashboard se limitan al área del usuario y se programa un backup verificado diario con restauración comprobable.</p>
            <p>La revisión de <strong>Duplicados IA</strong> detecta clientes, proveedores y contratos repetidos. Antes de eliminar un duplicado, el sistema reasigna todas sus referencias (contratos, bancos, países, DITEC, solicitudes y detalle de contratos) al registro que se conserva y guarda una copia del dato eliminado. Los duplicados de clientes y proveedores se pueden fusionar de forma segura; los de contratos quedan pendientes de decisión por tratarse de información financiera.</p>
            <p>La interfaz se adapta al dispositivo: en pantallas grandes el contenido se centra con un ancho máximo para aprovechar la resolución sin deformarse; en tablets y móviles el menú lateral se convierte en un panel deslizable que se abre con el botón de la barra superior. El selector de tema cambia <strong>toda la interfaz a la vez</strong>: en modo claro el menú lateral y el contenido comparten la misma paleta, y en modo oscuro ocurre lo mismo, sin barras laterales desfasadas. Los cinco asistentes de IA se agrupan en el submenú <strong>Agentes de IA</strong> para mantener el menú ordenado.</p>
            <h4 id="m20" class="mt-4">20. Glosario aduanero</h4>
            <div class="table-responsive"><table class="table table-sm table-hover">
                <thead><tr><th>Término</th><th>Significado</th></tr></thead>
                <tbody>
                    <tr><td>B/L (Bill of Lading)</td><td>Documento de transporte que acredita la recepción de la mercancía y el derecho a reclamarla en destino.</td></tr>
                    <tr><td>Aforo</td><td>Revisión documental y física que realiza la aduana para clasificar y valorar la mercancía.</td></tr>
                    <tr><td>Canal de aforo</td><td>Nivel de revisión asignado: verde (automático), naranja (documental) o rojo (físico).</td></tr>
                    <tr><td>Contenedor estancado</td><td>Unidad que permanece más de 20 días en estados de tránsito, aforo o retenido sin avance.</td></tr>
                    <tr><td>DITEC</td><td>Documento de Importación Temporal que permite importar bienes con exención temporal de impuestos.</td></tr>
                    <tr><td>Levante</td><td>Autorización aduanera que permite retirar la mercancía del depósito o recinto.</td></tr>
                    <tr><td>Vigencia CC</td><td>Fecha hasta la cual el proveedor mantiene vigente su carta de crédito o certificación.</td></tr>
                    <tr><td>Embargo / Descarga</td><td>Fechas de salida del puerto de origen y de llegada al puerto de destino respectivamente.</td></tr>
                    <tr><td>Valor atípico</td><td>Valor de factura superior a tres desviaciones estándar de la media del mes reportado.</td></tr>
                    <tr><td>Conciliación</td><td>Comparación entre el saldo bancario y el saldo registrado en el sistema para detectar diferencias.</td></tr>
                    <tr><td>Aging</td><td>Clasificación de saldos pendientes por antigüedad (0–30, 31–60, 61–90 y más de 90 días).</td></tr>
                    <tr><td>Webhook</td><td>Mecanismo por el cual SCCI envía un evento a otro sistema mediante HTTP con firma HMAC.</td></tr>
                    <tr><td>VAPID</td><td>Par de claves público/privado usado por el servidor para enviar notificaciones push al navegador.</td></tr>
                    <tr><td>2FA / TOTP</td><td>Verificación en dos pasos con códigos temporales de 6 dígitos generados por una app autenticadora.</td></tr>
                </tbody>
            </table></div>

            <h4 id="m21" class="mt-4">21. Operación avanzada de la plataforma</h4>
            <p><strong>Mi trabajo</strong> reúne en una sola pantalla las aprobaciones, alertas, vencimientos, B/L incompletos, sugerencias y duplicados que requieren atención. <strong>Columnas visibles</strong> permite elegir qué columnas mostrar en cada listado y guarda la preferencia por usuario.</p>
            <p>En <strong>Mi Perfil</strong> se configuran la política de contraseñas (longitud, mayúsculas, números, símbolos, caducidad e historial), las sesiones activas y los tokens de API revocables. Las alertas de seguridad avisan al administrador ante bloqueos por intentos fallidos o desactivación de 2FA.</p>
            <p>El menú de herramientas incluye <strong>configuración</strong>, <strong>webhooks salientes</strong> firmados con HMAC y reintentos, <strong>bitácora de estados</strong> por expediente, <strong>gestión documental</strong> con versiones y retención, <strong>BI materializado</strong> con resúmenes mensuales precalculados y <strong>reportes financieros</strong> con aging, flujo mensual y exportación contable. Los correos y el OCR se procesan en colas para no bloquear al usuario; el proceso se supervisa con el servicio de systemd <code>scci-worker</code> y el despliegue es reversible mediante <code>deploy.sh</code> y <code>rollback.sh</code>.</p>

            <h4 id="m22" class="mt-4">22. Idiomas, notificaciones y entornos</h4>
            <p><strong>Idiomas</strong>: el selector *Español / English* del menú de herramientas cambia el idioma de <strong>toda la aplicación</strong>, incluidos los menús, formularios, tablas y mensajes. Las traducciones se obtienen automáticamente y se guardan en caché, de modo que las visitas posteriores son instantáneas.</p>
            <p><strong>Notificaciones push</strong>: el botón *Notificaciones push* solicita permiso al navegador, crea la suscripción con claves VAPID y la registra en el sistema. El comando <code>scci:push-notificaciones</code>, programado <strong>cada minuto</strong>, entrega automáticamente las notificaciones nuevas a los dispositivos suscritos y marca las entregas realizadas.</p>
            <p><strong>Estados de expediente</strong>: las transiciones se validan antes de registrarse. Por ejemplo, un contrato aprobado no puede volver a pendiente, y un contenedor descargado solo puede pasar a habilitado o extraído. La bitácora muestra el estado anterior, el nuevo, notas, usuario y fecha.</p>
            <p><strong>Entornos</strong>: además de producción existe un entorno de <strong>staging</strong> con base de datos propia (<code>scci_staging</code>), accessible en <code>http://scci.imeco.cu:8081</code>. Las copias se sincronizan antes de cada despliegue; <code>deploy.sh</code> guarda un respaldo y <code>rollback.sh</code> permite volver a la versión anterior sin perder datos.</p>
            <p>Las pruebas automáticas se ejecutan con <code>./vendor/bin/phpunit</code>: 44 pruebas y 98 aserciones cubren autenticación, TOTP, configuración, API, importación de catálogos, detección de duplicados, permisos por rol, cumplimiento comercial, clasificación HS, matching de facturas, evaluación de ofertas, delegaciones y flujos de aprobación. El flujo de integración continua valida la sintaxis PHP de toda la aplicación antes de desplegar.</p>

            <h4 id="m23" class="mt-4">23. Calidad empresarial, observabilidad y continuidad</h4>
            <p><strong>Observabilidad</strong>: el menú de herramientas incluye la página <em>Observabilidad</em>, que muestra indicadores de respuesta, uptime de los servicios de IA, errores HTTP 5xx y del log, además de los simulacros de restauración y las retenciones aplicadas. El middleware <code>RequestMetrics</code> registra una muestra de las solicitudes y el comando <code>scci:observabilidad</code> consolida las métricas cada 5 minutos. Cuando se produce una excepción, se crea automáticamente una notificación para los administradores con el mensaje y un enlace a esta página.</p>
            <p><strong>Gobernanza de datos</strong>: el gestor documental respeta la fecha de retención de cada documento. El comando <code>scci:retenciones</code>, programado diariamente a la 01:30, elimina el archivo físico y el registro, y deja constancia en la bitácora de retenciones con documento, título, usuario y fecha.</p>
            <p><strong>Continuidad (backup/DR)</strong>: además del backup verificado diario, el comando <code>scci:dr-restore</code> ejecuta cada domingo un simulacro: restaura el último respaldo en una base temporal, cuenta las tablas y la descarta. El resultado (correcto o fallido) queda registrado y se muestra en la página de Observabilidad. En la última ejecución se restauraron 125 tablas.</p>
            <p><strong>Rendimiento</strong>: se crearon índices adicionales sobre las columnas más consultadas de <em>Salidas al Mercado</em>, <em>Solicitudes Proveedores</em>, <em>Contratos</em> y <em>Bills of Lading</em>, eliminando los índices duplicados. Las tablas grandes de más de 160.000 filas responden sin escaneos completos.</p>
            <p><strong>Permisos por campo</strong>: además del permiso por menú y por área, los valores sensibles (correos y valores financieros) se muestran ocultos para los usuarios sin permiso. Para cada rol se pueden habilitar o negar campos específicos en la tabla <code>field_permissions</code>; el administrador siempre ve el valor real. Esta protección se aplica, por ejemplo, a las columnas de valor de la lista de contratos.</p>
            <p><strong>PWA avanzada</strong>: cuando el navegador está sin conexión, los formularios enviados se guardan localmente y se reenvían automáticamente al recuperar la conexión, con un aviso en pantalla. Los envíos pendientes se registran en <code>offline_queue</code> a través del endpoint <code>/offline/sync</code>.</p>
            <p><strong>Traducción continua</strong>: el capturador detecta los textos nuevos que aparecen en las vistas y el comando <code>scci:i18n-process</code> los traduce automáticamente cada 10 minutos. El diccionario supera las 20.000 entradas y se revisaron manualmente las traducciones más habituales para evitar errores de sentido.</p>
            <p><strong>Inteligencia Comercial</strong>: la matriz de <em>Oportunidades Cross-Selling</em> y la <em>Previsión de Precios (USD)</em> vuelven a mostrar datos aunque el detalle de solicitudes o la fecha de firma de contratos estén desactualizados, usando el histórico disponible de forma automática. Las etiquetas de ambos gráficos y sus mensajes son bilingües.</p>
            <p><strong>Datos y duplicados</strong>: los tipos generales de productos se generan automáticamente a partir de palabras clave del nombre del producto desde la pantalla <em>Datos relacionados</em>. La revisión de duplicados usa el mismo paginador que el resto de la aplicación, permite seleccionar todas las filas pendientes y muestra el contador de seleccionados en vivo.</p>

            <h4 id="m24" class="mt-4">24. Cumplimiento comercial, compras y gobernanza avanzada</h4>
            <p><strong>Cumplimiento comercial</strong>: la pantalla <em>Cumplimiento comercial</em> clasifica productos por código HS, calcula arancel, impuestos y <strong>costo de importación (landed cost)</strong>, registra la decisión y permite cribar clientes, proveedores, bancos y buques contra una lista local de sanciones. También administra licencias y permisos con fecha de vencimiento. El catálogo HS inicial es orientativo y debe ser validado por el especialista.</p>
            <p><strong>Obligaciones contractuales</strong>: cada contrato puede tener obligaciones con responsable, fecha límite, recordatorio y evidencia, además de fechas de renovación con preaviso. El comando <code>scci:waves</code> envía avisos automáticos y el <code>--full</code> (diario 06:15) actualiza agregados de gasto y perfiles de riesgo.</p>
            <p><strong>Órdenes y facturación</strong>: el ciclo <em>orden de compra → recepción → factura</em> está completo. El sistema aplica <strong>matching 2 y 3 vías</strong> con tolerancia del 1% y crea excepciones con la diferencia cuando no concuerdan cantidad, precio o valor facturado.</p>
            <p><strong>Sourcing y adjudicación</strong>: los eventos RFQ/RFP registran ofertas comparables y calculan un puntaje (precio 40, plazo 20, calidad 20, riesgo 20) que designa automáticamente al ganador y cierra el evento como adjudicado.</p>
            <p><strong>Riesgo de proveedores</strong>: el perfil de cada proveedor se clasifica por nivel según la severidad de los hallazgos abiertos. El registro por niveles y el monitoreo continuo actualizan la categoría de riesgo sin intervención manual.</p>
            <p><strong>Flujos y delegaciones</strong>: las reglas por umbral envían cada solicitud al aprobador correspondiente; las delegaciones temporales respetan vigencia y suplentes. Las tareas vencidas se escalan y notifican automáticamente.</p>
            <p><strong>Gasto por categoría</strong>: la taxonomía de gasto y el comando de agregación convierten órdenes y contratos en analítica por proveedor, categoría, mes y año. Los módulos están integrados en los menús existentes —Solicitudes, Contratos, Logística, Clientes y Proveedores, Finanzas y Usuarios— y también disponibles en Herramientas, y respetan el idioma seleccionado.</p>

            <p><strong>Agentes de IA de las tres olas</strong>: en el submenú <em>Agentes de IA</em> existe la pantalla <em>IA — Tres Olas</em>. El modelo local clasifica productos por código HS, extrae obligaciones del detalle de contrato, diagnosa excepciones de matching, justifica adjudicaciones, evalúa hallazgos de riesgo y redacta resúmenes de gasto. Todo se registra como hallazgo trazable y, si el modelo no está disponible, el sistema usa clasificación por palabras clave y reglas deterministas. El comando <code>scci:waves-ai</code>, programado cada 6 horas, aplica estos agentes de forma automática a los elementos pendientes.</p>

            <h4 id="m25" class="mt-4">25. Versión actual del sistema</h4>
            <p><strong>Interfaz bilingüe</strong>: menús, filtros, tablas, estados, estadísticas, manual y video se muestran en el idioma seleccionado. Los textos nuevos se capturan y traducen automáticamente cada 10 minutos; el diccionario supera las 20.000 entradas y las traducciones habituales fueron revisadas manualmente.</p>
            <p><strong>Agentes de IA</strong>: el asistente, anomalías, autocorrección, duplicados, importación inteligente, OCR, QR, embeddings/RAG y los agentes de las tres olas responden sobre cualquier parte de la aplicación en español e inglés, sin crear, editar ni borrar información.</p>
            <p><strong>Ciclo completo y tres olas</strong>: desde la solicitud hasta el pago, pasando por cumplimiento comercial, obligaciones contractuales, órdenes y facturas, sourcing, riesgo de proveedores, flujos y gasto por categoría; todo integrado en los menús existentes y automatizado con <code>scci:waves</code> y <code>scci:waves-ai</code>.</p>
            <p><strong>Calidad y continuidad</strong>: 44 pruebas y 98 aserciones, observabilidad con alertas a administradores, retenciones documentales con auditoría, permisos por campo, índices sobre tablas grandes, simulacro semanal de restauración y sincronización offline de formularios (PWA).</p>
            <p><strong>Video dentro del menú Manual</strong>: el reproductor integrado ofrece las versiones en español e inglés, con narrativa comercial, voces masculinas profesionales, colores y logo de SCCI destacado en cada escena, capturas reales, botones de descarga y el crédito de <strong>Yosnan Freyre González</strong>. El manual PDF y el video se mantienen actualizados con las capacidades del sistema.</p>

            <h4 id="m26" class="mt-4">26. Centro de Ventaja Competitiva</h4>
            <p>El menú <em>Agentes de IA → Ventaja Competitiva IA</em> concentra capacidades avanzadas para adelantarse a problemas operativos y comerciales.</p>
            <p><strong>1. Inteligencia predictiva accionable</strong>: genera alertas por demora probable, sobrecoste y riesgo de ruptura de stock a partir de B/L, contratos y demanda histórica. Cada alerta muestra riesgo, fecha prevista, entidad afectada y puede cerrarse cuando se atiende.</p>
            <p><strong>2. Portal de proveedores / autoservicio</strong>: base de cuentas portal para que proveedores consulten RFQ, carguen documentos, confirmen fechas y revisen estado de órdenes/pagos. La estructura soporta integración por API con token.</p>
            <p><strong>3. Ecosistema de integraciones</strong>: registro de integraciones bidireccionales (webhook, ERP, contabilidad, firma digital, API), con endpoint, token y eventos. La cadena de custodia registra hash, usuario, acción y metadatos para trazabilidad verificable.</p>
            <p><strong>4. Operación de campo móvil/offline</strong>: registro de inspecciones, recepciones e incidencias con ubicación, estado y sincronización diferida; trazabilidad por QR/código de barras con entidad, usuario y resultado.</p>
            <p><strong>5. Cumplimiento y confianza</strong>: motor configurable de reglas (bloquear/avisar/registrar), simulador de costo en destino antes de comprometer compra (mercancía, flete, seguro, arancel, impuestos, otros) y expediente auditable por operación.</p>
            <p><strong>6. Automatización con control humano</strong>: la IA propone borradores (RFQ, correo, orden, HS, expediente) pero no se ejecutan sin aprobación humana. Los playbooks de excepción crean alertas o tareas ante disparadores como demora o sobrecosto.</p>
            <p><strong>7. Ventaja por datos</strong>: cálculo de calidad de datos con score e issues, benchmarks internos/anónimos (valor promedio de contratos, tránsito promedio) y linaje de datos por entidad/origen/transformación.</p>

<div class="alert alert-info mt-4">¿Necesita ayuda? Contacte al Equipo de Desarrollo de SCCI. Creado por: Yosnan Freyre González.</div>
        </div>
    </div>
</div>
