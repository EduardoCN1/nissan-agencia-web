<div class="modal-overlay" id="modalVenta">
    <div class="modal-container">
        
        <div class="modal-header">
            <button class="modal-close" id="btnCerrarModal">Cerrar &times;</button>
        </div>

        <div class="modal-body">
            
            <div class="modal-column-form">

                <h3>Iniciar Venta</h3>
                <label>¿Cuenta con una cotización previa?</label>
                <div class="radio-group">
                    <input type="radio" name="tipo_venta" id="tipoVentaNo" value="directa" checked>
                    <label for="tipoVentaNo">No (Venta directa)</label>
                    <input type="radio" name="tipo_venta" id="tipoVentaSi" value="cotizacion">
                    <label for="tipoVentaSi">Sí (Usar ID de cotización)</label>
                </div>

                <div class="form-group" id="campoBuscarCotizacion" style="display: none;">
                    <label for="input_buscar_cotizacion">Buscar por ID de Cotización</label>
                    <input type="text" id="input_buscar_cotizacion" placeholder="Ej: 1">
                </div>
                
                <fieldset id="formVentaDirecta">
                    <h3>Auto</h3>
                    
                    <label for="select_tipo_carroceria">Vehículo</label>
                    <select id="select_tipo_carroceria" name="tipo_carroceria">
                        <option value="">Selección Tipo de carrocería</option>
                        <?php
                            if (!isset($conexion)) { include 'includes/conexion.php'; }
                            $sql_tipos = "SELECT * FROM tipo_vehiculo ORDER BY nombre";
                            $result_tipos = $conexion->query($sql_tipos);
                            if ($result_tipos->num_rows > 0) {
                                while($tipo = $result_tipos->fetch_assoc()) {
                                    echo '<option value="' . $tipo['id_tipo_vehiculo'] . '">' . $tipo['nombre'] . '</option>';
                                }
                            }
                        ?>
                    </select>

                    <label for="select_modelo">Modelo</label>
                    <select id="select_modelo" name="modelo" disabled>
                        <option value="">Selección Modelo</option>
                    </select>

                    <label for="select_version">Versión</label>
                    <select id="select_version" name="version" disabled>
                        <option value="">Selección Versión</option>
                    </select>

                    <label for="select_color">Color</label>
                    <select id="select_color" name="color" disabled>
                        <option value="">Selección color</option>
                    </select>

                    <label for="select_inventario">Inventario</label>
                    <select id="select_inventario" name="inventario" disabled>
                        <option value="">Selección en inventario</option>
                    </select>

                    <h3>Compra</h3>

                    <label>Financiamiento</label>
                    <div class="radio-group">
                        <input type="radio" name="financiamiento" id="plan_selectiviti" value="2">
                        <label for="plan_selectiviti">Selectiviti</label>
                        <input type="radio" name="financiamiento" id="plan_credito" value="1">
                        <label for="plan_credito">Crédito Nissan</label>
                    </div>

                    <label>Seguro de Auto (Pago Inicial)</label>
                    <div class="radio-group">
                        <input type="radio" name="seguro_venta" id="seguro_no" value="no" checked>
                        <label for="seguro_no">No (Sin seguro)</label>
                        <input type="radio" name="seguro_venta" id="seguro_si" value="si">
                        <label for="seguro_si">Sí (Añadir al pago inicial)</label>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="select_plazos">Plazos</label>
                            <select id="select_plazos" name="plazos" disabled>
                                <option value="">Selección plazos</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="select_pago">Forma de pago</label>
                            <select id="select_pago" name="pago">
                                <option value="">Selección pago</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                            </select>
                        </div>
                    </div>

                    <label for="select_vendedor">Codigo vendedor</label>
                    <select id="select_vendedor" name="vendedor">
                        <option value="">Selección</option>
                        <?php
                            $sql_vendedores = "SELECT id_vendedor, nombre, codigo_empleado FROM vendedor WHERE status = 'Activo' ORDER BY nombre";
                            $result_vendedores = $conexion->query($sql_vendedores);
                            if ($result_vendedores->num_rows > 0) {
                                while($vendedor = $result_vendedores->fetch_assoc()) {
                                    echo '<option value="' . $vendedor['id_vendedor'] . '">' . $vendedor['nombre'] . ' (' . $vendedor['codigo_empleado'] . ')</option>';
                                }
                            }
                        ?>
                    </select>
                    
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="rfc_cliente">RFC Cliente</label>
                            <input type="text" id="rfc_cliente" placeholder="Buscar">
                        </div>
                        <div class="form-group">
                            <label for="cliente_nombre">Nombre</label>
                            <input type="text" id="cliente_nombre" placeholder="Nombre" readonly>
                        </div>
                        <div class="form-group">
                            <label for="cliente_numero">Numero</label>
                            <input type="text" id="cliente_numero" placeholder="Numero" readonly>
                        </div>
                        <div class="form-group">
                            <label for="cliente_score">Score</label>
                            <input type="text" id="cliente_score" placeholder="Score" readonly>
                        </div>
                    </div>
                </fieldset> </div> <div class="modal-column-summary">
                <div class="summary-line">
                    <span>Precio Base</span>
                    <span id="resumen_precio_base">$0.00</span>
                </div>
                <div class="summary-box">
                    <label>MENSUALIDAD</label>
                    <div class="summary-monto" id="resumen_mensualidad_principal">$0.00</div>
                </div>
                <h4>RESUMEN DE VENTA</h4>
                <div class="summary-line">
                    <span>MENSUALIDAD</span>
                    <span id="resumen_mensualidad">$0.00</span>
                </div>
                <div class="summary-line">
                    <span>MONTO A FINANCIAR</span>
                    <span id="resumen_monto_financiar">$0.00</span>
                </div>
                <hr>
                <div class="summary-line">
                    <span>PAGO INICIAL</span>
                    <span id="resumen_pago_inicial">$0.00</span>
                </div>
                <div class="summary-line detail">
                    <span>Enganche</span>
                    <span id="resumen_enganche">$0.00</span>
                </div>
                <div class="summary-line detail">
                    <span>Comisión por apertura</span>
                    <span id="resumen_comision">$0.00</span>
                </div>
                <hr>
                <div class="summary-line detail">
                    <span>Seguro (Pago Inicial)</span>
                    <span id="resumen_seguro">$0.00</span>
                </div>
                <div class="summary-line detail">
                    <span>Tasa de interés</span>
                    <span id="resumen_tasa_interes">0.00%</span>
                </div>
                <div class="summary-line detail">
                    <span>Plazo</span>
                    <span id="resumen_plazo">0 meses</span>
                </div>
                <div class="summary-line detail cat">
                    <span>CAT</span>
                    <span id="resumen_cat">0.0%</span>
                </div>
                <button class="btn-rojo">Realizar venta</button>
            </div>
        </div>
    </div>
</div>