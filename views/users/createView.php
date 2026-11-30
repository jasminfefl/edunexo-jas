<?php $titulo = 'Registro'; $scripts = [BASE_URL . '/resources/js/register.js']; ?>
<div class="row justify-content-center"><div class="col-lg-8">
  <div class="card jp-card p-4">
    <h3 class="jp-title mb-1">Crear cuenta</h3>
    <p class="jp-hint">Tu usuario serán los últimos 4 dígitos de tu celular. Tu nivel inicial es <strong>student</strong>.</p>
    <form autocomplete="off">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Teléfono (10 dígitos)</label>
          <input id="inputPhone" class="form-control" maxlength="10" inputmode="numeric">
          <span class="jp-hint" id="userPreview"></span><br><span class="text-danger small" id="phoneHelp"></span></div>
        <div class="col-md-6"><label class="form-label">Correo</label>
          <input id="inputEmail" type="email" class="form-control" maxlength="100"><span class="text-danger small" id="emailHelp"></span></div>
        <div class="col-md-4"><label class="form-label">Nombre(s)</label>
          <input id="inputName" class="form-control" maxlength="50"><span class="text-danger small" id="nameHelp"></span></div>
        <div class="col-md-4"><label class="form-label">Apellido paterno</label>
          <input id="inputAp" class="form-control" maxlength="50"><span class="text-danger small" id="apHelp"></span></div>
        <div class="col-md-4"><label class="form-label">Apellido materno</label>
          <input id="inputAm" class="form-control" maxlength="50"><span class="text-danger small" id="amHelp"></span></div>
        <div class="col-md-4"><label class="form-label">Género</label>
          <select id="inputGender" class="form-select"><option value="">Selecciona...</option>
            <option value="F">Femenino</option><option value="M">Masculino</option><option value="Otro">Otro</option></select>
          <span class="text-danger small" id="genderHelp"></span></div>
        <!-- Nivel: se muestra pero está deshabilitado; el servidor siempre asigna "student" -->
        <div class="col-md-4"><label class="form-label">Nivel (level)</label>
          <input id="inputLevel" class="form-control" value="Student" disabled>
          <span class="jp-hint">Asignado automáticamente</span></div>
        <div class="col-md-4"><label class="form-label">Usuario (pkUser)</label>
          <input class="form-control" id="inputUserShow" placeholder="Últimos 4 dígitos" disabled></div>
        <div class="col-md-6"><label class="form-label">Contraseña</label>
          <input type="password" id="inputPassword" class="form-control">
          <span class="jp-hint">Mínimo 8 caracteres, una mayúscula, un número y un carácter especial.</span><br>
          <span class="text-danger small" id="passHelp"></span></div>
        <div class="col-md-6"><label class="form-label">Confirmar contraseña</label>
          <input type="password" id="inputCPassword" class="form-control"><span class="text-danger small" id="cpassHelp"></span></div>
      </div>
      <button id="btnRegister" class="btn jp-btn mt-4">Registrarme</button>
      <a class="btn btn-link mt-4" href="<?php echo BASE_URL; ?>/login.php">Ya tengo cuenta</a>
    </form>
  </div>
</div></div>
