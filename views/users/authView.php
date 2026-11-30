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
          <input type="password" id="inputPassword" class="form-control">
          <span class="text-danger small" id="passHelp"></span></div>
        <button id="btnLogin" class="btn jp-btn w-100">Entrar</button>
        <p class="text-center mt-3 mb-0 small">¿No tienes cuenta? <a href="<?php echo BASE_URL; ?>/register.php">Regístrate</a></p>
      </form>
    </div>
  </div>
</div>