<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Entrar — UNISO BARBER</title>
  <link rel="stylesheet" href="styles.css"/>
</head>
<body class="auth">
  <div class="auth-card">
    <h2>Entrar</h2>
    <form id="loginForm" class="grid grid-1">
      <label>E-mail <input type="email" id="email" required></label>
      <label>Senha <input type="password" id="password" required></label>
      <button class="btn btn-primary" type="submit">Entrar</button>
      <p class="muted small" id="msg"></p>
    </form>
    <hr>
    <h3>Criar conta</h3>
    <form id="regForm" class="grid grid-1">
      <label>Nome <input type="text" id="rname" required></label>
      <label>E-mail <input type="email" id="remail" required></label>
      <label>Telefone <input type="tel" id="rphone"></label>
      <label>Senha <input type="password" id="rpass" required></label>
      <button class="btn" type="submit">Cadastrar</button>
      <p class="muted small" id="rmsg"></p>
    </form>
    <p><a class="btn btn-ghost" href="index.html">← Voltar</a></p>
  </div>
  <script>
  async function postJSON(url, data){
    const res = await fetch(url, {method:"POST", headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)});
    return res;
  }
  document.getElementById('loginForm').addEventListener('submit', async ev=>{
    ev.preventDefault();
    const payload = { email: email.value.trim(), password: password.value.trim() };
    const res = await postJSON('api/user_login.php', payload);
    const j = await res.json();
    if(res.ok){ window.location.href = 'index.html'; } else { msg.textContent = j.error || 'Erro ao entrar'; }
  });
  document.getElementById('regForm').addEventListener('submit', async ev=>{
    ev.preventDefault();
    const payload = { name: rname.value.trim(), email: remail.value.trim(), phone: rphone.value.trim(), password: rpass.value.trim() };
    const res = await postJSON('api/user_register.php', payload);
    const j = await res.json();
    if(res.ok){ window.location.href = 'index.html'; } else { rmsg.textContent = j.error || 'Erro ao cadastrar'; }
  });
  </script>
</body>
</html>