async function loadProyectos(){
  const grid = document.getElementById('proyectosGrid');
  if (!grid) return;

  try{
    const res = await fetch('api/proyectos.php', { method: 'GET' });
    const data = await res.json();

    grid.innerHTML = '';
    if (!Array.isArray(data) || data.length === 0){
      grid.innerHTML = '<div class="col-12 text-muted">No hay proyectos cargados.</div>';
      return;
    }

    for (const p of data){
      const col = document.createElement('div');
      col.className = 'col-12 col-md-6 col-lg-4';

      const img = p.imagen || 'assets/img/placeholder.png';
      col.innerHTML = `
        <div class="card h-100 shadow-sm border-0">
          <div class="ratio ratio-16x9">
            <img src="${img}" class="card-img-top object-fit-cover" alt="${p.titulo || ''}">
          </div>
          <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-semibold">${p.titulo || ''}</h5>
            <p class="card-text text-muted small">${p.descripcion || ''}</p>
            <div class="mt-auto d-flex gap-2 flex-wrap">
              ${p.demo ? `<a class="btn btn-sm btn-primary" href="${p.demo}" target="_blank" rel="noopener">Demo</a>` : ''}
              ${p.github ? `<a class="btn btn-sm btn-outline-dark" href="${p.github}" target="_blank" rel="noopener">GitHub</a>` : ''}
            </div>
          </div>
        </div>
      `;
      grid.appendChild(col);
    }
  }catch(err){
    console.error(err);
    grid.innerHTML = '<div class="col-12 text-danger small">Error cargando proyectos.</div>';
  }
}

async function loadHabilidades(){
  const grid = document.getElementById('habilidadesGrid');
  if (!grid) return;

  try{
    const res = await fetch('api/habilidades.php', { method: 'GET' });
    const data = await res.json();

    grid.innerHTML = '';
    if (!Array.isArray(data) || data.length === 0){
      grid.innerHTML = '<div class="col-12 text-muted">No hay habilidades cargadas.</div>';
      return;
    }

    for (const h of data){
      const col = document.createElement('div');
      col.className = 'col-12 col-md-6 col-lg-3';

      const icono = h.icono || '◆';
      const nivel = Number(h.nivel ?? 0);

      col.innerHTML = `
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex align-items-center gap-2">
              <div class="tech-badge bg-light border rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                <span class="fw-bold">${String(icono).slice(0,1)}</span>
              </div>
              <div>
                <div class="fw-semibold">${h.tecnologia || ''}</div>
                <div class="text-muted small">${nivel}%</div>
              </div>
            </div>
            <div class="progress mt-3" style="height: 10px;">
              <div class="progress-bar" role="progressbar"
                style="width: ${nivel}%"
                aria-valuenow="${nivel}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>
        </div>
      `;
      grid.appendChild(col);
    }
  }catch(err){
    console.error(err);
    grid.innerHTML = '<div class="col-12 text-danger small">Error cargando habilidades.</div>';
  }
}

async function cargarProyectosGitHub() {
    try {
        const res = await fetch('https://api.github.com/users/tuusuario/repos?per_page=3');
        const data = await res.json();
        const container = document.getElementById('github-proyectos');
        if (container) {
            container.innerHTML = data.map(repo => `...`).join('');
        }
    } catch(e) { console.error(e); }
}

function initContacto() {
    const form = document.getElementById('contactoForm');
    const okDiv = document.getElementById('contactoOk');
    const errDiv = document.getElementById('contactoErr');
    
    if (!form) return;
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (okDiv) okDiv.textContent = '';
        if (errDiv) errDiv.textContent = '';
        
        const formData = new FormData(form);
        
        try {
            const res = await fetch('api/contacto.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await res.json();
            
            if (res.ok && data.ok) {
                if (okDiv) okDiv.textContent = '✅ Mensaje enviado correctamente. Gracias.';
                form.reset();
                    setTimeout(() => {
                    if (okDiv) okDiv.textContent = '';
                }, 5000);
            } else {
                const errorMsg = data.error || 'No se pudo enviar el mensaje.';
                if (errDiv) errDiv.textContent = '❌ ' + errorMsg;
            }
        } catch (error) {
            console.error('Error en fetch:', error);
            if (errDiv) errDiv.textContent = '❌ Error de red o servidor. Intenta nuevamente.';
        }
    });
}

document.addEventListener('DOMContentLoaded', ()=>{
  initContacto();
  loadProyectos();
  loadHabilidades();
  loadGitHubProjects();
});
