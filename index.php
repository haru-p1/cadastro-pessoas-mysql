<?php require 'config.php'; ?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastro de Pessoas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Cadastro</a>
    <div class="d-flex gap-2">
      <a class="btn btn-sm btn-outline-light" href="register.php">Novo cadastro</a>
      <a class="btn btn-sm btn-primary" href="list.php">Listar pessoas</a>
    </div>
  </div>
</nav>

<main class="container py-5">
  <div class="p-4 bg-white rounded shadow-sm">
    <h1 class="h4">Sistema de Cadastro de Pessoas</h1>
    <p class="text-muted">Projeto simples em PHP + MySQL. Use o menu para criar e listar pessoas.</p>
    <ul>
      <li>Arquivo <code>init.sql</code> para criar o banco e a tabela.</li>
      <li>Edite <code>config.php</code> com as credenciais do seu MySQL.</li>
      <li>Execute em servidor local (XAMPP, Laragon, etc.)</li>
    </ul>
  </div>
</main>
</body>
</html>
