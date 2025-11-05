document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. SELECCIÓN DE ELEMENTOS (GENERAL) ---
    const modalVenta = document.getElementById('modalVenta');
    const modalVehiculos = document.getElementById('modalVehiculos');
    const modalCotizacion = document.getElementById('modalCotizacion'); // Nuevo

    const modalBusqueda = document.getElementById('modalBusquedaCotizacion');
    const btnAbrirBusqueda = document.getElementById('btnAbrirModalBusquedaCotizacion');
    const btnCerrarBusqueda = document.getElementById('btnCerrarModalBusqueda');
    const inputIdCotiBusqueda = document.getElementById('input_id_cotizacion_busqueda'); // ¡Asegúrate de que esta exista!
    const btnBuscarCoti = document.getElementById('btnBuscarCotizacionModal'); // ¡Asegúrate de que esta exista!
    const resultadoBusquedaDiv = document.getElementById('resultadoBusquedaCoti'); // ¡Asegúrate de que esta exista!

    // --- 2. MANEJO MODAL VENTA ---
    const btnAbrirVenta = document.getElementById('btnAbrirModalVenta');
    const btnCerrarVenta = document.getElementById('btnCerrarModal');
    if (btnAbrirVenta) { btnAbrirVenta.addEventListener('click', () => { if (modalVenta) modalVenta.classList.add('visible'); }); }
    if (btnCerrarVenta) { btnCerrarVenta.addEventListener('click', () => { if (modalVenta) modalVenta.classList.remove('visible'); resetFormularioVenta(); }); }
    if (modalVenta) { modalVenta.addEventListener('click', (e) => { if (e.target === modalVenta) { modalVenta.classList.remove('visible'); resetFormularioVenta(); } }); }
    
    // ... (Variables y lógica de Venta Directa vs Cotización PREVIA) ...
    const radioVentaDirecta = document.getElementById('tipoVentaNo');
    const radioVentaCotizacion = document.getElementById('tipoVentaSi');
    const campoBuscarCotizacion = document.getElementById('campoBuscarCotizacion');
    const inputBuscarCotizacion = document.getElementById('input_buscar_cotizacion');
    const formVentaDirecta = document.getElementById('formVentaDirecta');
    // ... (Resto de variables del formulario de Venta) ...
    const selectTipo = document.getElementById('select_tipo_carroceria');
    const selectModelo = document.getElementById('select_modelo');
    const selectVersion = document.getElementById('select_version');
    const selectColor = document.getElementById('select_color');
    const selectInventario = document.getElementById('select_inventario');
    const radioFinanciamientoVenta = document.querySelectorAll('input[name="financiamiento"]');
    const selectPlazosVenta = document.getElementById('select_plazos');
    const selectPagoVenta = document.getElementById('select_pago');
    const selectVendedorVenta = document.getElementById('select_vendedor');
    const inputRfcVenta = document.getElementById('rfc_cliente');
    const inputNombreVenta = document.getElementById('cliente_nombre');
    const inputNumeroVenta = document.getElementById('cliente_numero');
    const inputScoreVenta = document.getElementById('cliente_score');
    const btnRealizarVenta = document.querySelector('#modalVenta .btn-rojo');
    const radioSeguroVenta = document.querySelectorAll('input[name="seguro_venta"]');
    const PRECIO_SEGURO = 5000; // Define el costo fijo del seguro
    // --- 3. MANEJO MODAL VEHÍCULOS ---
    const btnAbrirVehiculos = document.getElementById('btnAbrirModalVehiculos');
    const btnCerrarVehiculos = document.getElementById('btnCerrarModalVehiculos');
    const tabLinks = document.querySelectorAll('.tab-link');
    const tabPanels = document.querySelectorAll('.vehiculos-panel');
    if (btnAbrirVehiculos && modalVehiculos) { btnAbrirVehiculos.addEventListener('click', (e) => { e.preventDefault(); modalVehiculos.classList.add('visible'); }); }
    if (btnCerrarVehiculos && modalVehiculos) { btnCerrarVehiculos.addEventListener('click', () => { modalVehiculos.classList.remove('visible'); }); }
    tabLinks.forEach(link => { link.addEventListener('click', handleTabClick); });

    // --- 4. MANEJO MODAL COTIZACIÓN (NUEVO) ---
    const btnCerrarCotizacion = document.getElementById('btnCerrarModalCotizacion');
    const linksCotizar = document.querySelectorAll('.cotizar-link'); // Links en modelo_detalle.php
    const btnRealizarCotizacion = document.getElementById('btnRealizarCotizacion');
    // Campos del modal de cotización
    const cotiIdVersionInput = document.getElementById('coti_id_version');
    const cotiPrecioBaseInput = document.getElementById('coti_precio_base');
    const cotiNombreVersionSpan = document.getElementById('coti_nombre_version');
    const cotiImagenVehiculo = document.getElementById('coti_imagen_vehiculo');
    const cotiInputRfc = document.getElementById('coti_rfc_cliente');
    const cotiRadioFinanciamiento = document.querySelectorAll('input[name="coti_financiamiento"]');
    const cotiSelectPlazos = document.getElementById('coti_select_plazos');
    const cotiSelectPago = document.getElementById('coti_select_pago');
    const cotiSelectVendedor = document.getElementById('coti_select_vendedor');

    // Abrir modal de Cotización al hacer clic en "Cotízalo"
    linksCotizar.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const versionId = this.dataset.versionid;
            const precioBase = this.dataset.preciobase;
            const nombreVersion = this.dataset.nombreversion;
            const imagenSrc = this.closest('.version-card').querySelector('img').src; // Toma la imagen de la tarjeta

            // Llenar campos ocultos y visibles
            if(cotiIdVersionInput) cotiIdVersionInput.value = versionId;
            if(cotiPrecioBaseInput) cotiPrecioBaseInput.value = precioBase;
            if(cotiNombreVersionSpan) cotiNombreVersionSpan.textContent = nombreVersion;
            if(cotiImagenVehiculo) cotiImagenVehiculo.src = imagenSrc;

            resetFormularioCotizacion(); // Limpia el resto del form
            if (modalCotizacion) modalCotizacion.classList.add('visible');
        });
    });

    // Cerrar modal de Cotización
    if (btnCerrarCotizacion) { btnCerrarCotizacion.addEventListener('click', () => { if (modalCotizacion) modalCotizacion.classList.remove('visible'); resetFormularioCotizacion(); }); }
    if (modalCotizacion) { modalCotizacion.addEventListener('click', (e) => { if (e.target === modalCotizacion) { modalCotizacion.classList.remove('visible'); resetFormularioCotizacion(); } }); }

    // --- 5. LÓGICA DE COTIZACIÓN VS. VENTA DIRECTA (MODAL VENTA) ---
    // (Esta lógica se mantiene igual)
    if (radioVentaDirecta) { radioVentaDirecta.addEventListener('change', resetFormularioVenta); }
    if (radioVentaCotizacion) { radioVentaCotizacion.addEventListener('change', handleVentaPorCotizacion); }
    if (inputBuscarCotizacion) { inputBuscarCotizacion.addEventListener('blur', buscarCotizacionParaVenta); }


    // --- 6. LÓGICA DE DROPDOWNS DINÁMICOS (MODAL VENTA) ---
    // (Esta lógica se mantiene igual, pero usa las variables específicas del modal Venta)
    if (selectTipo) { selectTipo.addEventListener('change', handleTipoChangeVenta); }
    if (selectModelo) { selectModelo.addEventListener('change', handleModeloChangeVenta); }
    if (selectVersion) { selectVersion.addEventListener('change', handleVersionChangeVenta); }
    if (selectColor) { selectColor.addEventListener('change', handleColorChangeVenta); }
    radioFinanciamientoVenta.forEach(radio => { radio.addEventListener('change', handleFinanciamientoChangeVenta); });
    if (selectPlazosVenta) { selectPlazosVenta.addEventListener('change', handlePlazosChangeVenta); }
    if (inputRfcVenta) { inputRfcVenta.addEventListener('blur', handleRfcBlurVenta); }

    // --- 7. LÓGICA DE DROPDOWNS DINÁMICOS (MODAL COTIZACIÓN - NUEVO) ---
// Recalcula el resumen si se cambia la opción de seguro
    radioSeguroVenta.forEach(radio => {
        radio.addEventListener('change', function() {
            // Llama a la función que recalcula todo
            handlePlazosChangeVenta(); 
        });
    });

    // Plan -> Plazos (Cotización)
    cotiRadioFinanciamiento.forEach(radio => {
        radio.addEventListener('change', function() {
            limpiarSelect(cotiSelectPlazos, 'Selección plazos');
            actualizarResumenCotizacion(null);
            if (this.value) cargarPlazos(this.value, cotiSelectPlazos); // Reutiliza cargarPlazos
        });
    });
    // Plazos -> Cálculo Resumen (Cotización)
    if (cotiSelectPlazos) {
        cotiSelectPlazos.addEventListener('change', function() {
            const idVersion = cotiIdVersionInput.value;
            if (this.value && idVersion) {
                calcularResumen(idVersion, this.value, true); // true indica que es para cotización
            } else {
                actualizarResumenCotizacion(null);
            }
        });
    }
    // RFC -> Datos Cliente (Cotización) - Opcional, solo si quieres mostrar nombre
    if (cotiInputRfc) {
        cotiInputRfc.addEventListener('blur', function() {
            // Aquí podrías llamar a cargarCliente y mostrar el nombre si quieres
            // Por ahora lo dejamos solo como input
        });
    }

    // --- 8. LÓGICA DE BOTONES FINALES ---
    // Realizar Venta
    if (btnRealizarVenta) { btnRealizarVenta.addEventListener('click', realizarVenta); }
    // Realizar Cotización (Nuevo)
    if (btnRealizarCotizacion) { btnRealizarCotizacion.addEventListener('click', realizarCotizacion); }

    // --- 9. LÓGICA PARA MOSTRAR DETALLES VERSIÓN (modelo_detalle.php) ---
    const linksMostrarInfo = document.querySelectorAll('.mostrar-info-link');
    linksMostrarInfo.forEach(link => { link.addEventListener('click', handleMostrarInfoClick); });
    if (btnAbrirBusqueda && modalBusqueda) {
        btnAbrirBusqueda.addEventListener('click', function(e) { // <-- Conecta el nuevo botón del Index
            e.preventDefault();
            modalBusqueda.classList.add('visible');
        });
    }   
    if (btnAbrirBusqueda && modalBusqueda) {
        btnAbrirBusqueda.addEventListener('click', function(e) { 
            e.preventDefault();
            modalBusqueda.classList.add('visible');
            if(inputIdCotiBusqueda) inputIdCotiBusqueda.value = '';
            if(resultadoBusquedaDiv) resultadoBusquedaDiv.style.display = 'none';
        });
    }

    if (btnCerrarBusqueda && modalBusqueda) {
        btnCerrarBusqueda.addEventListener('click', function() {
            modalBusqueda.classList.remove('visible');
            if(inputIdCotiBusqueda) inputIdCotiBusqueda.value = '';
            if(resultadoBusquedaDiv) resultadoBusquedaDiv.style.display = 'none';
        });
        
        // Cerrar al hacer clic en el overlay
        modalBusqueda.addEventListener('click', function(e) {
            if (e.target === modalBusqueda) {
                modalBusqueda.classList.remove('visible');
                if(inputIdCotiBusqueda) inputIdCotiBusqueda.value = '';
                if(resultadoBusquedaDiv) resultadoBusquedaDiv.style.display = 'none';
            }
        });
    }
    // Conectar el botón de búsqueda a la función
    if (btnBuscarCoti) {
        btnBuscarCoti.addEventListener('click', buscarCotizacionEnModal); // El listener
    }
    // --- 10. FUNCIONES ESPECÍFICAS PARA CADA MODAL ---

    function handleVentaPorCotizacion() {
      // NO llamamos a resetFormularioVenta()
        // En su lugar, limpiamos manualmente los campos:

        const modalBodyVenta = document.querySelector('#modalVenta .modal-body');
        if(modalBodyVenta) modalBodyVenta.scrollTop = 0;
        
        // Limpiamos los selects (dejamos Tipo, Vendedor y Pago en índice 0)
        [selectTipo, selectVendedorVenta, selectPagoVenta].forEach(select => { if(select) select.selectedIndex = 0 });
        limpiarSelect(selectModelo, 'Selección Modelo');
        limpiarSelect(selectVersion, 'Selección Versión');
        limpiarSelect(selectColor, 'Selección color');
        limpiarSelect(selectInventario, 'Selección en inventario');
        limpiarSelect(selectPlazosVenta, 'Selección plazos');
        
        // Limpiamos radios de financiamiento
        radioFinanciamientoVenta.forEach(radio => radio.checked = false);
        
        // Limpiamos campos de cliente
        if(inputRfcVenta) inputRfcVenta.value = '';
        if(inputNombreVenta) inputNombreVenta.value = 'Nombre';
        if(inputNumeroVenta) inputNumeroVenta.value = 'Numero';
        if(inputScoreVenta) inputScoreVenta.value = 'Score';
        
        // Limpiamos el resumen
        actualizarResumenVenta(null);

        // AHORA ejecutamos la lógica original de esta función:
        if (formVentaDirecta) formVentaDirecta.disabled = true; // Deshabilitamos el form
        if (campoBuscarCotizacion) campoBuscarCotizacion.style.display = 'block'; // Mostramos el campo ID
        if (inputBuscarCotizacion) { 
            inputBuscarCotizacion.value = ''; // Limpiamos el campo ID
            inputBuscarCotizacion.focus(); // Ponemos el cursor ahí
        }
    }

  function buscarCotizacionParaVenta() {
        const idCoti = this.value.trim();
        if (!idCoti) return;
        fetch(`api/get_cotizacion.php?id_coti=${idCoti}`)
            .then(response => response.json())
            .then(data => {
                if (data.encontrado) {
                    const coti = data.datos;
                    // --- CORREGIDO ---
                    if(inputRfcVenta) inputRfcVenta.value = coti.rfc;
                    if(inputNombreVenta) inputNombreVenta.value = coti.cliente_nombre; // <-- CORREGIDO
                    if(inputNumeroVenta) inputNumeroVenta.value = coti.telefono;
                    if(inputScoreVenta) inputScoreVenta.value = coti.score_crediticio;
                    if(selectVendedorVenta) selectVendedorVenta.value = coti.id_vendedor;
                    
                    // Esto ahora recibirá los IDs correctos:
                    cargarCadenaVehiculo(coti.id_tipo_vehiculo, coti.id_modelo, coti.id_version);
                } else {
                    alert("Cotización no encontrada.");
                    resetFormularioVenta();
                }
            })
            .catch(error => console.error('Error buscando cotización:', error));
    }

    async function cargarCadenaVehiculo(tipoId, modeloId, versionId) {
        try {
            if(selectTipo) selectTipo.value = tipoId;
            await cargarModelos(tipoId, selectModelo);
            if(selectModelo) selectModelo.value = modeloId;
            await cargarVersiones(modeloId, selectVersion);
            if(selectVersion) selectVersion.value = versionId;
            await cargarColores(versionId, selectColor);
            if(formVentaDirecta) formVentaDirecta.disabled = false;
            if(selectTipo) selectTipo.disabled = true;
            if(selectModelo) selectModelo.disabled = true;
            if(selectVersion) selectVersion.disabled = true;
            // No deshabilitamos color ni inventario
        } catch (error) { console.error("Error al cargar la cadena del vehículo:", error); }
    }
    
    // Funciones para manejar cambios en selects de VENTA
    function handleTipoChangeVenta() {
        limpiarSelect(selectModelo, 'Selección Modelo');
        limpiarSelect(selectVersion, 'Selección Versión');
        limpiarSelect(selectColor, 'Selección color');
        limpiarSelect(selectInventario, 'Selección en inventario');
        if (this.value) cargarModelos(this.value, selectModelo);
    }
    function handleModeloChangeVenta() {
        limpiarSelect(selectVersion, 'Selección Versión');
        limpiarSelect(selectColor, 'Selección color');
        limpiarSelect(selectInventario, 'Selección en inventario');
        if (this.value) cargarVersiones(this.value, selectVersion);
    }
    function handleVersionChangeVenta() {
        limpiarSelect(selectColor, 'Selección color');
        limpiarSelect(selectInventario, 'Selección en inventario');
        if (this.value) cargarColores(this.value, selectColor);
    }
    function handleColorChangeVenta() {
        limpiarSelect(selectInventario, 'Selección en inventario');
        if (this.value && selectVersion.value) {
            cargarInventario(selectVersion.value, this.value, selectInventario);
        }
    }
    function handleFinanciamientoChangeVenta() {
         limpiarSelect(selectPlazosVenta, 'Selección plazos');
         actualizarResumenVenta(null);
         if (this.value) cargarPlazos(this.value, selectPlazosVenta);
    }
    function handlePlazosChangeVenta() {
        if (this.value && selectVersion.value) {
            calcularResumen(selectVersion.value, this.value, false); // false = para Venta
        } else {
            actualizarResumenVenta(null);
        }
    }
    function handleRfcBlurVenta() {
        const rfc = this.value.trim();
        if(inputNombreVenta) inputNombreVenta.value = 'Buscando...';
        if(inputNumeroVenta) inputNumeroVenta.value = '';
        if(inputScoreVenta) inputScoreVenta.value = '';
        if (rfc) cargarCliente(rfc, inputNombreVenta, inputNumeroVenta, inputScoreVenta);
    }

    // --- 11. FUNCIONES REUTILIZABLES (FETCH APIs) ---
    // (Modificadas para aceptar el select a llenar)
    function cargarModelos(tipoId, selectTarget) {
        return fetch('api/get_modelos.php?id_tipo=' + tipoId)
            .then(response => response.json())
            .then(data => {
                data.forEach(modelo => selectTarget.add(new Option(modelo.nombre, modelo.id_modelo)));
                selectTarget.disabled = false;
            });
    }
    function cargarVersiones(modeloId, selectTarget) {
        return fetch('api/get_versiones.php?id_modelo=' + modeloId)
            .then(response => response.json())
            .then(data => {
                data.forEach(version => selectTarget.add(new Option(version.nombre, version.id_version)));
                selectTarget.disabled = false;
            });
    }
    function cargarColores(versionId, selectTarget) {
        return fetch('api/get_colores.php?id_version=' + versionId)
            .then(response => response.json())
            .then(data => {
                data.forEach(color => selectTarget.add(new Option(color.nombre, color.id_color)));
                selectTarget.disabled = false;
            });
    }
    function cargarInventario(versionId, colorId, selectTarget) {
        return fetch(`api/get_inventario.php?id_version=${versionId}&id_color=${colorId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    data.forEach(vehiculo => selectTarget.add(new Option(`${vehiculo.vin} (${vehiculo.anio})`, vehiculo.vin)));
                } else {
                    limpiarSelect(selectTarget, 'Sin stock');
                }
                selectTarget.disabled = false;
            });
    }
    function cargarPlazos(planId, selectTarget) {
        return fetch(`api/get_plazos.php?id_plan=${planId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    data.forEach(plazo => selectTarget.add(new Option(`${plazo.plazo_meses} meses (${plazo.tasa_interes_anual}% Tasa)`, plazo.id_plazo_financiero)));
                } else {
                    limpiarSelect(selectTarget, 'No hay plazos');
                }
                selectTarget.disabled = false;
            });
    }
    function cargarCliente(rfc, inputNombreTarget, inputNumeroTarget, inputScoreTarget) {
        return fetch(`api/get_cliente.php?rfc=${rfc}`)
            .then(response => response.json())
            .then(data => {
                if (data.encontrado) {
                    const cliente = data.datos;
                    if(inputNombreTarget) inputNombreTarget.value = cliente.nombre;
                    if(inputNumeroTarget) inputNumeroTarget.value = cliente.telefono;
                    if(inputScoreTarget) inputScoreTarget.value = cliente.score_crediticio;
                } else {
                    if(inputNombreTarget) inputNombreTarget.value = 'Cliente no encontrado';
                }
            });
    }
   function calcularResumen(idVersion, idPlazo, esCotizacion = false) {
        // ... (el fetch se queda igual) ...
        return fetch(`api/get_calculo.php?id_version=${idVersion}&id_plazo=${idPlazo}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    console.error('Error cálculo:', data.error);
                    if (esCotizacion) actualizarResumenCotizacion(null, 'Error'); else actualizarResumenVenta(null, 'Error');
                } else {
                    
                    // ===== INICIA LÓGICA AÑADIDA =====
                    let costoSeguro = 0;
                    // Revisa si estamos en el modal de VENTA (no cotización) y si "Sí" está marcado
                    if (!esCotizacion && document.getElementById('seguro_si').checked) {
                        costoSeguro = PRECIO_SEGURO;
                    }

                    // Convertimos los strings del API a números para sumar
                    let pagoInicialNum = parseFloat(data.pago_inicial.replace(/,/g, ''));
                    
                    // Añadimos el seguro al pago inicial
                    data.pago_inicial = (pagoInicialNum + costoSeguro).toLocaleString('es-MX', { minimumFractionDigits: 2 });
                    
                    // Añadimos el costo del seguro a los datos para mostrarlo
                    data.seguro = costoSeguro.toLocaleString('es-MX', { minimumFractionDigits: 2 });
                    // ===== FIN LÓGICA AÑADIDA =====

                    if (esCotizacion) actualizarResumenCotizacion(data); else actualizarResumenVenta(data);
                }
            });
    }

    // --- 12. FUNCIONES DE UTILIDAD ---
    // --- NUEVA FUNCIÓN PARA REALIZAR LA BÚSQUEDA ---
    function buscarCotizacionEnModal() {
        const idCoti = inputIdCotiBusqueda.value.trim();

        if (!idCoti) {
            resultadoBusquedaDiv.style.display = 'block';
            resultadoBusquedaDiv.innerHTML = '<p style="color: red;">Ingrese un ID de cotización.</p>';
            return;
        }

        btnBuscarCoti.disabled = true;
        btnBuscarCoti.textContent = 'Buscando...';
        resultadoBusquedaDiv.style.display = 'block';
        resultadoBusquedaDiv.innerHTML = '<p>Buscando...</p>';

        fetch(`api/get_cotizacion.php?id_coti=${idCoti}`)
            .then(response => response.json())
            .then(data => {
                let html = '';
                if (data.encontrado) {
                    const coti = data.datos;
                    const estado = coti.status;
                    const colorEstado = estado === 'Vigente' ? 'blue' : (estado === 'Convertida' ? 'green' : 'red');
                    
                    // Formatear fecha (YYYY-MM-DD)
                    const fecha = new Date(coti.fecha_cotizacion).toISOString().split('T')[0];

                    html += `<p class="exito">¡Cotización #${idCoti} Encontrada!</p>`; // Usa la clase CSS
                    html += `<strong>Fecha:</strong> ${fecha}<br>`; // <-- AÑADIDO
                    html += `<strong>Cliente:</strong> ${coti.cliente_nombre || 'N/A'} (${coti.rfc || 'N/A'})<br>`;
                    html += `<strong>Modelo:</strong> ${coti.modelo_nombre || 'N/A'}<br>`; // <-- AÑADIDO
                    html += `<strong>Versión:</strong> ${coti.version_nombre || 'N/A'}<br>`;
                    html += `<strong>Vendedor:</strong> ${coti.vendedor_nombre || 'N/A'}<br>`; // <-- AÑADIDO Vendedor
                    html += `<strong>Precio Cotizado:</strong> $${Number(coti.precio_cotizado).toLocaleString('es-MX', { minimumFractionDigits: 2 })}<br>`;
                    html += `<strong>Estado:</strong> <span style="font-weight: bold; color: ${colorEstado};">${estado}</span>`;
                } else {
                    html = '<p style="color: red; font-weight: bold;">Cotización no encontrada o ID incorrecto.</p>';
                }
                resultadoBusquedaDiv.innerHTML = html;
            })
            .catch(error => {
                resultadoBusquedaDiv.innerHTML = '<p style="color: red;">Error de conexión al buscar.</p>';
                console.error('Error de búsqueda:', error);
            })
            .finally(() => {
                btnBuscarCoti.disabled = false;
                btnBuscarCoti.textContent = 'Buscar';
            });
    }
    function limpiarSelect(select, defaultText) {
        if (select) {
            select.innerHTML = '';
            select.add(new Option(defaultText, ''));
            select.disabled = true;
        }
    }
    // Funciones separadas para actualizar cada resumen
    function actualizarResumenVenta(data, errorMsg = '---') {
        actualizarResumenGenerico('resumen', data, errorMsg); // Prefijo 'resumen'
    }
    function actualizarResumenCotizacion(data, errorMsg = '---') {
        actualizarResumenGenerico('coti_resumen', data, errorMsg); // Prefijo 'coti_resumen'
    }
    // Función genérica para actualizar los spans del resumen
    function actualizarResumenGenerico(prefix, data, errorMsg) {
        const formatoMoneda = (valor) => data ? `$${valor}` : `$0.00`;
        const el = (id) => document.getElementById(`${prefix}_${id}`);

        if(el('precio_base')) el('precio_base').textContent = data ? formatoMoneda(data.precio_base) : '$0.00';
        if(el('mensualidad_principal')) el('mensualidad_principal').textContent = data ? formatoMoneda(data.mensualidad) : '$0.00';
        if(el('mensualidad')) el('mensualidad').textContent = data ? formatoMoneda(data.mensualidad) : errorMsg;
        if(el('monto_financiar')) el('monto_financiar').textContent = data ? formatoMoneda(data.monto_a_financiar) : errorMsg;
        if(el('pago_inicial')) el('pago_inicial').textContent = data ? formatoMoneda(data.pago_inicial) : errorMsg;
        if(el('enganche')) el('enganche').textContent = data ? formatoMoneda(data.enganche) : errorMsg;
        if(el('comision')) el('comision').textContent = data ? formatoMoneda(data.comision) : errorMsg;
        if(el('seguro')) el('seguro').textContent = data && data.seguro ? `$${data.seguro}` : '$0.00';
        if(el('tasa_interes')) el('tasa_interes').textContent = data ? `${data.tasa_interes}%` : '0.00%';
        if(el('plazo')) el('plazo').textContent = data ? `${data.plazo} meses` : '0 meses';
        if(el('cat')) el('cat').textContent = data ? data.cat : '0.0%';
    }
    // Reseteo específico para Venta
   function resetFormularioVenta() {
        const modalBodyVenta = document.querySelector('#modalVenta .modal-body');
        if(modalBodyVenta) modalBodyVenta.scrollTop = 0;
        
        // --- Resetear Estado Inicial ---
        if (radioVentaDirecta) radioVentaDirecta.checked = true; 
        if(document.getElementById('seguro_no')) document.getElementById('seguro_no').checked = true;
        if (campoBuscarCotizacion) campoBuscarCotizacion.style.display = 'none'; 
        if (inputBuscarCotizacion) inputBuscarCotizacion.value = ''; 
        if (formVentaDirecta) formVentaDirecta.disabled = false; // Habilita el <fieldset>

        // --- Limpiar y Habilitar Selects del Auto ---
        if (selectTipo) {
            selectTipo.selectedIndex = 0;
            selectTipo.disabled = false; // <-- CORRECCIÓN: Habilita este campo
        }
        limpiarSelect(selectModelo, 'Selección Modelo');
        limpiarSelect(selectVersion, 'Selección Versión');
        limpiarSelect(selectColor, 'Selección color');
        limpiarSelect(selectInventario, 'Selección en inventario');
        
        // --- Limpiar y Habilitar Selects de Compra ---
        if (selectVendedorVenta) selectVendedorVenta.selectedIndex = 0;
        if (selectPagoVenta) selectPagoVenta.selectedIndex = 0;
        limpiarSelect(selectPlazosVenta, 'Selección plazos');
        radioFinanciamientoVenta.forEach(radio => radio.checked = false);

        // --- Limpiar Inputs de Cliente ---
        if (inputRfcVenta) {
            inputRfcVenta.value = '';
            inputRfcVenta.disabled = false; // <-- CORRECCIÓN: Habilita este campo
        }
        if (inputNombreVenta) inputNombreVenta.value = 'Nombre';
        if (inputNumeroVenta) inputNumeroVenta.value = 'Numero';
        if (inputScoreVenta) inputScoreVenta.value = 'Score';

        // --- Limpiar Resumen ---
        actualizarResumenVenta(null);
    }
    // Reseteo específico para Cotización
    function resetFormularioCotizacion() {
        const modalBodyCoti = document.querySelector('#modalCotizacion .modal-body');
        if(modalBodyCoti) modalBodyCoti.scrollTop = 0;
        if(cotiInputRfc) cotiInputRfc.value = '';
        cotiRadioFinanciamiento.forEach(radio => radio.checked = false);
        limpiarSelect(cotiSelectPlazos, 'Selección plazos');
        if(cotiSelectPago) cotiSelectPago.selectedIndex = 0;
        if(cotiSelectVendedor) cotiSelectVendedor.selectedIndex = 0;
        actualizarResumenCotizacion(null);
    }
    // Función para manejar clics en tabs del modal vehículos
    function handleTabClick(e) {
        e.preventDefault();
        tabLinks.forEach(l => l.classList.remove('active'));
        tabPanels.forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        const targetPanelId = this.getAttribute('data-target');
        const targetPanel = document.querySelector(targetPanelId);
        if (targetPanel) targetPanel.classList.add('active');
    }
    // Función para manejar clics en "Mostrar Info" en modelo_detalle.php
    function handleMostrarInfoClick(e) {
        e.preventDefault();
        const versionId = this.getAttribute('data-versionid');
        const detailsDiv = this.nextElementSibling;

        if (detailsDiv.classList.contains('visible')) {
            detailsDiv.classList.remove('visible');
            detailsDiv.style.display = 'none';
            this.innerHTML = 'Mostrar información &#9662;';
        } else {
            detailsDiv.innerHTML = '<p>Cargando detalles...</p>';
            detailsDiv.style.display = 'block';
            fetch(`api/get_version_details.php?id_version=${versionId}`)
                .then(response => response.json())
                .then(data => {
                    let html = '<p>No se encontraron detalles.</p>';
                    if (data.success && data.details) {
                        const d = data.details;
                        html = `<p><strong>Audio:</strong> ${d.sistema_audio || 'N/E'}</p>`;
                        html += `<p><strong>Bocinas:</strong> ${d.numero_bocinas || 'N/E'}</p>`;
                        html += `<p><strong>Quemacocos:</strong> ${d.tiene_quemacocos ? 'Sí' : 'No'}</p>`;
                    }
                    detailsDiv.innerHTML = html;
                    detailsDiv.classList.add('visible');
                    this.innerHTML = 'Ocultar información &#9652;';
                })
                .catch(error => {
                    console.error('Error detalles:', error);
                    detailsDiv.innerHTML = '<p>Error al cargar.</p>';
                    detailsDiv.classList.add('visible');
                    this.innerHTML = 'Ocultar información &#9652;';
                });
        }
    }
    
    // Función para realizar la cotización
    function realizarCotizacion() {
        const cotiData = {
            id_version: cotiIdVersionInput.value,
            precio_cotizado: cotiPrecioBaseInput.value, // Usamos el precio base como cotizado
            id_cliente_rfc: cotiInputRfc.value.trim(), // Enviamos el RFC
            id_vendedor: cotiSelectVendedor.value,
            // Podríamos añadir opcionalmente info de financiamiento si quisiéramos guardarla
        };

        if (!cotiData.id_version) { alert("Error: No se ha especificado una versión."); return; }
        if (!cotiData.id_cliente_rfc) { alert("Error: Debe ingresar el RFC del cliente."); return; }
        if (!cotiData.id_vendedor) { alert("Error: Debe seleccionar un vendedor."); return; }

        btnRealizarCotizacion.disabled = true;
        btnRealizarCotizacion.textContent = 'Guardando...';

        fetch('api/realizar_cotizacion.php', { // API NUEVO
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(cotiData)
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                modalCotizacion.classList.remove('visible');
                resetFormularioCotizacion();
            }
        })
        .catch(error => {
            console.error('Error cotización:', error);
            alert("Error de conexión al guardar cotización.");
        })
        .finally(() => {
            btnRealizarCotizacion.disabled = false;
            btnRealizarCotizacion.textContent = 'Realizar cotización';
        });
    }

    // Función para realizar la venta (ya la tenías, sin cambios)
    function realizarVenta() {
        // ... (el código de realizarVenta que ya tenías) ...
         const ventaData = {
            id_version: selectVersion.value,
            vin: selectInventario.value,
            id_plazo: selectPlazosVenta.value,
            plan_financiamiento_id: document.querySelector('input[name="financiamiento"]:checked')?.value || null,
            metodo_pago: selectPagoVenta.value,
            id_vendedor: selectVendedorVenta.value,
            rfc_cliente: inputRfcVenta.value.trim(),
            id_cotizacion: inputBuscarCotizacion.value.trim() // ¡NUEVO!
        };

        if (!ventaData.id_version || !ventaData.vin) {
            alert("Error: Debe seleccionar un vehículo completo (versión, color e inventario)."); return;
        }
        if (!ventaData.id_vendedor) { alert("Error: Debe seleccionar un vendedor."); return; }
        if (!ventaData.rfc_cliente) { alert("Error: Debe ingresar el RFC del cliente."); return; }
        if (ventaData.plan_financiamiento_id && !ventaData.id_plazo) {
            alert("Error: Si seleccionó financiamiento, debe elegir un plazo."); return;
        }
        if (!ventaData.metodo_pago) { alert("Error: Debe seleccionar una forma de pago."); return; }
        
        btnRealizarVenta.disabled = true;
        btnRealizarVenta.textContent = 'Procesando...';

        fetch('api/realizar_venta.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(ventaData)
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                window.open(`generar_factura.php?id_venta=${data.id_venta}`, '_blank');
                modalVenta.classList.remove('visible');
                resetFormularioVenta();
            }
        })
        .catch(error => {
            console.error('Error fatal:', error);
            alert("Error de conexión. Revise la consola (F12).");
        })
        .finally(() => {
            btnRealizarVenta.disabled = false;
            btnRealizarVenta.textContent = 'Realizar venta';
        });
    }

/* ========================================= */
    /* === LÓGICA MODAL EDITAR CLIENTE === */
    /* ========================================= */
    
    const modalEditarCliente = document.getElementById('modalEditarCliente');
    const btnCerrarModalEditarCliente = document.getElementById('btnCerrarModalEditarCliente');
    const formEditarCliente = document.getElementById('formEditarCliente');
    const botonesEditarCliente = document.querySelectorAll('.btn-editar-cliente'); // Selecciona todos los lápices
    const editClienteMensaje = document.getElementById('editClienteMensaje');
    
    // --- 1. Abrir Modal y Llenar Datos ---
    botonesEditarCliente.forEach(boton => {
        boton.addEventListener('click', function() {
            const idCliente = this.dataset.id;
            editClienteMensaje.textContent = ''; // Limpia mensajes
            
            // Usamos Fetch para obtener los datos actuales del cliente
            fetch(`api/get_cliente_details.php?id=${idCliente}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const cliente = data.data;
                        // Llenamos el formulario
                        document.getElementById('edit_id_cliente').value = cliente.id_cliente;
                        document.getElementById('edit_nombre_cliente').value = cliente.nombre;
                        document.getElementById('edit_rfc_cliente').value = cliente.rfc;
                        document.getElementById('edit_telefono_cliente').value = cliente.telefono;
                        document.getElementById('edit_email_cliente').value = cliente.email;
                        document.getElementById('edit_score_cliente').value = cliente.score_crediticio;
                        
                        // Mostramos el modal
                        modalEditarCliente.classList.add('visible');
                    } else {
                        alert("No se pudieron cargar los datos del cliente.");
                    }
                })
                .catch(error => console.error('Error al cargar cliente:', error));
        });
    });

    // --- 2. Enviar Formulario de Edición ---
    if (formEditarCliente) {
        formEditarCliente.addEventListener('submit', function(e) {
            e.preventDefault(); // Evita que la página se recargue
            
            const formData = new FormData(this);
            const datosCliente = Object.fromEntries(formData.entries());
            
            fetch('api/update_cliente.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datosCliente)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    editClienteMensaje.style.color = 'green';
                    editClienteMensaje.textContent = data.message;
                    // Espera 2 segundos y recarga la página para ver los cambios
                    setTimeout(() => {
                        window.location.reload(); 
                    }, 2000);
                } else {
                    editClienteMensaje.style.color = 'red';
                    editClienteMensaje.textContent = data.message;
                }
            })
            .catch(error => console.error('Error al actualizar:', error));
        });
    }

    // --- 3. Cerrar Modal ---
    if (btnCerrarModalEditarCliente) {
        btnCerrarModalEditarCliente.addEventListener('click', () => {
            modalEditarCliente.classList.remove('visible');
        });
    }
    if (modalEditarCliente) {
        modalEditarCliente.addEventListener('click', (e) => {
            if (e.target === modalEditarCliente) {
                modalEditarCliente.classList.remove('visible');
            }
        });
    }
    /* ========================================= */
    /* === LÓGICA MODAL EDITAR EMPLEADO === */
    /* ========================================= */
    
    const modalEditarEmpleado = document.getElementById('modalEditarEmpleado');
    const btnCerrarModalEditarEmpleado = document.getElementById('btnCerrarModalEditarEmpleado');
    const formEditarEmpleado = document.getElementById('formEditarEmpleado');
    const botonesEditarEmpleado = document.querySelectorAll('.btn-editar-empleado'); // Selecciona todos los lápices
    const editEmpleadoMensaje = document.getElementById('editEmpleadoMensaje');
    
    // --- 1. Abrir Modal y Llenar Datos ---
    botonesEditarEmpleado.forEach(boton => {
        boton.addEventListener('click', function() {
            const idVendedor = this.dataset.id;
            editEmpleadoMensaje.textContent = ''; // Limpia mensajes
            
            fetch(`api/get_empleado_details.php?id=${idVendedor}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const empleado = data.data;
                        // Llenamos el formulario
                        document.getElementById('edit_id_vendedor').value = empleado.id_vendedor;
                        document.getElementById('edit_nombre_empleado').value = empleado.nombre;
                        document.getElementById('edit_codigo_empleado').value = empleado.codigo_empleado;
                        document.getElementById('edit_telefono_empleado').value = empleado.telefono;
                        document.getElementById('edit_email_empleado').value = empleado.email;
                        document.getElementById('edit_status_empleado').value = empleado.status;
                        
                        // Mostramos el modal
                        modalEditarEmpleado.classList.add('visible');
                    } else {
                        alert("No se pudieron cargar los datos del empleado.");
                    }
                })
                .catch(error => console.error('Error al cargar empleado:', error));
        });
    });

    // --- 2. Enviar Formulario de Edición ---
    if (formEditarEmpleado) {
        formEditarEmpleado.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const formData = new FormData(this);
            const datosEmpleado = Object.fromEntries(formData.entries());
            
            fetch('api/update_empleado.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(datosEmpleado)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    editEmpleadoMensaje.style.color = 'green';
                    editEmpleadoMensaje.textContent = data.message;
                    setTimeout(() => {
                        window.location.reload(); 
                    }, 2000);
                } else {
                    editEmpleadoMensaje.style.color = 'red';
                    editEmpleadoMensaje.textContent = data.message;
                }
            })
            .catch(error => console.error('Error al actualizar:', error));
        });
    }

    // --- 3. Cerrar Modal ---
    if (btnCerrarModalEditarEmpleado) {
        btnCerrarModalEditarEmpleado.addEventListener('click', () => {
            modalEditarEmpleado.classList.remove('visible');
        });
    }
    if (modalEditarEmpleado) {
        modalEditarEmpleado.addEventListener('click', (e) => {
            if (e.target === modalEditarEmpleado) {
                modalEditarEmpleado.classList.remove('visible');
            }
        });
    }
}); // <-- FIN DEL DOMContentLoaded PRINCIPAL