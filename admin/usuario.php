<?php
require __DIR__ . '/_layout.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $idPost = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if (($_POST['acao'] ?? '') === 'excluir' && $idPost) {
        $del = $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND perfil = 'usuario'");
        $del->execute([$idPost]);
        flash($del->rowCount() ? 'ok' : 'erro', $del->rowCount() ? 'Usuário e dados associados excluídos.' : 'Não foi possível excluir este usuário.');
    }
    voltar('usuarios.php');
}

$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
$stmt->execute([$id]);
$u = $stmt->fetch();
if (!$u) {
    flash('erro', 'Usuário não encontrado.');
    voltar('usuarios.php');
}

$acessos = $pdo->prepare('SELECT evento, ip, navegador, criado_em FROM acessos WHERE usuario_id = ? ORDER BY criado_em DESC LIMIT 100');
$acessos->execute([$id]);
$acessos = $acessos->fetchAll();

$interesses = $pdo->prepare('SELECT c.nome AS campanha, c.data_campanha, i.nome, i.email, i.criado_em FROM interessados i JOIN campanhas c ON c.id = i.campanha_id WHERE i.usuario_id = ? ORDER BY i.criado_em DESC');
$interesses->execute([$id]);
$interesses = $interesses->fetchAll();

$quiz = $pdo->prepare('SELECT acertos, total, criado_em FROM quiz_resultados WHERE usuario_id = ? ORDER BY criado_em DESC');
$quiz->execute([$id]);
$quiz = $quiz->fetchAll();

adminTop('Dados de ' . $u['nome']);
?>
<p><a class="link" href="usuarios.php">← Voltar para usuários</a></p>

<div class="card">
    <h2>Dados cadastrais</h2>
    <dl class="dados">
        <dt>Nome</dt><dd><?= e($u['nome']) ?></dd>
        <dt>E-mail</dt><dd><?= e($u['email']) ?></dd>
        <dt>Telefone</dt><dd><?= e((string)$u['telefone']) ?: '—' ?></dd>
        <dt>Cidade</dt><dd><?= e((string)$u['cidade']) ?: '—' ?></dd>
        <dt>Tipo sanguíneo</dt><dd><?= e((string)$u['tipo_sanguineo']) ?: 'Não informado' ?></dd>
        <dt>Perfil</dt><dd><?= e($u['perfil']) ?></dd>
        <dt>Cadastrado em</dt><dd><?= dataHoraBR($u['criado_em']) ?></dd>
        <dt>Último acesso</dt><dd><?= dataHoraBR($u['ultimo_acesso']) ?></dd>
        <dt>Consentimento LGPD</dt><dd><?= $u['consentimento_lgpd'] ? 'Sim, em ' . dataHoraBR($u['consentimento_em']) : 'Não registrado' ?></dd>
    </dl>
    <?php if ($u['perfil'] === 'usuario'): ?>
    <form method="post" onsubmit="return confirm('Excluir este usuário e todos os dados associados? Esta ação não pode ser desfeita.');">
        <?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
        <button class="btn btn-danger btn-sm" type="submit">Excluir usuário</button>
    </form>
    <?php endif; ?>
</div>

<h2 style="margin-top:30px">Histórico de acessos</h2>
<?php if ($acessos): ?>
<div class="table-wrap"><table><tr><th>Data e hora</th><th>Evento</th><th>IP</th><th>Navegador</th></tr>
<?php foreach ($acessos as $a): ?><tr><td><?= dataHoraBR($a['criado_em']) ?></td><td><?= e($a['evento']) ?></td><td><?= e((string)$a['ip']) ?></td><td><?= e((string)$a['navegador']) ?></td></tr><?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Sem acessos registrados.</div><?php endif; ?>

<h2 style="margin-top:30px">Interesse em campanhas</h2>
<?php if ($interesses): ?>
<div class="table-wrap"><table><tr><th>Campanha</th><th>Data</th><th>Nome informado</th><th>E-mail informado</th><th>Registrado em</th></tr>
<?php foreach ($interesses as $i): ?><tr><td><?= e($i['campanha']) ?></td><td><?= dataBR($i['data_campanha']) ?></td><td><?= e($i['nome']) ?></td><td><?= e($i['email']) ?></td><td><?= dataHoraBR($i['criado_em']) ?></td></tr><?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhum interesse registrado.</div><?php endif; ?>

<h2 style="margin-top:30px">Resultados do quiz</h2>
<?php if ($quiz): ?>
<div class="table-wrap"><table><tr><th>Data e hora</th><th>Acertos</th></tr>
<?php foreach ($quiz as $r): ?><tr><td><?= dataHoraBR($r['criado_em']) ?></td><td><?= (int)$r['acertos'] ?> de <?= (int)$r['total'] ?></td></tr><?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhum quiz respondido por este usuário.</div><?php endif; ?>
<?php adminBottom(); ?>
