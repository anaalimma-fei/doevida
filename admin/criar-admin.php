<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// Esta página só funciona enquanto NÃO existir nenhum administrador.
$jaExiste = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'")->fetchColumn() > 0;
if ($jaExiste) {
    http_response_code(403);
    die('O administrador já foi criado. Esta página está desativada.');
}

$erros = [];
$nome = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nome = trim((string)($_POST['nome'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $senha = (string)($_POST['senha'] ?? '');
    if ($nome === '') { $erros[] = 'Informe o nome.'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $erros[] = 'Informe um e-mail válido.'; }
    if (mb_strlen($senha) < 10) { $erros[] = 'Use uma senha com pelo menos 10 caracteres.'; }
    if (!$erros) {
        try {
            $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, perfil, consentimento_lgpd, consentimento_em) VALUES (?, ?, ?, "admin", 1, NOW())')
                ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            flash('ok', 'Administrador criado. Faça login para continuar.');
            header('Location: ../login.php');
            exit;
        } catch (PDOException $ex) {
            $erros[] = 'Este e-mail já está em uso.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Criar administrador | VivaSangue</title><link rel="icon" href="../assets/img/logo.svg" type="image/svg+xml"><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="section"><div class="container" style="max-width:480px"><div class="card">
<div class="brand"><img class="logo" src="../assets/img/logo.svg" alt="" width="36" height="36"><span>Viva<span>Sangue</span></span></div>
<h1 style="font-size:2rem">Criar administrador</h1>
<p class="muted">Primeiro acesso: crie a conta que vai administrar o sistema. Esta página se desativa sozinha depois.</p>
<?php if ($erros): ?><div class="alert alert-erro" role="alert"><ul><?php foreach ($erros as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="stack"><?= csrf_field() ?>
<div class="field"><label for="nome">Nome</label><input id="nome" name="nome" value="<?= e($nome) ?>" required></div>
<div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required></div>
<div class="field"><label for="senha">Senha (mínimo 10 caracteres)</label><input id="senha" type="password" name="senha" required minlength="10" autocomplete="new-password"></div>
<button class="btn btn-primary" type="submit">Criar administrador</button></form>
</div></div></main></body></html>
