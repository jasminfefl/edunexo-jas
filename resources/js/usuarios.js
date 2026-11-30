$(document).ready(function () {
    if (!$('#tablaUsuarios').length) return;
    const esAdmin = (ROL === 'admin');
    const T = $.fn.dataTable.render.text();            
    const generos = { F: 'Femenino', M: 'Masculino', Otro: 'Otro' };
    // casi como el Validator::PASS_RE en PHP: 8+ caracteres, 1 mayúscula, 1 número, 1 especial
    const passRe = /^(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/;

    const columnas = [
        { data: 'telefono', render: T },
        { data: 'nombre', render: T },
        { data: 'apellido_paterno', render: T },
        { data: 'apellido_materno', render: T },
        { data: 'genero', render: function (g) { return $('<div>').text(generos[g] || g).html(); } },
        { data: 'usuario', render: T },
        { data: 'level', render: function (l) { return '<span class="badge jp-badge jp-' + $('<div>').text(l).html() + '">' + $('<div>').text(l).html() + '</span>'; } }
    ];
    if (esAdmin) columnas.push({
        data: null, orderable: false, searchable: false,
        render: function () {
            return '<button class="btn btn-sm btn-outline-primary btn-editar">Editar</button> ' +
                   '<button class="btn btn-sm btn-outline-danger btn-eliminar">Eliminar</button>';
        }
    });

    // Data_table con paginación; los datos vienen de usuarios/listar (filtrados por rol en el servidor)
    const dt = $('#tablaUsuarios').DataTable({
        ajax: { url: BASE_URL + '/usuarios/listar', dataSrc: 'data' },
        columns: columnas,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        paging: true,
        language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json' }
    });

    if (!esAdmin) return;      // el resto es solo del administrador

    const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
    function limpiar() {
        $('#formUsuario')[0].reset(); $('#uId').val(''); $('#uTel').prop('readonly', false); $('#uError').hide(); $('#uPreview').text('');
    }
    $(document).on('input', '#uTel', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        if (!$('#uId').val()) $('#uPreview').text(this.value.length >= 4 ? 'Usuario de acceso: ' + this.value.slice(-4) : '');
    });

    $('#btnNuevo').on('click', function () {
        limpiar(); $('#tituloModal').text('Nuevo usuario'); $('#uPwNota').text(''); modal.show();
    });

    $('#tablaUsuarios tbody').on('click', '.btn-editar', function () {
        const u = dt.row($(this).closest('tr')).data(); limpiar();
        $('#tituloModal').text('Editar usuario'); $('#uPwNota').text('(vacía = no cambiar)');
        $('#uId').val(u.id); $('#uTel').val(u.telefono).prop('readonly', true);
        $('#uCorreo').val(u.correo); $('#uNombre').val(u.nombre); $('#uAp').val(u.apellido_paterno); $('#uAm').val(u.apellido_materno);
        $('#uGenero').val(u.genero); $('#uLevel').val(u.level);
        modal.show();
    });

    $('#btnGuardarUsuario').on('click', function () {
        const editando = $('#uId').val() !== '';
        const nameRe = /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ][A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s'.-]{1,49}$/;
        const d = {
            id: $('#uId').val(), telefono: $('#uTel').val().trim(), correo: $('#uCorreo').val().trim(),
            nombre: $('#uNombre').val().trim(), apellido_paterno: $('#uAp').val().trim(), apellido_materno: $('#uAm').val().trim(),
            genero: $('#uGenero').val(), level: $('#uLevel').val(),
            password: $('#uPw').val(), password_confirm: $('#uPw2').val(), csrf: CSRF
        };
        let err = '';
        if (!editando && !/^\d{10}$/.test(d.telefono)) err = 'El teléfono debe tener 10 dígitos';
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.correo)) err = 'Correo inválido';
        else if (!nameRe.test(d.nombre) || !nameRe.test(d.apellido_paterno) || !nameRe.test(d.apellido_materno)) err = 'Revisa nombre y apellidos';
        else if (!d.genero) err = 'Selecciona un género';
        else if ((!editando || d.password !== '') && !passRe.test(d.password)) err = 'La contraseña debe tener mínimo 8 caracteres, una mayúscula, un número y un carácter especial';
        else if (d.password !== d.password_confirm) err = 'Las contraseñas no coinciden';
        if (err) { $('#uError').text(err).show(); return; }

        $.ajax({
            type: 'POST', dataType: 'json', data: d,
            url: BASE_URL + (editando ? '/usuarios/actualizar' : '/usuarios/guardar'),
            success: function (r) {
                if (r.ok) { modal.hide(); dt.ajax.reload(null, false); Swal.fire({ icon: 'success', text: r.msg }); }
                else $('#uError').text(r.msg).show();
            },
            error: function () { $('#uError').text('Error de conexión').show(); }
        });
    });

    $('#tablaUsuarios tbody').on('click', '.btn-eliminar', function () {
        const u = dt.row($(this).closest('tr')).data();
        Swal.fire({ icon: 'warning', text: '¿Eliminar al usuario ' + u.usuario + ' (' + u.nombre + ')?', showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar' })
        .then(function (res) {
            if (!res.isConfirmed) return;
            $.post(BASE_URL + '/usuarios/eliminar', { id: u.id, csrf: CSRF }, function (r) {
                if (r.ok) dt.ajax.reload(null, false);
                Swal.fire({ icon: r.ok ? 'success' : 'error', text: r.msg });
            }, 'json');
        });
    });
});