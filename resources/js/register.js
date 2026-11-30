$(document).ready(function () {
    const nameRe = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{1,49}$/;
    const passRe = /^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;
    const PASS_MSG = 'Mínimo 8 caracteres, una mayúscula, un número y un carácter especial';

    $('#inputPhone').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        $('#userPreview').text(this.value.length >= 4 ? 'Tu usuario será: ' + this.value.slice(-4) : '');
        $('#inputUserShow').val(this.value.length >= 4 ? this.value.slice(-4) : '');
    });

    $('#btnRegister').off('click').on('click', function (e) {
        e.preventDefault();
        const v = {
            telefono: $('#inputPhone').val().trim(), correo: $('#inputEmail').val().trim(),
            nombre: $('#inputName').val().trim(), apellido_paterno: $('#inputAp').val().trim(), apellido_materno: $('#inputAm').val().trim(),
            genero: $('#inputGender').val(), password: $('#inputPassword').val(), password_confirm: $('#inputCPassword').val()
        };
        let valid = true;
        function chk(cond, help, msg) { $(help).text(cond ? '' : msg); if (!cond) valid = false; }
        chk(/^\d{10}$/.test(v.telefono), '#phoneHelp', 'El teléfono debe tener 10 dígitos');
        chk(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.correo), '#emailHelp', 'Correo inválido');
        chk(nameRe.test(v.nombre), '#nameHelp', 'Nombre inválido');
        chk(nameRe.test(v.apellido_paterno), '#apHelp', 'Apellido paterno inválido');
        chk(nameRe.test(v.apellido_materno), '#amHelp', 'Apellido materno inválido');
        chk(v.genero !== '', '#genderHelp', 'Selecciona un género');
        chk(passRe.test(v.password), '#passHelp', PASS_MSG);
        chk(v.password === v.password_confirm, '#cpassHelp', 'Las contraseñas no coinciden');
        if (!valid) return;

        v.csrf = CSRF;
        $.ajax({
            type: 'POST', url: BASE_URL + '/user/guardar', dataType: 'json', data: v,
            success: function (d) {
                Swal.fire({ icon: d.ok ? 'success' : 'error', text: d.msg }).then(function () {
                    if (d.ok) window.location.href = BASE_URL + '/user/auth';
                });
            },
            error: function () { Swal.fire({ icon: 'error', text: 'Error de conexión' }); }
        });
    });

    // Ojitos para registro - los 2 campos
    const ojoAbierto = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>';
    const ojoCerrado = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.7a2.5 2.5 0 0 1-3.55-3.197l.99.99a1.5 1.5 0 0 0 1.57 1.57l.99.99z"/><line x1="2" y1="2" x2="14" y2="14" stroke="#0d6efd" stroke-width="1.5"/>';

    function togglePass(btnId, inputId, iconoId) {
        $(btnId).off('click').on('click', function () {
            let input = $(inputId);
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                $(iconoId).html(ojoCerrado);
            } else {
                input.attr('type', 'password');
                $(iconoId).html(ojoAbierto);
            }
        });
    }

    togglePass('#btnVerPass', '#inputPassword', '#iconoOjo');
    togglePass('#btnVerPass2', '#inputCPassword', '#iconoOjo2');
});
