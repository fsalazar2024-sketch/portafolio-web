# SPECS - Flujo Fetch/AJAX/JSON (Evaluación 3)

## Conceptos clave usados
- **Fetch**: realiza requests HTTP desde el navegador usando promesas.
- **response.json()**: convierte el body JSON de la respuesta HTTP a objeto/array JS.
- **async/await**: simplifica manejo de flujo asíncrono.
- **AJAX**: en este proyecto se aplica mediante Fetch para actualizar secciones sin recargar.

## Patrón general
```js
const res = await fetch(url, options);
const data = await res.json();
```

## Landing (público)
### 1) Proyectos dinámicos
**Cliente** (`assets/js/app.js`)
- Llama `GET api/proyectos.php`
- Renderiza cards en `#proyectosGrid`

**Servidor** (`api/proyectos.php`)
- Consulta MySQL
- Responde JSON con:
  - `id, titulo, descripcion, imagen, demo, github`

### 2) Habilidades dinámicas
**Cliente** (`assets/js/app.js`)
- Llama `GET api/habilidades.php`
- Renderiza tarjetas/progress en `#habilidadesGrid`

**Servidor** (`api/habilidades.php`)
- Consulta MySQL
- Responde JSON con:
  - `tecnologia, nivel, icono`

### 3) Contacto (persistencia)
**Cliente**
- `POST api/contacto.php` enviando `FormData`

**Servidor** (`api/contacto.php`)
- Valida campos + correo
- Inserta en tabla `mensajes`
- Responde JSON:
  - `{ "ok": true }` o `{ "error": "..." }`

## Admin (protegido)
### 1) Listar proyectos
- `GET admin/listar-proyectos.php`
- Se completa el `tbody#proyectosTbody`

### 2) Crear proyecto
- `POST admin/crear-proyecto.php`
- Payload con `titulo, descripcion, imagen, demo, github`

### 3) Editar proyecto
- `POST admin/editar-proyecto.php`
- Payload con `id` + campos editables

### 4) Eliminar proyecto
- `POST admin/eliminar-proyecto.php`
- Payload con `id`

## Manejo de errores
- Se usan `try/catch` en JS.
- Se retorna HTTP codes (400/401/403/405/500) y mensajes JSON para mostrar error.
- En Fetch/async, si falla la red/servidor se muestra mensaje genérico:
  - “Error de red o servidor.”
