<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Portafolio Profesional</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main class="container py-5">
    <section class="hero mb-4">
      <article class="w-100">
        <div class="row align-items-center g-4">
          <div class="col-12 col-lg-7">
            <h1 class="display-5 fw-bold mb-3">Felipe Salazar</h1>
            <p class="lead text-muted mb-4">
              Descripción personal/profesional breve. Aquí puedes contar tu enfoque, logros y
              qué tipo de proyectos te interesa realizar.
            </p>
            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-primary" href="#proyectos">Ver proyectos</a>
              <a class="btn btn-outline-secondary" href="#contacto">Contactar</a>
            </div>
          </div>

          <div class="col-12 col-lg-5">
            <div class="card shadow-sm border-0">
              <div class="card-body text-center p-4">
                <div class="profile-avatar mx-auto mb-3" aria-label="Avatar"></div>
                <h5 class="fw-semibold mb-1">Tu nombre</h5>
                <p class="text-muted mb-0">Frontend • Backend • Datos</p>
              </div>
            </div>
          </div>
        </div>
      </article>
    </section>

    <section id="biografia" class="mb-5">
      <article>
        <h2 class="h3 fw-bold mb-3">Biografía</h2>
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <p class="mb-0">
              Presentación breve sobre ti. Puedes agregar experiencia, formación, habilidades blandas y
              objetivos profesionales.
            </p>
          </div>
        </div>
      </article>
    </section>

    <section id="habilidades" class="mb-5">
      <article>
        <h2 class="h3 fw-bold mb-3">Habilidades y Tecnologías</h2>
        <div class="row g-3" id="habilidadesGrid"></div>
      </article>
    </section>

    <section id="proyectos" class="mb-5">
      <article>
        <h2 class="h3 fw-bold mb-3">Proyectos Realizados</h2>
        <div class="row g-4" id="proyectosGrid"></div>
      </article>
    </section>

    <section id="github" class="mb-5">
      <h2 class="h3 fw-bold mb-3">Proyectos en GitHub</h2>
      <div class="row g-4" id="github-proyectos"></div>
    </section>

    <section id="contacto" class="mb-5">
      <article>
        <h2 class="h3 fw-bold mb-3">Formulario de contacto</h2>

        <form id="contactoForm" class="card border-0 shadow-sm p-3 p-md-4">
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label" for="nombre">Nombre</label>
              <input class="form-control" id="nombre" name="nombre" required maxlength="100">
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label" for="correo">Correo</label>
              <input class="form-control" id="correo" name="correo" type="email" required maxlength="100">
            </div>

            <div class="col-12">
              <label class="form-label" for="asunto">Asunto</label>
              <input class="form-control" id="asunto" name="asunto" required maxlength="100">
            </div>

            <div class="d-flex gap-2 flex-wrap">
              <a class="btn btn-primary" href="#proyectos">Ver proyectos</a>
              <a class="btn btn-outline-secondary" href="#contacto">Contactar</a>
              <a class="btn btn-outline-success" href="assets/docs/cv.pdf" download>📄 Descargar CV</a>
            </div>

            <div class="col-12">
              <label class="form-label" for="mensaje">Mensaje</label>
              <textarea class="form-control" id="mensaje" name="mensaje" rows="4" required maxlength="2000"></textarea>
            </div>

            <div class="col-12 d-flex align-items-center justify-content-between gap-3 flex-wrap">
              <button class="btn btn-primary" type="submit">Enviar</button>
              <div class="text-success small" id="contactoOk" role="status" aria-live="polite"></div>
              <div class="text-danger small" id="contactoErr" role="alert" aria-live="assertive"></div>
            </div>
          </div>
        </form>
      </article>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>

  <script src="assets/js/cookies.js"></script>
  <script src="assets/js/app.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
