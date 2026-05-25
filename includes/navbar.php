<?php
$usuario = $_SESSION['usuario'] ?? null;
?>
<header class="sticky-top bg-white border-bottom">
  <nav class="navbar navbar-expand-lg navbar-light">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Web site</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="#biografia">Biografía</a></li>
          <li class="nav-item"><a class="nav-link" href="#habilidades">Habilidades</a></li>
          <li class="nav-item"><a class="nav-link" href="#proyectos">Proyectos</a></li>
          <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
        </ul>

        <div class="d-flex align-items-center gap-2">
          <?php if ($usuario): ?>
            <a class="btn btn-outline-dark btn-sm" href="dashboard.php">Dashboard</a>
            <a class="btn btn-dark btn-sm" href="logout.php">Salir</a>
          <?php else: ?>
            <a class="btn btn-dark btn-sm" href="login.php">Iniciar sesión</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>
</header>
