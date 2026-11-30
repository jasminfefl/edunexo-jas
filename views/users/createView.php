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
        <div class="col-md-4"><label class="form-label">Nivel (level)</label>
          <input id="inputLevel" class="form-control" value="Student" disabled>
          <span class="jp-hint">Asignado automáticamente</span></div>
        <div class="col-md-4"><label class="form-label">Usuario (pkUser)</label>
          <input class="form-control" id="inputUserShow" placeholder="Últimos 4 dígitos" disabled></div>
        <div class="col-md-6"><label class="form-label">Contraseña</label>
          <div class="position-relative">
            <input type="password" id="inputPassword" class="form-control" style="padding-right: 45px;">
            <button type="button" id="btnVerPass" class="btn position-absolute top-50 end-0 translate-middle-y" style="border:none; background:none; box-shadow:none; padding: 0 10px;">
              <svg id="iconoOjo" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#0d6efd" viewBox="0 0 16 16">
                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
              </svg>
            </button>
          </div>
          <span class="jp-hint">Mínimo 8 caracteres, una mayúscula, un número y un carácter especial.</span><br>
          <span class="text-danger small" id="passHelp"></span></div>
        <div class="col-md-6"><label class="form-label">Confirmar contraseña</label>
          <div class="position-relative">
            <input type="password" id="inputCPassword" class="form-control" style="padding-right: 45px;">
            <button type="button" id="btnVerPass2" class="btn position-absolute top-50 end-0 translate-middle-y" style="border:none; background:none; box-shadow:none; padding: 0 10px;">
              <svg id="iconoOjo2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#0d6efd" viewBox="0 0 16 16">
                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
              </svg>
            </button>
          </div>
          <span class="text-danger small" id="cpassHelp"></span></div>
      </div>
      <button id="btnRegister" class="btn jp-btn mt-4">Registrarme</button>
      <a class="btn btn-link mt-4" href="<?php echo BASE_URL; ?>/login.php">Ya tengo cuenta</a>
    </form>
  </div>
</div></div>
<script>
(function(){
  var ojoAbierto = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>';
  var ojoCerrado = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l.708.709z"/><path d="M11.297 9.7a2.5 2.5 0 0 1-3.55-3.197l.99.99a1.5 1.5 0 0 0 1.57 1.57l.99.99z"/><line x1="2" y1="2" x2="14" y2="14" stroke="#0d6efd" stroke-width="1.5"/>';
  function ponerOjo(btnId, inputId, iconoId){
    var btn = document.getElementById(btnId);
    var input = document.getElementById(inputId);
    var icono = document.getElementById(iconoId);
    if(!btn || !input || !icono) return;
    btn.addEventListener('click', function(){
      if(input.type === 'password'){ input.type = 'text'; icono.innerHTML = ojoCerrado; }
      else { input.type = 'password'; icono.innerHTML = ojoAbierto; }
    });
  }
  ponerOjo('btnVerPass', 'inputPassword', 'iconoOjo');
  ponerOjo('btnVerPass2', 'inputCPassword', 'iconoOjo2');
})();
</script>
