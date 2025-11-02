<div class="modal-overlay" id="modalEditarCliente">
    <div class="modal-container" style="max-width: 600px;">
        
        <div class="modal-header" id="editarClienteHeader"> <h3>Editando Cliente</h3>
            <button class="modal-close" id="btnCerrarModalEditarCliente">&times;</button>
        </div>

        <div class="modal-body" style="padding: 30px;">
            <form id="formEditarCliente">
                <input type="hidden" id="edit_id_cliente" name="id_cliente">
                
                <div class="form-group">
                    <label for="edit_nombre_cliente">Nombre</label>
                    <input type="text" id="edit_nombre_cliente" name="nombre" required>
                </div>
                
                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="edit_rfc_cliente">RFC</label>
                        <input type="text" id="edit_rfc_cliente" name="rfc" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_telefono_cliente">Teléfono</label>
                        <input type="text" id="edit_telefono_cliente" name="telefono" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="edit_email_cliente">Email</label>
                    <input type="email" id="edit_email_cliente" name="email" required>
                </div>

                <div class="form-group">
                    <label for="edit_score_cliente">Score Crediticio</label>
                    <input type="number" id="edit_score_cliente" name="score_crediticio">
                </div>

                <button type="submit" class="btn-rojo" style="width: 100%; margin-top: 20px;">Guardar Cambios</button>
            </form>
            
            <p id="editClienteMensaje" class="edit-cliente-mensaje"></p>
        </div>
    </div>
</div>