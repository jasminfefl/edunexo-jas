$(document).ready(function () {
    $('#btnLogin').off('click').on('click', function (e) {
        e.preventDefault();
        let usuario = $('#inputUsuario').val().trim();
        let pass = $('#inputPassword').val();
        let valid = true;
        $('#loginError').hide();
        if (usuario === '') { $('#userHelp').text('El usuario es obligatorio'); valid = false; } else { $('#userHelp').text(''); }
        if (pass === '')    { $('#passHelp').text('La contraseña es obligatoria'); valid = false; } else { $('#passHelp').text(''); }
        if (!valid) return;

        $.ajax({
            type: 'POST', url: BASE_URL + '/user/login', dataType: 'json',
            data: { usuario: usuario, password: pass, csrf: CSRF },
            success: function (d) {
                if (d.ok) window.location.href = d.redirect;
                else $('#loginError').text(d.msg).show();
            },
            error: function () { $('#loginError').text('Error de conexión').show(); }
        });
    });

    // Ojito para ver / ocultar contraseña
    const ojoAbierto = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>';
    const ojoCerrado = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.7a2.5 2.5 0 0 1-3.55-3.197l.99.99a1.5 1.5 0 0 0 1.57 1.57l.99.99z"/><line x1="2" y1="2" x2="14" y2="14" stroke="#0d6efd" stroke-width="1.5"/>';

    $('#btnVerPass').off('click').on('click', function () {
        let input = $('#inputPassword');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            $('#iconoOjo').html(ojoCerrado);
        } else {
            input.attr('type', 'password');
            $('#iconoOjo').html(ojoAbierto);
        }
    });
});
