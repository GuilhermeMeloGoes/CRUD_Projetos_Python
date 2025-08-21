<?php
require __DIR__ . '/inc/api.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { http_response_code(400); echo 'ID inválido'; exit; }

try {
    $res = api_request('DELETE', 'projects/' . $id);
    if ($res['status'] === 204) {
        header('Location: index.php');
        exit;
    } else {
        http_response_code($res['status']);
        echo 'Erro ao excluir projeto';
    }
} catch (Exception $e) {
    http_response_code(500);
    echo 'Erro: ' . htmlspecialchars($e->getMessage());
}
