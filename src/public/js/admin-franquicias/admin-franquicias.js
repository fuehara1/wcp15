$(document).ready(function() {
    $('#select-all').on('change', function() {
        let isChecked = $(this).is(':checked');
        
        $('#franquicias-table-body input[type=checkbox]').each(function() {
            $(this).prop('checked', isChecked);
        });
    });
    $('#search-button').on('click', function() {
        let searchQuery = $('#search').val();

        if (/^\d{6,7}$/.test(searchQuery)) {
            searchQuery = searchQuery.padStart(10, '0');
            $('#search').val(searchQuery);
        }

        if (searchQuery.length >= 3) {
            $.ajax({
                url: buscarUsuariosUrl,
                method: "GET",
                data: { query: searchQuery },
                success: function(data) {
                    if (data.status === 'success') {
                        let usuario = data.usuario;
                        let franquicias = [...new Set(data.franquicias)];

                        let usuarioHtml = `
                            <div class="user-result">
                                <p><strong> Usuario encontrado:</strong> ${usuario.DOCUMENTO} - ${usuario.APELLIDO} - ${usuario.name} ${usuario.lastname} - ${usuario.email}</p>
                                <input type="hidden" name="usuario" value="${usuario.id}">
                            </div>
                            <hr>
                        `;
                        $('#usuarios-encontrados').html(usuarioHtml);
                        $('#usuario-id').val(usuario.id);
                        $('#save-button').prop('disabled', false);
                        $('#franquicias-table-body input[type=checkbox]').prop('disabled', false);
                        $('#select-all').prop('disabled', false);

                        $('#franquicias-table-body input[type=checkbox]').each(function() {
                            let franquiciaId = parseInt($(this).val());
                            let isChecked = franquicias.includes(franquiciaId);
                            $(this).prop('checked', isChecked);
                        });
                    } else {
                        $('#usuarios-encontrados').html('<p>' + data.message + '</p>');
                        $('#usuario-id').val('');
                        $('#franquicias-table-body input[type=checkbox]').prop('checked', false);
                        $('#franquicias-table-body input[type=checkbox]').prop('disabled', true);
                        $('#save-button').prop('disabled', true);
                        $('#select-all').prop('checked', false);
                        $('#select-all').prop('disabled', true);
                    }
                },
                error: function() {
                    $('#usuarios-encontrados').html('<p>Error al buscar el usuario.</p>');
                    $('#usuario-id').val('');
                    $('#franquicias-table-body input[type=checkbox]').prop('checked', false);
                    $('#franquicias-table-body input[type=checkbox]').prop('disabled', true);
                    $('#save-button').prop('disabled', true);
                    $('#select-all').prop('checked', false);
                    $('#select-all').prop('disabled', true);
                }
            });
        } else {
            $('#usuarios-encontrados').html('<p>Por favor, ingrese al menos 3 caracteres.</p>');
            $('#usuario-id').val('');
            $('#franquicias-table-body input[type=checkbox]').prop('checked', false);
            $('#franquicias-table-body input[type=checkbox]').prop('disabled', true);
            $('#save-button').prop('disabled', true);
            $('#select-all').prop('checked', false);
            $('#select-all').prop('disabled', true);
        }
    });

    function hideMessageAfterDelay(selector, delay) {
        setTimeout(function() {
            const element = $(selector);
            if (element.length) {
                element.fadeOut(600);
            }
        }, delay);
    }

    hideMessageAfterDelay('.alert-success', 5000);
    hideMessageAfterDelay('.alert-danger', 5000);
});
