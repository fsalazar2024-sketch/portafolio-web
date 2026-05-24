# SPECS - Prompts IA (Evaluación 3)

## Herramientas utilizadas
- ChatGPT (ideas, estructura base, endpoints PHP/JSON)
- (Completar con mi herramienta real: Claude / Gamma / Copilot / etc.)

## Prompts (ejemplos reales)
1) Login con sesiones en PHP
- Prompt:
  - “Genera un sistema de login en PHP usando sesiones, con protección a rutas admin. Usa MySQLi con prepared statements y responde errores claros.”

2) Endpoints JSON con Fetch
- Prompt:
  - “Crea endpoints PHP que devuelvan JSON (SELECT) para proyectos y habilidades. Estructura la respuesta para que el frontend con fetch pueda renderizar tarjetas.”

3) CRUD básico de proyectos (admin)
- Prompt:
  - “Implementa endpoints admin para CRUD de proyectos (listar/crear/editar/eliminar) protegidos por sesión. Responde en JSON y maneja errores con HTTP codes.”

## Resultados generados (qué produjo la IA)
- Estructura de archivos:
  - `api/` para endpoints JSON
  - `admin/` para CRUD protegido
  - `includes/` para conexión DB y auth
- Código con:
  - Fetch + `response.json()` en frontend
  - prepared statements en PHP
  - respuestas JSON consistentes

## Ajustes realizados por mí (correcciones)
- Ajusté rutas/URLs para que funcionen en el despliegue con `c:/xampp/htdocs/...`.
- Corregí diferencias entre funciones helper (`query()` vs `query_all()`).
- Mejoré validaciones en JS (mensajes de error en UI).
- Confirmé compatibilidad con Bootstrap **5.3.8** y no usar 5.4.

## Reflexión crítica
- Utilidad:
  - Aceleró la creación de endpoints y la estructura inicial del CRUD.
- Ventajas:
  - Reusa patrones (JSON + prepared statements + async/await).
- Limitaciones:
  - La IA puede asumir rutas/IDs y generar código que requiere ajustes manuales.
- Aprendizaje:
  - Validar/ajustar integraciones reales es parte del desarrollo (no basta con “copiar y pegar”).
