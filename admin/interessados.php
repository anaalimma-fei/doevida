<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if (($_POST['acao'] ?? '') === 'excluir' && $id) {
        $pdo->prepare('DELETE FROM interessados WHERE id = ?')->execute([$id]);
        flash('ok', 'Registro excluído.');
    }
    voltar('interessados.php');
}

$lista = $pdo->query(
    'SELECT i.*, c.nome AS campanha, c.data_campanha, u.nome AS usuario_nome
     FROM interessados i
     JOIN campanhas c ON c.id = i.campanha_id
     LEFT JOIN usuarios u ON u.id = i.usuario_id
     ORDER BY i.criado_em DESC LIMIT 500'
)->fetchAll();

adminTop('Interessados');
?>
<?php if ($lista): ?>
<div class="table-wrap"><table><tr><th>Nome</th><th>E-mail</th><th>Campanha</th><th>Data da campanha</th><th>Conta</th><th>Registrado em</th><th></th></tr>
<?php foreach ($lista as $r): ?>
<tr><td><?= e($r['nome']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['campanha']) ?></td><td><?= dataBR($r['data_campanha']) ?></td>
<td><?= $r['usuario_id'] ? '<a class="link" href="usuario.php?id=' . (int)$r['usuario_id'] . '">' . e($r['usuario_nome']) . '</a>' : 'Visitante' ?></td><td><?= dataHoraBR($r['criado_em']) ?></td>
<td class="acoes"><form method="post" onsubmit="return confirm('Excluir este registro?');"><?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-btn" type="submit">Excluir</button></form></td></tr>
<?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Ninguém registrou interesse em campanhas ainda.</div><?php endif; ?>
<?php adminBottom(); ?>
