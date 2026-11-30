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
                else $('#loginError').text(d.msg).show();          // mensaje genérico
            },
            error: function () { $('#loginError').text('Error de conexión').show(); }
        });
    });
});
