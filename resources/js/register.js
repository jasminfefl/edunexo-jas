$(document).ready(function () {
    const nameRe = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{1,49}$/;
    // igual que Validator::PASS_RE en PHP: 8+ caracteres, 1 mayúscula, 1 número, 1 especial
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
});