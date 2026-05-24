# Documento de Uso de IA (Evaluación 3)

## 1) Herramientas de IA utilizadas
- ChatGPT
- GitHub Copilot (asistencia en snippets/estructura)

> Nota: puedes reemplazar esta lista por las herramientas reales que hayas usado.

## 2) Prompts utilizados (ejemplos reales)
1. Login PHP + sesiones
- Prompt (ejemplo):
  - “Genera un sistema de login en PHP con sesiones y validación contra MySQL usando prepared statements. Protege rutas admin con require_admin(). Devuelve errores JSON/HTTP adecuados.”

2. Endpoints JSON para Fetch
- Prompt (ejemplo):
  - “Implementa endpoints PHP que consulten MySQL y devuelvan JSON con proyectos y habilidades. Usa una conexión centralizada y maneja errores con códigos HTTP.”

3. CRUD (admin) de proyectos
- Prompt (ejemplo):
  - “Crea endpoints admin protegidos para CRUD de proyectos (listar/crear/editar/eliminar) en PHP con MySQL y responde JSON para que el frontend con Fetch actualice el DOM.”

## 3) Resultados generados
- Estructura del proyecto:
  - `api/` para endpoints JSON (proyectos, habilidades, contacto, login)
  - `includes/` para conexión DB y auth con sesiones
  - `admin/` para CRUD de proyectos
- Código con:
  - `fetch(...).then(...)`/`async-await` + `response.json()`
  - prepared statements en MySQLi

## 4) Ajustes realizados (correcciones)
- Se corrigió el helper usado en endpoints (`query()` vs `query_all()`).
- Se agregaron mensajes de error en UI (login/dashboard y formulario contacto).
- Se integró el CRUD con Fetch/JSON usando llamadas a:
  - `admin/listar-proyectos.php`
  - `admin/crear-proyecto.php`
  - `admin/editar-proyecto.php`
  - `admin/eliminar-proyecto.php`
- Se agregó gestión de cookies con banner `Aceptar/Rechazar` usando `localStorage`.

## 5) Reflexión crítica
### Utilidad
La IA aceleró la creación de una base funcional (estructura + endpoints) y ayudó a generar patrones repetibles.

### Ventajas
- Reduce tiempo de “pegado” de código boilerplate.
- Mejora la consistencia (JSON + HTTP codes + validaciones).

### Limitaciones
- La IA puede proponer rutas o funciones auxiliares que no existen en el proyecto base.
- Requiere validación manual para asegurar compatibilidad real con el frontend y con XAMPP/MySQL.

### Aprendizaje obtenido
- Validar integraciones (rutas, nombres de funciones, estructura de respuestas JSON).
- Aplicar buenas prácticas: prepared statements, manejo de errores y protección de sesión.
