<!DOCTYPE html>
<html lang="es">
<head>
<?php
include ROOT_PATH . '/resources/template/header.php';
foreach (($styles ?? []) as $s) echo '<link rel="stylesheet" href="' . e($s) . '">' . "\n";
?>
</head>
<body class="jp-body">
<nav class="navbar navbar-expand-md jp-nav">
  <div class="container">
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/">
      <img src="<?php echo BASE_URL; ?>/resources/img/logo.svg" width="34" height="34" alt="">
      <span>EduNexo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
      <?php if (Auth::check()): ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/usuarios">Directorio</a></li>
        <li class="nav-item"><span class="badge jp-badge jp-<?php echo e(Auth::role()); ?>"><?php echo e(Auth::role()); ?></span></li>
        <li class="nav-item"><span class="nav-link"><?php echo e($_SESSION['nombre']); ?></span></li>
        <li class="nav-item"><a class="btn btn-sm btn-light" href="<?php echo BASE_URL; ?>/logout.php">Cerrar sesión</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/login.php">Iniciar sesión</a></li>
        <li class="nav-item"><a class="btn btn-sm btn-light" href="<?php echo BASE_URL; ?>/register.php">Registrarme</a></li>
      <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container jp-main"><?php echo $content; ?></main>
<?php
include ROOT_PATH . '/resources/template/footer.php';
include ROOT_PATH . '/resources/template/script.php';
foreach (($scripts ?? []) as $s) echo '<script src="' . e($s) . '"></script>' . "\n";
?>
</body>
</html>