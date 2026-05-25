document.addEventListener('DOMContentLoaded', ()=>{
  const form = document.getElementById('loginForm') || document.querySelector('form[action="api/login.php"]');
  const err = document.getElementById('loginErr');
  if (!form) return;

  form.addEventListener('submit', async (e)=>{
    e.preventDefault();
    if (err) err.textContent = '';

    const formData = new FormData(form);

    try{
      const res = await fetch('api/login.php', {
        method: 'POST',
        body: formData
      });

      const data = await res.json().catch(()=>null);
      if (res.ok && data && data.ok){
        window.location.href = 'dashboard.php';
      }else{
        const msg = data?.error || 'Credenciales inválidas.';
        if (err) err.textContent = msg;
      }
    }catch(e2){
      if (err) err.textContent = 'Error de red o servidor.';
    }
  });
});
