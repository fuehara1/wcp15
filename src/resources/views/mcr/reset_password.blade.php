<div class="modal fade rounded p-3" id="resetPassword-modal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content tamanioModal" style="border-radius: 25px;background-color:#fafafa">
            <div class="modal-header justify-content-end border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body paddingModalBody" >
                <div class="container-fluid">
                    <div class="row">
                        <div class="panel panel-default">
                        <div class="panel-heading" >
                            <div style="text-align:center">
                            <h3 class="tituloModal">Reestablecer contraseña</h3>
                            </div>
                            <div class="alert alert-danger align-items-center" style="display: none;" id="error-mensaje-reset" role="alert">
                                <div id="error-mensaje-reset-content">
                                    
                                </div>
                            </div>
                            <span class="centrarDiv py-3 contenidoModal" style="text-align:center;font-size:15px">
                            Por favor, ingresá tu correo electrónico y te enviaremos un enlace para que puedas reestablecer tu contraseña.
                            </span>
                        </div>
                        <div class="text-align:center panel-body">
                            
                            <form class="form-horizontal" id="form-reset-password" role="form" method="POST" onsubmit="return false;">
                            {{ csrf_field() }}
                            <input type="hidden" name="token" value="<?php if (isset($token)) echo $token; ?>">
                                <div class="form-group centrarDiv">
                                    <div class="col-md-10">
                                        <input id="email" type="email" class="form-control" name="email" value="" placeholder="Correo electrónico" required="Coloque el email">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-12 m-2 text-center py-3">
                                        <button id="btn-reset-password" onclick="ResetPassword()"  type="submit" class="btn btn-correo-primary px-5 rounded-pill text-correo-1">Enviar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  reset modal complete card  -->
<div class="modal fade rounded p-3" id="reset-modal-complete" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content tamanioModal" style="border-radius: 25px;background-color:#fafafa">
            <div class="modal-header justify-content-end border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body paddingModalBody">
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-center">
                        <h3 class="tituloModal" id="mensaje-reset-header">Correo enviado exitosamente</h3>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-12 d-flex justify-content-center contenidoModal" >
                        <p id="mensaje-reset-content" class="text-center" style="font-size: 15px;">¡Listo! Te enviamos un enlace para que reestablezcas tu contraseña. Recordá revisar la carpeta de spam o correo no deseado.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 d-flex justify-content-center">
                        <span style="font-size: 24px; font-family:'Gilroy-Regular">¿Aún no lo has recibido?</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <div class="row mb-5">
                    <div class="col">
                        <div class="form-group">
                            <button id="btn-resend-email-reset" type="button" class="btn btn-correo-primary px-4 rounded-pill text-correo-1" onclick="ResetPassword()">
                                Reenviar correo
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

