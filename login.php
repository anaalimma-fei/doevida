<?php
$pageTitle = 'Entrar';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (usuarioLogado()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

$erro = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim((string)($_POST['email'] ?? ''));
    $senha = (string)($_POST['senha'] ?? '');
    $stmt = $pdo->prepare('SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($senha, $user['senha_hash'])) {
        iniciarSessao($pdo, $user, 'login');
        header('Location: ' . ($user['perfil'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
        exit;
    }
    usleep(400000);
    $erro = 'E-mail ou senha inválidos.';
}

$semAdmin = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE perfil = 'admin'")->fetchColumn() === 0;
require __DIR__ . '/includes/header.php';
?>

<section class="section"><div class="container" style="max-width:480px">
<div class="card">
    <h1 style="font-size:2rem;margin-top:0">Entrar</h1>
    <p class="muted">Acesse sua conta VivaSangue.</p>
    <?php if ($erro): ?><div class="alert alert-erro" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" action="login.php" class="stack">
        <?= csrf_field() ?>
        <div class="field"><label for="email">E-mail</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required autocomplete="email"></div>
        <div class="field"><label for="senha">Senha</label><input id="senha" type="password" name="senha" required autocomplete="current-password"></div>
        <button class="btn btn-primary" type="submit">Entrar</button>
    </form>
    <p class="muted">Ainda não tem conta? <a class="link" href="cadastro.php">Cadastre-se</a></p>
    <?php if ($semAdmin): ?><p class="muted">Primeiro acesso do sistema? <a class="link" href="admin/criar-admin.php">Criar o administrador</a></p><?php endif; ?>
</div>
</div></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
