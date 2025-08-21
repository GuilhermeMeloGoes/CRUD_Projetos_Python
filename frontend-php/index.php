<?php
require __DIR__ . '/inc/api.php';

try {
    $res = api_request('GET', 'projects');
    $projects = $res['json'] ?? [];
} catch (Exception $e) {
    $projects = [];
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projetos - Listagem</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f2f2f2; text-align: left; }
    a.button, button { padding: 8px 12px; text-decoration: none; border: 1px solid #ccc; background: #fafafa; }
  </style>
</head>
<body>
  <h1>Projetos</h1>
  <p><a class="button" href="create.php">+ Novo Projeto</a></p>

  <?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Status</th>
        <th>Criado em</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['id']) ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['status']) ?></td>
          <td><?= htmlspecialchars($p['created_at']) ?></td>
          <td>
            <a href="view.php?id=<?= urlencode($p['id']) ?>">Ver</a> |
            <a href="edit.php?id=<?= urlencode($p['id']) ?>">Editar</a> |
            <a href="delete.php?id=<?= urlencode($p['id']) ?>" onclick="return confirm('Excluir projeto?');">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
