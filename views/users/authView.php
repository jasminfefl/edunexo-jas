<?php $titulo = 'Iniciar sesión'; $scripts = [BASE_URL . '/resources/js/login.js']; ?>
<div class="row align-items-center g-4">
  <div class="col-lg-6 d-none d-lg-block"><img class="jp-hero" src="<?php echo BASE_URL; ?>/resources/img/hero.svg" alt="EduNexo"></div>
  <div class="col-lg-5 offset-lg-1">
    <div class="card jp-card p-4">
      <h3 class="jp-title mb-1">Bienvenido a EduNexo</h3>
      <p class="jp-hint">Entra con tu usuario y contraseña.</p>
      <div class="alert alert-danger" id="loginError" style="display:none"></div>
      <form autocomplete="off">
        <div class="mb-3"><label class="form-label" for="inputUsuario">Usuario</label>
          <input id="inputUsuario" class="form-control" maxlength="10" inputmode="numeric" placeholder="Ej. 9692">
          <span class="text-danger small" id="userHelp"></span></div>
        <div class="mb-3"><label class="form-label" for="inputPassword">Contraseña</label>
          <div class="position-relative">
            <input type="password" id="inputPassword" class="form-control" style="padding-right: 45px;">
            <button type="button" id="btnVerPass" class="btn position-absolute top-50 end-0 translate-middle-y" style="border:none; background:none; box-shadow:none; padding: 0 10px;">
              <svg id="iconoOjo" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#0d6efd" viewBox="0 0 16 16">
                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>
              </svg>
            </button>
          </div>
          <span class="text-danger small" id="passHelp"></span></div>
        <button id="btnLogin" class="btn jp-btn w-100">Entrar</button>
        <p class="text-center mt-3 mb-0 small">¿No tienes cuenta? <a href="<?php echo BASE_URL; ?>/register.php">Regístrate</a></p>
      </form>
    </div>
  </div>
</div>
