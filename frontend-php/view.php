<?php
require __DIR__ . '/inc/api.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo 'ID inválido';
    exit;
}

try {
    $res = api_request('GET', 'projects/' . $id);
    if ($res['status'] === 200) {
        $p = $res['json'];
    } else {
        http_response_code(404);
        echo 'Projeto não encontrado';
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo 'Erro: ' . htmlspecialchars($e->getMessage());
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Detalhes do Projeto</title>
</head>
<body>
  <h1>Detalhes do Projeto</h1>
  <p><a href="index.php">&larr; Voltar</a></p>

  <p><strong>ID:</strong> <?= htmlspecialchars($p['id']) ?></p>
  <p><strong>Nome:</strong> <?= htmlspecialchars($p['name']) ?></p>
  <p><strong>Status:</strong> <?= htmlspecialchars($p['status']) ?></p>
  <p><strong>Criado em:</strong> <?= htmlspecialchars($p['created_at']) ?></p>
  <p><strong>Descrição:</strong><br><?= nl2br(htmlspecialchars($p['description'] ?? '')) ?></p>

  <p>
    <a href="edit.php?id=<?= urlencode($p['id']) ?>">Editar</a>
    &nbsp;|&nbsp;
    <a href="delete.php?id=<?= urlencode($p['id']) ?>" onclick="return confirm('Excluir projeto?');">Excluir</a>
  </p>
</body>
</html>
