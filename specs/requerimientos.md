# SPECS - Requerimientos (Evaluación 3)

## Objetivo
Desarrollar un **Portafolio Web Profesional Autoadministrable** con:
- Frontend responsive (Bootstrap 5.3.8)
- Backend con **PHP + MySQL**
- Interactividad con **Fetch/AJAX** y **JSON**
- Sistema de autenticación (Login + protección de ruta admin)
- **Dashboard administrativo** con CRUD de proyectos
- Gestión de cookies (aceptar/rechazar)
- Documentación y trazabilidad del uso de IA

## Funcionalidades mínimas
### Público (landing)
- Navbar responsive con enlaces:
  - Biografía, Habilidades, Tecnologías (mismo bloque), Proyectos, Contacto
- Sección Biografía
- Sección Habilidades (se carga desde MySQL vía `api/habilidades.php` + Fetch)
- Sección Proyectos (se carga desde MySQL vía `api/proyectos.php` + Fetch)
- Formulario de Contacto (persistencia en BD vía `api/contacto.php`)

### Admin (protegido)
- Login funcional
- Protección de acceso a dashboard (sesiones)
- CRUD de proyectos:
  - Listar
  - Crear
  - Editar (opcional completo; mínimo: guardar cambios)
  - Eliminar

## Tecnologías
- HTML5, CSS3
- Bootstrap 5.3.8
- JavaScript (Fetch + async/await)
- PHP (mysqli)
- MySQL
- Git

## Cookies / Privacidad
- Banner de cookies con botones **Aceptar / Rechazar**
- Persistencia en `localStorage` (sin recolección innecesaria de datos)
