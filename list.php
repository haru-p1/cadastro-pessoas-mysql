<?php
require 'config.php';

// delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM pessoas WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: list.php');
    exit;
}

// pagination simple
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$total = $pdo->query('SELECT COUNT(*) FROM pessoas')->fetchColumn();
$pages = (int) ceil($total / $perPage);

$stmt = $pdo->prepare('SELECT * FROM pessoas ORDER BY criado_em DESC LIMIT ? OFFSET ?');
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Lista de Pessoas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Cadastro</a>
    <div><a class="btn btn-sm btn-outline-light" href="register.php">Novo</a></div>
  </div>
</nav>

<main class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h5 mb-3">Pessoas cadastradas</h2>
      <?php if (!$rows): ?>
        <p class="text-muted">Nenhum registro encontrado.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead><tr><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Data de nascimento</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['nome']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['telefone']) ?></td>
                <td><?= $r['data_nascimento'] ? date('d/m/Y', strtotime($r['data_nascimento'])) : '' ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Remover este registro?')">Remover</a>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <nav>
          <ul class="pagination">
            <?php for ($p=1;$p<=$pages;$p++): ?>
              <li class="page-item <?= $p== $page ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a></li>
            <?php endfor; ?>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</main>
</body>
</html>
