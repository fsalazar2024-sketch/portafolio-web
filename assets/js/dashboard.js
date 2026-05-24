async function listarProyectos(){
  const tbody = document.getElementById('proyectosTbody');
  if (!tbody) return;

  tbody.innerHTML = '<tr><td colspan="5" class="text-muted">Cargando...</td></tr>';

  try{
    const res = await fetch('admin/listar-proyectos.php', { method: 'GET' });
    const data = await res.json();

    if (!data.ok || !Array.isArray(data.data)){
      tbody.innerHTML = '<tr><td colspan="5" class="text-danger small">Error cargando datos.</td></tr>';
      return;
    }

    tbody.innerHTML = '';
    for (const p of data.data){
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${p.id}</td>
        <td>${p.titulo ?? ''}</td>
        <td>${p.demo ? '<a class="link-primary link-offset-2" target="_blank" rel="noopener" href="'+p.demo+'">Demo</a>' : ''}</td>
        <td>${p.github ? '<a class="link-dark link-offset-2" target="_blank" rel="noopener" href="'+p.github+'">GitHub</a>' : ''}</td>
        <td class="text-end">
          <button class="btn btn-sm btn-outline-secondary me-2" data-action="editar" data-id="${p.id}">Editar</button>
          <button class="btn btn-sm btn-outline-danger" data-action="eliminar" data-id="${p.id}">Eliminar</button>
        </td>
      `;
      tbody.appendChild(tr);
    }
  }catch(e){
    console.error(e);
    tbody.innerHTML = '<tr><td colspan="5" class="text-danger small">Error de red.</td></tr>';
  }
}

function setFormModoEdicion({id, titulo, descripcion, imagen, demo, github}){
  const form = document.getElementById('formCrearProyecto');
  if (!form) return;

  document.getElementById('titulo').value = titulo ?? '';
  document.getElementById('descripcion').value = descripcion ?? '';
  document.getElementById('imagen').value = imagen ?? '';
  document.getElementById('demo').value = demo ?? '';
  document.getElementById('github').value = github ?? '';

  form.dataset.modo = 'editar';
  form.dataset.editId = String(id);

  const btn = form.querySelector('button[type="submit"]');
  if (btn) btn.textContent = 'Guardar cambios';
}

function limpiarModoEdicion(){
  const form = document.getElementById('formCrearProyecto');
  if (!form) return;
  form.dataset.modo = 'crear';
  form.dataset.editId = '';
  const btn = form.querySelector('button[type="submit"]');
  if (btn) btn.textContent = 'Crear';
}

async function crearOEditar(e){
  e.preventDefault();

  const form = e.currentTarget;
  const modo = form.dataset.modo || 'crear';
  const editId = form.dataset.editId || '';

  const payload = new URLSearchParams();
  payload.set('titulo', document.getElementById('titulo').value.trim());
  payload.set('descripcion', document.getElementById('descripcion').value.trim());
  payload.set('imagen', document.getElementById('imagen').value.trim());
  payload.set('demo', document.getElementById('demo').value.trim());
  payload.set('github', document.getElementById('github').value.trim());

  const adminMsg = document.getElementById('adminMsg');

  try{
    const endpoint = modo === 'editar'
      ? 'admin/editar-proyecto.php'
      : 'admin/crear-proyecto.php';

    if (modo === 'editar'){
      payload.set('id', editId);
    }

    const res = await fetch(endpoint, {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
      body: payload
    });

    const data = await res.json();
    if (data && data.ok){
      if (adminMsg) adminMsg.textContent = modo === 'editar' ? 'Proyecto actualizado.' : 'Proyecto creado.';
      limpiarModoEdicion();
      form.reset();
      await listarProyectos();
    }else{
      if (adminMsg) adminMsg.textContent = data?.error || 'No se pudo guardar.';
    }
  }catch(err){
    console.error(err);
    if (adminMsg) adminMsg.textContent = 'Error de red o servidor.';
  }
}

if (action === 'editar') {
    const res = await fetch(`admin/obtener-proyecto.php?id=${id}`);
    const data = await res.json();
    if (data.id) {
        setFormModoEdicion(data);
    }
}

async function eliminarProyecto(id){
  if (!confirm('¿Eliminar este proyecto?')) return;

  const adminMsg = document.getElementById('adminMsg');
  try{
    const res = await fetch('admin/eliminar-proyecto.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
      body: new URLSearchParams({ id: String(id) })
    });

    const data = await res.json();
    if (data && data.ok){
      if (adminMsg) adminMsg.textContent = 'Proyecto eliminado.';
      await listarProyectos();
    }else{
      if (adminMsg) adminMsg.textContent = data?.error || 'No se pudo eliminar.';
    }
  }catch(err){
    console.error(err);
    if (adminMsg) adminMsg.textContent = 'Error de red o servidor.';
  }
}

document.addEventListener('DOMContentLoaded', ()=>{
  const form = document.getElementById('formCrearProyecto');
  if (form){
    form.dataset.modo = 'crear';
    form.dataset.editId = '';
    form.addEventListener('submit', crearOEditar);
  }

  const tbody = document.getElementById('proyectosTbody');
  if (tbody){
    tbody.addEventListener('click', async (e)=>{
      const btn = e.target.closest('button[data-action]');
      if (!btn) return;

      const action = btn.dataset.action;
      const id = btn.dataset.id;

      if (action === 'eliminar'){
        await eliminarProyecto(id);
      }

      if (action === 'editar'){
        const tr = btn.closest('tr');
        if (!tr) return;

        const tds = tr.querySelectorAll('td');
        const titulo = tds?.[1]?.textContent ?? '';
        const demoCell = tds?.[2];
        const githubCell = tds?.[3];

        const demo = demoCell?.querySelector('a')?.getAttribute('href') ?? '';
        const github = githubCell?.querySelector('a')?.getAttribute('href') ?? '';


        setFormModoEdicion({
          id,
          titulo,
          descripcion: '',
          imagen: '',
          demo,
          github
        });
      }
    });
  }

  if (window.listarProyectos) { /* no-op */ }
  listarProyectos();
});
