<?php
require 'config.php';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $data_nasc = trim($_POST['data_nascimento'] ?? '');

    if ($nome === '') $errors[] = 'Nome é obrigatório.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail inválido.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO pessoas (nome, email, telefone, data_nascimento) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nome, $email, $telefone ?: null, $data_nasc ?: null]);
            $success = 'Cadastro realizado com sucesso.';
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), '1062') !== false) {
                $errors[] = 'E-mail já cadastrado.';
            } else {
                $errors[] = 'Erro no banco: ' . htmlspecialchars($e->getMessage());
            }
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Novo Cadastro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Cadastro</a>
    <div><a class="btn btn-sm btn-outline-light" href="list.php">Listar</a></div>
  </div>
</nav>

<main class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h5 mb-3">Novo cadastro</h2>

      <?php if ($errors): ?>
        <div class="alert alert-danger">
          <ul class="mb-0"><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Telefone</label>
          <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Data de nascimento</label>
          <input type="date" name="data_nascimento" class="form-control" value="<?= htmlspecialchars($_POST['data_nascimento'] ?? '') ?>">
        </div>
        <button class="btn btn-primary">Salvar</button>
        <a class="btn btn-outline-secondary ms-2" href="index.php">Cancelar</a>
      </form>
    </div>
  </div>
</main>
</body>
</html>
