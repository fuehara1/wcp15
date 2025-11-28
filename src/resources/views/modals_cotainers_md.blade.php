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
 #mensajeModalTitleGenMD{
  font-family: 'Gilroy-Semibold';
  font-size: 22px;
 }
 #mensajeModalBodyGenMD{
  font-family: 'Gilroy-Medium';
  font-size: 16px;
  color: #191919;
 } 
 #mensajeModalBodyGenMD a{
  color: #152663;
  font-family: 'Gilroy-Bold';
 }
 .modal-backdrop {
  /* background-color: rgba(0, 0, 0, 1); */
  opacity: 0.7 !important;
}

  </style>
  <div class="modal rounded p-3" id="myModalGenericoMD" role="dialog" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered" id="modal-contentMD">
      <div class="modal-content" style="border-radius: 25px;">
        <div class="modal-headers border-0" style="padding-bottom: 0;">
          {{-- <h5 class="fw-bold" id="mensajeModalTitleGenMD" ></h5> --}}
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnXMD"></button>
        </div>

        <div class="modal-body" style="padding-top: 0;">
          <div class="row mb-3">
            <div class="col-12 d-flex justify-content-center">
                <h5 class="fw-bold" id="mensajeModalTitleGenMD" ></h5>
            </div>
            <div class=" ">
                <div class="col-12 d-flex justify-content-center">
                  <!-- <div class="text-center" id="mensajeModalBodyGen"></div> -->
                  <div class="col-12 text-center" id="mensajeModalBodyGenMD"></div>
                </div>
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-center border-0" id="mensajeModalFooterGenMD" style="padding-bottom:30px;">
          <div class="row mb-3">
            <div class="col-12">
              <div class="form-group">
                <button type="button" id="miBotonAceptarMD" class="btn btn-correo-primary" data-dismiss="modal">Aceptar</button>
              </div>
            </div>
          </div>

		      
        </div>
      </div>
    </div>
  </div> 
 
  <!-- END LOADING-->
  <!-- END MODALS -->
