<div class="modal-overlay" id="modalEditarEmpleado">
    <div class="modal-container" style="max-width: 600px;"> <div class="modal-header" id="editarEmpleadoHeader">
            <h3>Editando Empleado</h3>
            <button class="modal-close" id="btnCerrarModalEditarEmpleado">&times;</button>
        </div>

        <div class="modal-body" style="padding: 30px;">
            <form id="formEditarEmpleado">
                <input type="hidden" id="edit_id_vendedor" name="id_vendedor">
                
                <div class="form-group">
                    <label for="edit_nombre_empleado">Nombre</label>
                    <input type="text" id="edit_nombre_empleado" name="nombre" required>
                </div>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="edit_codigo_empleado">Código Empleado</label>
                        <input type="text" id="edit_codigo_empleado" name="codigo_empleado" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_telefono_empleado">Teléfono</label>
                        <input type="text" id="edit_telefono_empleado" name="telefono" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_email_empleado">Email</label>
                    <input type="email" id="edit_email_empleado" name="email" required>
                </div>

                <div class="form-group">
                    <label for="edit_status_empleado">Status</label>
                    <select id="edit_status_empleado" name="status" class="select-status-edit">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>

                <button type="submit" class="btn-rojo" style="width: 100%; margin-top: 20px;">Guardar Cambios</button>
            </form>
            <p id="editEmpleadoMensaje" class="edit-empleado-mensaje"></p>
        </div>
    </div>
</div>