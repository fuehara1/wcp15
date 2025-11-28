  <!-- MODALS GENERICOS -->
  <style>
    .modal-headers {
      text-align: right;
  display: -ms-flexbox;
  display: flex;
  -ms-flex-align: start;
  align-items: flex-start;
  -ms-flex-pack: justify;
  justify-content: flex-end;
  padding: 1rem;
  border-bottom: 1px solid #e9ecef;
  border-top-left-radius: 0.3rem;
  border-top-right-radius: 0.3rem;
}
 #mensajeModalTitleGen{
  font-family: 'Gilroy-Semibold';
  font-size: 22px;
 }
 #mensajeModalBodyGen{
  font-family: 'Gilroy-Medium';
  font-size: 16px;
  color: #191919;
 } 
 #mensajeModalBodyGen a{
  color: #152663;
  font-family: 'Gilroy-Bold';
 }
 .modal-backdrop {
  /* background-color: transparent; */
  opacity: 0.7 !important;
}

  </style>
  <div class="modal {{$fade}} rounded p-3" id="myModalGenerico" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog {{$size}} modal-dialog-centered" id="modal-content">
      <div class="modal-content" style="border-radius: 25px;">
        <div class="modal-headers border-0" style="padding-bottom: 0;">
          {{-- <h5 class="fw-bold" id="mensajeModalTitleGen" ></h5> --}}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnX"></button>
        </div>

        <div class="modal-body" style="padding-top: 0;">
          <div class="row mb-3">
            <div class="col-12 d-flex justify-content-center">
                <h5 class="fw-bold" id="mensajeModalTitleGen" ></h5>
            </div>
            <div class=" ">
                <div class="col-12 d-flex justify-content-center">
                  <!-- <div class="text-center" id="mensajeModalBodyGen"></div> -->
                  <div class="col-12 text-center" id="mensajeModalBodyGen"></div>
                </div>
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-center border-0" id="mensajeModalFooterGen" style="padding-bottom:30px;">
          <div class="row mb-3">
            <div class="col-12">
              <div class="form-group">
                <button type="button" id="miBotonAceptar" class="btn btn-correo-primary" data-dismiss="modal">Aceptar</button>
              </div>
            </div>
          </div>

		      
        </div>
      </div>
    </div>
  </div> 
  <!-- MODAL LOADING -->
  <div class="modal fade rounded p-3" id="modalLoading" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content" style="border-radius: 25px;">
        <div class="modal-body">
          <h4 class="modal-title text-center" id="msgLoading">Cargando...</h4>
          <div id="dvLoading" class="text-center">
          </div>
		</div>
      </div>
    </div>
  </div>
  <script>
    
  </script>
  <!-- END LOADING-->
  <!-- END MODALS -->
