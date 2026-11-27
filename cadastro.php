<?php
$pageTitle = 'Cadastro';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (usuarioLogado()) {
    header('Location: index.php');
    exit;
}

$erros = [];
$v = ['nome' => '', 'email' => '', 'telefone' => '', 'cidade' => '', 'tipo_sanguineo' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) { $v[$k] = trim((string)($_POST[$k] ?? '')); }
    $senha = (string)($_POST['senha'] ?? '');
    $conf  = (string)($_POST['senha2'] ?? '');

    if ($v['nome'] === '' || mb_strlen($v['nome']) > 120) { $erros[] = 'Informe seu nome (até 120 caracteres).'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['email']) > 160) { $erros[] = 'Informe um e-mail válido.'; }
    if (mb_strlen($senha) < 8) { $erros[] = 'A senha deve ter pelo menos 8 caracteres.'; }
    if ($senha !== $conf) { $erros[] = 'As senhas não coincidem.'; }
    if ($v['telefone'] !== '' && !preg_match('/^[0-9 ()+-]{8,30}$/', $v['telefone'])) { $erros[] = 'Telefone inválido.'; }
    if ($v['tipo_sanguineo'] !== '' && !in_array($v['tipo_sanguineo'], tiposSanguineos(), true)) { $erros[] = 'Tipo sanguíneo inválido.'; }
    if (empty($_POST['consentimento'])) { $erros[] = 'É necessário aceitar o termo de consentimento (LGPD).'; }

    if (!$erros) {
        $existe = $pdo->prepare('SELECT id FROM usuarios WHERE email = ?');
        $existe->execute([$v['email']]);
        if ($existe->fetch()) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
    }

    if (!$erros) {
        try {
            $pdo->prepare(
                "INSERT INTO usuarios (nome, email, senha_hash, telefone, cidade, tipo_sanguineo, perfil, consentimento_lgpd, consentimento_em)
                 VALUES (?, ?, ?, ?, ?, ?, 'usuario', 1, NOW())"
            )->execute([
                $v['nome'], $v['email'], password_hash($senha, PASSWORD_DEFAULT),
                $v['telefone'] ?: null, $v['cidade'] ?: null, $v['tipo_sanguineo'] ?: null,
            ]);
            $id = (int)$pdo->lastInsertId();
            iniciarSessao($pdo, ['id' => $id, 'nome' => $v['nome'], 'email' => $v['email'], 'perfil' => 'usuario'], 'cadastro');
            flash('ok', 'Cadastro concluído! Bem-vindo(a) ao VivaSangue.');
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $erros[] = 'Não foi possível concluir o cadastro agora. Tente novamente.' . (MOSTRAR_ERROS ? ' (' . $ex->getMessage() . ')' : '');
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="section"><div class="container" style="max-width:560px">
<div class="card">
    <h1 style="font-size:2rem;margin-top:0">Criar conta</h1>
    <?php if ($erros): ?><div class="alert alert-erro" role="alert"><ul><?php foreach ($erros as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="cadastro.php" class="stack">
        <?= csrf_field() ?>
        <div class="field"><label for="nome">Nome *</label><input id="nome" name="nome" value="<?= e($v['nome']) ?>" required maxlength="120" autocomplete="name"></div>
        <div class="field"><label for="email">E-mail *</label><input id="email" type="email" name="email" value="<?= e($v['email']) ?>" required maxlength="160" autocomplete="email"></div>
        <div class="field"><label for="senha">Senha * (mínimo 8 caracteres)</label><input id="senha" type="password" name="senha" required minlength="8" autocomplete="new-password"></div>
        <div class="field"><label for="senha2">Confirmar senha *</label><input id="senha2" type="password" name="senha2" required minlength="8" autocomplete="new-password"></div>
        <div class="field"><label for="telefone">Telefone</label><input id="telefone" name="telefone" value="<?= e($v['telefone']) ?>" maxlength="30" autocomplete="tel"></div>
        <div class="field"><label for="cidade">Cidade</label><input id="cidade" name="cidade" value="<?= e($v['cidade']) ?>" maxlength="100"></div>
        <div class="field"><label for="tipo_sanguineo">Tipo sanguíneo (se souber)</label>
            <select id="tipo_sanguineo" name="tipo_sanguineo"><option value="">Não informar</option><?php foreach (tiposSanguineos() as $t): ?><option <?= $v['tipo_sanguineo'] === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
        <label class="check"><input type="checkbox" name="consentimento" required>
            Concordo com o tratamento dos meus dados (nome, e-mail, telefone, cidade, tipo sanguíneo, data/hora e IP dos acessos, interesses em campanhas e resultados do quiz) pela administração do VivaSangue, para o funcionamento da plataforma, conforme a LGPD.</label>
        <button class="btn btn-primary" type="submit">Cadastrar</button>
    </form>
    <p class="muted">Já tem conta? <a class="link" href="login.php">Entrar</a></p>
</div>
</div></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
