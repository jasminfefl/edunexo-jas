<?php
$titulo  = 'Directorio';
$styles  = ['https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css'];
$scripts = ['https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js', BASE_URL . '/resources/js/usuarios.js'];
$esAdmin = Auth::role() === 'admin';
$alcance = ['admin' => 'todos los usuarios (students y teachers)', 'teacher' => 'los usuarios de nivel teacher', 'student' => 'los usuarios de nivel student'][Auth::role()];
?>
<div class="card jp-card p-3 mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h4 class="jp-title mb-0">Hola, <?php echo e($yo['nombre'] . ' ' . $yo['apellido_paterno']); ?></h4>
      <span class="jp-hint">Usuario <strong><?php echo e($yo['usuario']); ?></strong> &middot; Puedes consultar <?php echo e($alcance); ?>.
      <?php echo $esAdmin ? 'Eres el único con permiso de guardar, editar y eliminar.' : 'Tu acceso es de solo lectura.'; ?></span>
    </div>
    <?php if ($esAdmin): ?><button id="btnNuevo" class="btn jp-btn">+ Nuevo usuario</button><?php endif; ?>
  </div>
</div>

<div class="card jp-card p-3">
  <table id="tablaUsuarios" class="display" style="width:100%">
    <thead><tr>
      <th>Teléfono</th><th>Nombre</th><th>Apellido paterno</th><th>Apellido materno</th><th>Género</th><th>Usuario</th><th>Level</th>
      <?php if ($esAdmin): ?><th>Acciones</th><?php endif; ?>
    </tr></thead>
  </table>
</div>

<?php if ($esAdmin): ?>
<div class="modal fade" id="modalUsuario" tabindex="-1">
  <div class="modal-dialog modal-lg"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="tituloModal">Usuario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="alert alert-danger" id="uError" style="display:none"></div>
      <form id="formUsuario" autocomplete="off"><input type="hidden" id="uId">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Teléfono</label><input id="uTel" class="form-control" maxlength="10" inputmode="numeric">
            <span class="jp-hint" id="uPreview"></span></div>
          <div class="col-md-6"><label class="form-label">Correo</label><input id="uCorreo" type="email" class="form-control"></div>
          <div class="col-md-4"><label class="form-label">Nombre(s)</label><input id="uNombre" class="form-control"></div>
          <div class="col-md-4"><label class="form-label">Apellido paterno</label><input id="uAp" class="form-control"></div>
          <div class="col-md-4"><label class="form-label">Apellido materno</label><input id="uAm" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Género</label><select id="uGenero" class="form-select"><option value="">Selecciona...</option><option value="F">Femenino</option><option value="M">Masculino</option><option value="Otro">Otro</option></select></div>
          <div class="col-md-6"><label class="form-label">Level</label><select id="uLevel" class="form-select"><option value="student">student</option><option value="teacher">teacher</option><option value="admin">admin</option></select></div>
          <div class="col-md-6"><label class="form-label">Contraseña <small id="uPwNota" class="text-muted"></small></label><input id="uPw" type="password" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Confirmar contraseña</label><input id="uPw2" type="password" class="form-control"></div>
        </div>
      </form>
    </div>
    <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Cancelar</button><button id="btnGuardarUsuario" class="btn jp-btn">Guardar</button></div>
  </div></div>
</div>
<?php endif; ?>
