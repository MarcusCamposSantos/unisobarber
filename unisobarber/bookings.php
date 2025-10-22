<?php /* simple PHP wrapper to ensure same host */ ?>
<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Reservas — UNISO BARBER</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="styles.css" rel="stylesheet"/>
</head>
<body>
<header class="site-header" style="position:relative;">
<div class="container nav">
<a class="brand" href="index.html">
<img alt="UNISO BARBER" height="34" src="assets/logo.svg"/>
</a>
<nav class="primary-nav" id="nav">
<a href="index.html#servicos">Serviços</a>
<a class="btn btn-primary" href="index.html#agendar">Agendar</a>
</nav>
<div class="user-chip-wrap">
<div class="user-chip" id="userChip" style="display:none">
<div class="avatar" id="userAvatar">U</div>
<div class="name" id="userName">Usuário</div>
<div class="chev">⌄</div>
</div>
<nav class="user-menu" id="userMenu">
<a href="perfil.php">Meu Perfil</a>
<a href="bookings.php">Minhas Reservas</a>
<a href="#" id="logoutLink">Sair</a>
</nav>

</div>
<button aria-label="Abrir menu" class="nav-toggle" id="navToggle">☰</button>
</div>
<a class="login-icon" href="login.php" title="Entrar / Cadastrar">👤</a></header>
<main class="section">
<div class="container">
<h2>Minhas reservas</h2>
<div class="card">
<div class="table-wrap">
<table class="table" id="tbl">
<thead><tr><th>Data</th><th>Hora</th><th>Serviço</th><th>Barbeiro</th><th>Cliente</th><th>Telefone</th><th></th></tr></thead>
<tbody></tbody>
</table>
</div>
</div>
</div>
</main>
<footer class="site-footer">
<div class="container footer-grid">
<div>
<img alt="UNISO BARBER" height="28" src="assets/logo.svg"/>
<p class="muted small">© <span id="year"></span> UNISO BARBER</p>
</div>
</div>
</footer>
<div aria-live="polite" class="toast"></div>
<script>
  const $=(s,sc=document)=>sc.querySelector(s);
  async function loadBookings(){
    const res = await fetch('api/bookings.php');
    const data = await res.json();
    const tb = $('#tbl tbody');
    const fmt = d => {const [y,m,day]=d.split('-'); return `${day}/${m}/${y}`};
    tb.innerHTML = data.map(r => `<tr>
      <td>${fmt(r.date)}</td>
      <td>${r.time}</td>
      <td>${r.service}</td>
      <td>${r.barber}</td>
      <td>${r.name}</td>
      <td>${r.phone}</td>
      <td><button class="btn btn-ghost" data-id="${r.id}">Cancelar</button></td>
    </tr>`).join('');
    tb.addEventListener('click', async ev=>{
      const btn = ev.target.closest('button[data-id]'); if(!btn) return;
      const fd = new FormData(); fd.append('id', btn.dataset.id);
      const del = await fetch('api/booking_delete.php', { method:'POST', body: fd });
      const ok = await del.json();
      if(ok.ok){ loadBookings(); const t=document.querySelector('.toast'); t.textContent='Reserva cancelada'; t.classList.add('show'); setTimeout(()=>t.classList.remove('show'),2000);}
    });
    const y=$('#year'); if(y) y.textContent = new Date().getFullYear();
    const nav=document.getElementById('nav'), tog=document.getElementById('navToggle'); tog?.addEventListener('click',()=>nav.classList.toggle('open'));
  }
  document.addEventListener('DOMContentLoaded', loadBookings);
  </script>
<script>
async function fetchMe(){
  const res = await fetch('api/user_me.php');
  if(!res.ok) return null;
  return await res.json();
}
function initials(n){
  if(!n) return 'U';
  const p=n.trim().split(/\s+/);
  return ((p[0]?.[0]||'') + (p[1]?.[0]||'')).toUpperCase() || 'U';
}
document.addEventListener('DOMContentLoaded', async ()=>{
  const me = await fetchMe();
  const chip = document.getElementById('userChip');
  const avatar = document.getElementById('userAvatar');
  const nameEl = document.getElementById('userName');
  const menu = document.getElementById('userMenu');
  const login = document.getElementById('loginLink');

  if(me && me.id){
    chip.style.display = 'inline-flex';
    login.style.display = 'none';
    nameEl.textContent = me.name || 'Usuário';
    if(me.photo_path){
      avatar.style.backgroundImage = 'url(' + me.photo_path + ')';
      avatar.style.backgroundSize = 'cover';
      avatar.textContent = '';
    }else{
      avatar.textContent = initials(me.name);
    }
    chip.addEventListener('click', ()=> menu.classList.toggle('open'));
    document.getElementById('logoutLink').addEventListener('click', async (ev)=>{
      ev.preventDefault();
      await fetch('api/user_logout.php');
      window.location.reload();
    });
  }
  document.addEventListener('click', (e)=>{
    if(!menu.contains(e.target) && !chip.contains(e.target)) menu.classList.remove('open');
  });
});
</script>
</body>
</html>
