<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $dados) {
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['erro' => 'Método não permitido']);
}
if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
    responder(419, ['erro' => 'Sessão expirada. Recarregue a página.']);
}

$nome = trim((string)($_POST['nome'] ?? ''));
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$campanha = filter_input(INPUT_POST, 'campanha_id', FILTER_VALIDATE_INT);

if ($nome === '' || mb_strlen($nome) > 120 || !$email || !$campanha || empty($_POST['consentimento'])) {
    responder(422, ['erro' => 'Preencha os dados obrigatórios e aceite o termo de consentimento.']);
}

$existe = $pdo->prepare("SELECT id FROM campanhas WHERE id = ? AND status <> 'Encerrada'");
$existe->execute([$campanha]);
if (!$existe->fetch()) {
    responder(404, ['erro' => 'Campanha não encontrada ou já encerrada.']);
}

$dup = $pdo->prepare('SELECT id FROM interessados WHERE campanha_id = ? AND email = ?');
$dup->execute([$campanha, $email]);
if ($dup->fetch()) {
    responder(200, ['sucesso' => true, 'mensagem' => 'Seu interesse nesta campanha já estava registrado.']);
}

$usuario = usuarioLogado();
$stmt = $pdo->prepare('INSERT INTO interessados (campanha_id, usuario_id, nome, email) VALUES (?, ?, ?, ?)');
$stmt->execute([$campanha, $usuario['id'] ?? null, $nome, $email]);

responder(200, ['sucesso' => true, 'mensagem' => 'Interesse registrado. Obrigado!']);
