<?php
require __DIR__ . '/_layout.php';

$n = fn(string $sql): int => (int)$pdo->query($sql)->fetchColumn();
$stats = [
    'Usuários cadastrados' => $n("SELECT COUNT(*) FROM usuarios WHERE perfil = 'usuario'"),
    'Campanhas' => $n('SELECT COUNT(*) FROM campanhas'),
    'Ativas' => $n("SELECT COUNT(*) FROM campanhas WHERE status IN ('Agendada','Em andamento')"),
    'Encerradas' => $n("SELECT COUNT(*) FROM campanhas WHERE status = 'Encerrada'"),
    'Locais' => $n('SELECT COUNT(*) FROM locais'),
    'Instituições' => $n('SELECT COUNT(*) FROM instituicoes'),
    'Interessados' => $n('SELECT COUNT(*) FROM interessados'),
    'Quizzes respondidos' => $n('SELECT COUNT(*) FROM quiz_resultados'),
];
$recentes = $pdo->query("SELECT id, nome, email, cidade, criado_em, ultimo_acesso FROM usuarios WHERE perfil = 'usuario' ORDER BY criado_em DESC LIMIT 5")->fetchAll();

adminTop('Dashboard');
?>
<p class="muted">Olá, <?= e(usuarioLogado()['nome']) ?>.</p>
<div class="stats">
<?php foreach ($stats as $rot => $val): ?>
    <div class="stat"><span><?= e($rot) ?></span><strong><?= $val ?></strong></div>
<?php endforeach; ?>
</div>

<h2 style="margin-top:30px">Últimos cadastros</h2>
<?php if ($recentes): ?>
<div class="table-wrap"><table>
    <tr><th>Nome</th><th>E-mail</th><th>Cidade</th><th>Cadastro</th><th>Último acesso</th><th></th></tr>
    <?php foreach ($recentes as $u): ?>
    <tr><td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e((string)$u['cidade']) ?: '—' ?></td><td><?= dataHoraBR($u['criado_em']) ?></td><td><?= dataHoraBR($u['ultimo_acesso']) ?></td><td><a class="link" href="usuario.php?id=<?= (int)$u['id'] ?>">Ver dados</a></td></tr>
    <?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Ainda não há usuários cadastrados.</div><?php endif; ?>
<?php adminBottom(); ?>
