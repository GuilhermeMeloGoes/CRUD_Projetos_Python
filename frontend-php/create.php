<?php
require __DIR__ . '/inc/api.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'ativo';

    if ($name === '') $errors[] = 'Nome é obrigatório';
    if (!in_array($status, ['ativo','pausado','finalizado'])) $errors[] = 'Status inválido';

    if (!$errors) {
        try {
            $payload = [
                'name' => $name,
                'description' => $description !== '' ? $description : null,
                'status' => $status
            ];
            $res = api_request('POST', 'projects', $payload);
            if ($res['status'] === 201) {
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Erro ao criar projeto';
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Novo Projeto</title>
</head>
<body>
  <h1>Novo Projeto</h1>
  <p><a href="index.php">&larr; Voltar</a></p>

  <?php if ($errors): ?>
    <ul style="color:red;">
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post">
    <label>Nome:<br>
      <input type="text" name="name" required>
    </label><br><br>

    <label>Descrição:<br>
      <textarea name="description" rows="4"></textarea>
    </label><br><br>

    <label>Status:<br>
      <select name="status">
        <option value="ativo">ativo</option>
        <option value="pausado">pausado</option>
        <option value="finalizado">finalizado</option>
      </select>
    </label><br><br>

    <button type="submit">Salvar</button>
  </form>
</body>
</html>
