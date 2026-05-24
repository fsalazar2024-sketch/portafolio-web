# SPECS - Arquitectura (Evaluación 3)

## Visión general
Sistema tipo **cliente-servidor**:
- **Frontend**: HTML5 + Bootstrap 5.3.8 + JS (Fetch/async-await)
- **Backend**: PHP (MySQLi) con endpoints que devuelven **JSON**
- **DB**: MySQL con tablas para usuarios (admin), proyectos, habilidades y mensajes

## Estructura de carpetas (implementada)
- `index.php` : Landing pública
- `login.php` / `logout.php` : Auth
- `dashboard.php` : Admin protegido (CRUD)
- `api/` : Endpoints JSON (proyectos, habilidades, contacto, login)
- `admin/` : Endpoints JSON para CRUD de proyectos
- `includes/` :
  - `db.php` : conexión y helpers
  - `auth.php` : sesión y protección rutas
  - `navbar.php` / `footer.php` : layout compartido
- `assets/` :
  - `css/style.css` : estilos
  - `js/app.js` : carga dinámica landing
  - `js/dashboard.js` : CRUD con Fetch/JSON
  - `js/login.js` : login con Fetch/JSON
  - `js/cookies.js` : gestión de cookies

## Flujo de datos (resumen)
1) Landing:
   - JS llama `GET api/proyectos.php` → `response.json()` → render en DOM.
   - JS llama `GET api/habilidades.php` → render en DOM.
   - Form contacto envía `POST api/contacto.php` → JSON ok/error.

2) Admin:
   - Login valida usuario en `api/login.php`.
   - `dashboard.php` llama `GET admin/listar-proyectos.php` → tabla.
   - Form CRUD:
     - Crear: `POST admin/crear-proyecto.php`
     - Editar: `POST admin/editar-proyecto.php`
     - Eliminar: `POST admin/eliminar-proyecto.php`

## Validaciones y seguridad
- Validación de sesión para admin (`require_admin()`).
- Consultas con **prepared statements** para evitar SQL injection.
- Respuestas JSON consistentes con status HTTP (400/401/403/500/405).
