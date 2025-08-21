<?php
require __DIR__ . '/inc/api.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(400); echo 'ID inválido'; exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? null;

    $payload = [];
    if ($name !== '') $payload['name'] = $name; else $errors[] = 'Nome é obrigatório';
    $payload['description'] = ($description !== '') ? $description : null;
    if ($status !== null) {
        if (!in_array($status, ['ativo','pausado','finalizado'])) $errors[] = 'Status inválido';
        else $payload['status'] = $status;
    }

    if (!$errors) {
        try {
            $res = api_request('PUT', 'projects/' . $id, $payload);
            if ($res['status'] === 200) {
                header('Location: view.php?id=' . $id);
                exit;
            } else {
                $errors[] = 'Erro ao editar projeto';
            }
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}


try {
    $res = api_request('GET', 'projects/' . $id);
    if ($res['status'] === 200) {
        $p = $res['json'];
    } else { echo 'Projeto não encontrado'; exit; }
} catch (Exception $e) { echo 'Erro: ' . htmlspecialchars($e->getMessage()); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Projeto</title>
</head>
<body>
  <h1>Editar Projeto</h1>
  <p><a href="view.php?id=<?= urlencode($id) ?>">&larr; Voltar</a></p>

  <?php if ($errors): ?>
    <ul style="color:red;">
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post">
    <label>Nome:<br>
      <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
    </label><br><br>

    <label>Descrição:<br>
      <textarea name="description" rows="4"><?= htmlspecialchars($p['description'] ?? '') ?></textarea>
    </label><br><br>

    <label>Status:<br>
      <select name="status">
        <?php foreach (["ativo","pausado","finalizado"] as $opt): ?>
          <option value="<?= $opt ?>" <?= $p['status'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </label><br><br>

    <button type="submit">Salvar alterações</button>
  </form>
</body>
</html>
