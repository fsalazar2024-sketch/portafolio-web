# Portafolio Web Profesional Autoadministrable (Evaluación N°3)

## Demo en Producción
- URL demo: **(completa con tu link de producción en `teclab.uct.cl/~usuario/`)**

## Requisitos
- PHP (con mysqli habilitado)
- MySQL
- Servidor local tipo XAMPP
- (Frontend) Bootstrap **5.3.8**
- JavaScript con **Fetch/JSON** (AJAX)

## Tecnologías
- Frontend: HTML5, CSS3, Bootstrap 5.3.8, JavaScript (Fetch, async/await)
- Backend: PHP (MySQLi)
- DB: MySQL
- Estructura: PHP endpoints que devuelven JSON + CRUD admin

## Estructura principal
- `index.php` : Landing pública (carga dinámicamente proyectos/habilidades con Fetch)
- `login.php` / `logout.php` : autenticación
- `dashboard.php` : panel admin (CRUD de proyectos)
- `api/` : endpoints JSON públicos (proyectos, habilidades, contacto, login)
- `admin/` : endpoints JSON protegidos para CRUD de proyectos
- `database/bd.sql` : scripts SQL para crear tablas e insertar datos demo
- `specs/` : SPECS (requerimientos, arquitectura, flujo-fetch, prompts-ia)
- `docs/` : documento de uso de IA + link Figma

## Instalación / Despliegue (local)
1. Copiar la carpeta al servidor:
   - `c:/xampp/htdocs/portafolio-web/`
2. Asegurar MySQL encendido en XAMPP.
3. Importar la base:
   - Abrir phpMyAdmin
   - Ejecutar `database/bd.sql`
4. Verificar/ajustar credenciales en `includes/db.php`:
   - `$user`, `$pass`, `$name` (por defecto: `root`, `''`, `portafolio`)
5. Probar:
   - Landing: `http://localhost/portafolio-web/`
   - Login: `http://localhost/portafolio-web/login.php`
   - Dashboard: `http://localhost/portafolio-web/dashboard.php`

## Cuenta admin demo
- Usuario: `admin`
- Password: `admin123`
> Luego reemplaza el admin por tus credenciales en el SQL o actualizando la tabla `usuarios`.

## Cookies (privacidad)
- Banner “Aceptar / Rechazar” implementado con `localStorage`
- Ver: `assets/js/cookies.js`

## Wireframe / Diseño
- Link Figma: `docs/figma-link.txt`

## Documentación IA
- Ver: `docs/uso-ia.md`
- SPECS: `specs/prompts-ia.md`

## Uso de Fetch/JSON
- Proyectos: `GET api/proyectos.php`
- Habilidades: `GET api/habilidades.php`
- Contacto: `POST api/contacto.php`
- Admin CRUD: `GET/POST admin/*.php` (protegido por sesión)

## Notas
- Recomendado subir esta carpeta completa a GitHub con commits periódicos.
- Para la entrega, asegúrate de que el `README.md` incluya el link a producción.
