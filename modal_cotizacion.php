<div class="modal-overlay" id="modalCotizacion">
    <div class="modal-container modal-cotizacion"> <div class="modal-header">
            <button class="modal-close" id="btnCerrarModalCotizacion">Cerrar &times;</button>
        </div>

        <div class="modal-body">
            
            <div class="modal-column-form">
                <h3>Generar Cotización</h3>
                
                <input type="hidden" id="coti_id_version" value="">
                <input type="hidden" id="coti_precio_base" value="">

                <p><strong>Vehículo:</strong> <span id="coti_nombre_version">Seleccione una versión</span></p>

                <label for="coti_rfc_cliente">RFC cliente</label>
                <input type="text" id="coti_rfc_cliente" placeholder="Buscar RFC cliente">
                <label>Financiamiento</label>
                <div class="radio-group">
                    <input type="radio" name="coti_financiamiento" id="coti_plan_selectiviti" value="2">
                    <label for="coti_plan_selectiviti">Selectiviti</label>
                    <input type="radio" name="coti_financiamiento" id="coti_plan_credito" value="1">
                    <label for="coti_plan_credito">Crédito Nissan</label>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="coti_select_plazos">Plazos</label>
                        <select id="coti_select_plazos" name="coti_plazos" disabled>
                            <option value="">Selección plazos</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="coti_select_pago">Tipo de pago (Enganche)</label>
                        <select id="coti_select_pago" name="coti_pago">
                            <option value="">Selección pago</option>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                        </select>
                    </div>
                </div>

                <label for="coti_select_vendedor">Codigo empleado</label>
                <select id="coti_select_vendedor" name="coti_vendedor">
                    <option value="">Buscar codigo empleado</option>
                    <?php
                        // Reutilizamos la consulta de vendedores
                        if (!isset($conexion_coti)) { // Usamos una variable diferente por si acaso
                             // Necesitamos la conexión aquí también
                             // Esta línea asume que conexion.php NO cierra la conexión
                            include 'includes/conexion.php'; 
                            $conexion_coti = $conexion; // Asigna la conexión a la variable local
                        }
                        if (isset($conexion_coti)) { // Verifica si la conexión se estableció
                           $sql_vendedores_coti = "SELECT id_vendedor, nombre, codigo_empleado FROM vendedor WHERE status = 'Activo' ORDER BY nombre";
                           $result_vendedores_coti = $conexion_coti->query($sql_vendedores_coti);
                           if ($result_vendedores_coti && $result_vendedores_coti->num_rows > 0) {
                               while($vendedor_coti = $result_vendedores_coti->fetch_assoc()) {
                                   echo '<option value="' . $vendedor_coti['id_vendedor'] . '">' . $vendedor_coti['nombre'] . ' (' . $vendedor_coti['codigo_empleado'] . ')</option>';
                               }
                           }
                           // NO cerramos la conexión aquí, se cierra al final de modelo_detalle.php
                       } else {
                           echo '<option value="">Error al conectar BD</option>';
                       }
                    ?>
                </select>
            </div>
            
            <div class="modal-column-summary">
                <img id="coti_imagen_vehiculo" src="images/placeholder.png" alt="Vehículo Cotizado" style="width:100%; height:auto; margin-bottom: 20px;">

                <div class="summary-box">
                    <label>MENSUALIDAD APROX.</label>
                    <div class="summary-monto" id="coti_resumen_mensualidad_principal">$0.00</div>
                </div>

                <h4>RESUMEN DE COTIZACIÓN</h4>
                
                <div class="summary-line">
                    <span>MENSUALIDAD</span>
                    <span id="coti_resumen_mensualidad">$0.00</span>
                </div>
                <div class="summary-line">
                    <span>MONTO A FINANCIAR</span>
                    <span id="coti_resumen_monto_financiar">$0.00</span>
                </div>

                <hr>

                <div class="summary-line">
                    <span>PAGO INICIAL</span>
                    <span id="coti_resumen_pago_inicial">$0.00</span>
                </div>
                <div class="summary-line detail">
                    <span>Enganche</span>
                    <span id="coti_resumen_enganche">$0.00</span>
                </div>
                <div class="summary-line detail">
                    <span>Comisión por apertura</span>
                    <span id="coti_resumen_comision">$0.00</span>
                </div>

                <hr>

                <div class="summary-line detail">
                    <span>Tasa de interés</span>
                    <span id="coti_resumen_tasa_interes">0.00%</span>
                </div>
                <div class="summary-line detail">
                    <span>Plazo</span>
                    <span id="coti_resumen_plazo">0 meses</span>
                </div>
                <div class="summary-line detail cat">
                    <span>CAT</span>
                    <span id="coti_resumen_cat">0.0%</span>
                </div>
                
                <button class="btn-rojo" id="btnRealizarCotizacion">Realizar cotización</button>
            </div>
        </div>
    </div>
</div>