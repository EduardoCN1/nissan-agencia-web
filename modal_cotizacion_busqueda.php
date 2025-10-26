<div class="modal-overlay" id="modalBusquedaCotizacion">
    <div class="modal-container modal-busqueda-container"> 

        <div class="modal-header">
            <button class="modal-close" id="btnCerrarModalBusqueda">Cerrar &times;</button>
        </div>

        
        <div class="modal-body modal-busqueda-body"> 
            

            <div class="modal-column-form modal-busqueda-col-izq"> 
                <h3 class="modal-busqueda-titulo">Buscar Cotización</h3>

          
                <div class="form-group busqueda-input-group">
                    <label for="input_id_cotizacion_busqueda">Ingrese el ID</label>
                    <input type="text" id="input_id_cotizacion_busqueda" placeholder="Ej: 1">
                </div>

           
                <button class="btn-rojo busqueda-boton" id="btnBuscarCotizacionModal">Buscar</button>
            </div>
            
           
            <div class="modal-column-summary modal-busqueda-col-der"> 
                <h4>RESULTADO</h4>
                <div id="resultadoBusquedaCoti" class="busqueda-resultados">
                
                    <p>Ingrese un ID para buscar.</p>
                </div>
            </div>

        </div>
    </div>
</div>