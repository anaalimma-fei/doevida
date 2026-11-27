<?php
require __DIR__ . '/_layout.php';

$statusValidos = ['Agendada', 'Em andamento', 'Encerrada'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($acao === 'salvar') {
        $localId = filter_input(INPUT_POST, 'local_id', FILTER_VALIDATE_INT) ?: 0;
        $nome = trim((string)($_POST['nome'] ?? ''));
        $data = trim((string)($_POST['data_campanha'] ?? ''));
        $hor  = trim((string)($_POST['horario'] ?? ''));
        $info = trim((string)($_POST['informacoes'] ?? ''));
        $status = $_POST['status'] ?? 'Agendada';
        $tipo = trim((string)($_POST['tipo_sanguineo_solicitado'] ?? ''));

        $ls = $pdo->prepare('SELECT instituicao_id, cidade FROM locais WHERE id = ?');
        $ls->execute([$localId]);
        $local = $ls->fetch();

        $dataOk = preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) && checkdate((int)substr($data, 5, 2), (int)substr($data, 8, 2), (int)substr($data, 0, 4));
        if (!$local || $nome === '' || mb_strlen($nome) > 180 || !$dataOk || $hor === '' || !in_array($status, $statusValidos, true)
            || ($tipo !== '' && !in_array($tipo, tiposSanguineos(), true))) {
            flash('erro', 'Preencha local, nome, data válida e horário da campanha.');
        } else {
            $dados = [$local['instituicao_id'], $localId, $nome, $data, $hor, $local['cidade'], $info ?: null, $status, $tipo ?: null];
            if ($id) {
                $pdo->prepare('UPDATE campanhas SET instituicao_id=?, local_id=?, nome=?, data_campanha=?, horario=?, cidade=?, informacoes=?, status=?, tipo_sanguineo_solicitado=? WHERE id=?')->execute([...$dados, $id]);
            } else {
                $pdo->prepare('INSERT INTO campanhas (instituicao_id, local_id, nome, data_campanha, horario, cidade, informacoes, status, tipo_sanguineo_solicitado) VALUES (?,?,?,?,?,?,?,?,?)')->execute($dados);
            }
            flash('ok', 'Campanha salva.');
        }
    } elseif ($acao === 'excluir' && $id) {
        $pdo->prepare('DELETE FROM campanhas WHERE id = ?')->execute([$id]);
        flash('ok', 'Campanha excluída (interesses associados também foram removidos).');
    }
    voltar('campanhas.php');
}

$edit = null;
if ($eid = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT)) {
    $s = $pdo->prepare('SELECT * FROM campanhas WHERE id = ?');
    $s->execute([$eid]);
    $edit = $s->fetch() ?: null;
}
$locais = $pdo->query('SELECT l.id, l.cidade, l.endereco, i.nome AS instituicao FROM locais l JOIN instituicoes i ON i.id = l.instituicao_id ORDER BY l.cidade, i.nome')->fetchAll();
$lista = $pdo->query('SELECT c.*, i.nome AS instituicao FROM campanhas c JOIN instituicoes i ON i.id = c.instituicao_id ORDER BY c.data_campanha DESC')->fetchAll();

adminTop('Campanhas');
?>
<?php if (!$locais): ?>
    <div class="card empty">Para criar uma campanha, cadastre primeiro uma <a class="link" href="instituicoes.php">instituição</a> e um <a class="link" href="locais.php">local</a>.</div>
<?php else: ?>
<div class="card">
    <h2><?= $edit ? 'Editar campanha' : 'Nova campanha de doação' ?></h2>
    <form method="post" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="field span-2"><label for="nome">Nome da campanha *</label><input id="nome" name="nome" required maxlength="180" value="<?= e($edit['nome'] ?? '') ?>"></div>
        <div class="field span-2"><label for="local">Local (instituição) *</label><select id="local" name="local_id" required><option value="">Selecione</option>
            <?php foreach ($locais as $l): ?><option value="<?= (int)$l['id'] ?>" <?= (int)($edit['local_id'] ?? 0) === (int)$l['id'] ? 'selected' : '' ?>><?= e($l['cidade'] . ' — ' . $l['endereco'] . ' (' . $l['instituicao'] . ')') ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="data">Data *</label><input id="data" type="date" name="data_campanha" required value="<?= e($edit['data_campanha'] ?? '') ?>"></div>
        <div class="field"><label for="hor">Horário *</label><input id="hor" name="horario" required maxlength="100" placeholder="08:00–13:00" value="<?= e($edit['horario'] ?? '') ?>"></div>
        <div class="field"><label for="status">Situação</label><select id="status" name="status">
            <?php foreach ($statusValidos as $st): ?><option <?= ($edit['status'] ?? 'Agendada') === $st ? 'selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="tipo">Tipo sanguíneo solicitado</label><select id="tipo" name="tipo_sanguineo_solicitado"><option value="">Todos / não informado</option>
            <?php foreach (tiposSanguineos() as $t): ?><option <?= ($edit['tipo_sanguineo_solicitado'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select></div>
        <div class="field span-4"><label for="info">Informações adicionais</label><textarea id="info" name="informacoes" rows="3"><?= e($edit['informacoes'] ?? '') ?></textarea></div>
        <div class="field filters-actions"><button class="btn btn-primary" type="submit">Salvar campanha</button><?php if ($edit): ?><a class="btn btn-secondary" href="campanhas.php">Cancelar</a><?php endif; ?></div>
    </form>
</div>
<?php endif; ?>
<h2 style="margin-top:30px">Cadastradas</h2>
<?php if ($lista): ?>
<div class="table-wrap"><table><tr><th>Campanha</th><th>Instituição</th><th>Data</th><th>Horário</th><th>Cidade</th><th>Situação</th><th></th></tr>
<?php foreach ($lista as $r): ?>
<tr><td><?= e($r['nome']) ?></td><td><?= e($r['instituicao']) ?></td><td><?= dataBR($r['data_campanha']) ?></td><td><?= e($r['horario']) ?></td><td><?= e($r['cidade']) ?></td><td><?= e($r['status']) ?></td>
<td class="acoes"><a class="link" href="campanhas.php?editar=<?= (int)$r['id'] ?>">Editar</a>
<form method="post" onsubmit="return confirm('Excluir esta campanha?');"><?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-btn" type="submit">Excluir</button></form></td></tr>
<?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhuma campanha cadastrada.</div><?php endif; ?>
<?php adminBottom(); ?>
