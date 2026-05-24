<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_admin();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main class="container py-5">
    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4">
      <div>
        <h1 class="h3 fw-bold mb-1">Dashboard Administrativo</h1>
        <p class="text-muted mb-0">Gestión de proyectos (CRUD) - con Fetch/JSON.</p>
      </div>
      <div>
        <a class="btn btn-outline-secondary" href="index.php">Volver al portafolio</a>
      </div>
    </div>

    <section class="card border-0 shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 fw-bold mb-3">Listado de proyectos</h2>
        <div class="table-responsive">
          <table class="table align-middle table-hover" id="tablaProyectos">
            <thead>
              <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Demo</th>
                <th>GitHub</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody id="proyectosTbody">
              <tr><td colspan="5" class="text-muted">Cargando...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <section class="card border-0 shadow-sm">
      <div class="card-body">
        <h2 class="h5 fw-bold mb-3">Crear proyecto</h2>
        <form id="formCrearProyecto" class="row g-3">
          <div class="col-12 col-md-6">
            <label class="form-label" for="titulo">Título</label>
            <input class="form-control" id="titulo" name="titulo" required maxlength="100">
          </div>

          <div class="col-12">
            <label class="form-label" for="descripcion">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required maxlength="2000"></textarea>
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="imagen">Imagen (URL o ruta)</label>
            <input class="form-control" id="imagen" name="imagen" maxlength="255">
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="demo">Enlace demo</label>
            <input class="form-control" id="demo" name="demo" maxlength="255">
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="github">Enlace GitHub</label>
            <input class="form-control" id="github" name="github" maxlength="255">
          </div>

          <div class="col-12 d-flex align-items-center justify-content-between gap-3 flex-wrap">
            <button class="btn btn-primary" type="submit">Crear</button>
            <div class="small" id="adminMsg" role="status" aria-live="polite"></div>
          </div>
        </form>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="assets/js/cookies.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/dashboard.js"></script>
</body>
</html>
