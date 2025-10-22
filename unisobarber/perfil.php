<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: /unisobarber/login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Meu Perfil — UNISO BARBER</title>
  <link rel="stylesheet" href="styles.css"/>
</head>
<body class="auth">
  <div class="auth-card">
    <h2>Meu Perfil</h2>
    <form action="api/user_update.php" method="post" enctype="multipart/form-data" class="grid grid-1">
      <label>Nome <input type="text" name="name" required></label>
      <label>Telefone <input type="tel" name="phone"></label>
      <label>Foto de perfil <input type="file" name="photo" accept="image/*"></label>
      <button class="btn btn-primary" type="submit">Salvar</button>
      <p class="muted small"><?php if(isset($_GET["ok"])) echo "Perfil atualizado!"; ?></p>
    </form>
    <p><a class="btn btn-ghost" href="index.html">← Voltar</a></p>
  </div>
</body>
</html>