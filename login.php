<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['usuario'])) {
  header('Location: dashboard.php');
  exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Iniciar sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<main class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h4 fw-bold mb-3">Iniciar sesión</h1>
          <form id="loginForm">
            <div class="mb-3">
              <label class="form-label" for="usuario">Usuario</label>
              <input class="form-control" id="usuario" name="usuario" required maxlength="50" autocomplete="username">
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Contraseña</label>
              <input class="form-control" id="password" name="password" type="password" required maxlength="255" autocomplete="current-password">
            </div>

            <div class="d-flex gap-2 align-items-center flex-wrap">
              <button class="btn btn-primary" type="submit">Entrar</button>
              <div class="text-danger small" id="loginErr" role="alert" aria-live="polite"></div>
            </div>
          </form>
          <div class="text-muted small mt-3">
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

<script src="assets/js/login.js"></script>
<script src="assets/js/cookies.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
