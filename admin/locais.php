<?php
require __DIR__ . '/_layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? '';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($acao === 'salvar') {
        $inst = filter_input(INPUT_POST, 'instituicao_id', FILTER_VALIDATE_INT) ?: 0;
        $cidade = trim((string)($_POST['cidade'] ?? ''));
        $regiao = trim((string)($_POST['regiao'] ?? ''));
        $end = trim((string)($_POST['endereco'] ?? ''));
        $hor = trim((string)($_POST['horario'] ?? ''));
        $tipo = trim((string)($_POST['tipo_atendimento'] ?? ''));
        $lat = trim((string)($_POST['latitude'] ?? ''));
        $lng = trim((string)($_POST['longitude'] ?? ''));
        $telefone = trim((string)($_POST['telefone'] ?? ''));
        $ok = $inst && $cidade !== '' && $end !== ''
            && ($lat === '' || (is_numeric($lat) && abs((float)$lat) <= 90))
            && ($lng === '' || (is_numeric($lng) && abs((float)$lng) <= 180));
        if (!$ok) {
            flash('erro', 'Preencha instituição, cidade e endereço. Latitude/longitude, se informadas, devem ser válidas.');
        } else {
            $dados = [$inst, $cidade, $regiao ?: null, $end, $hor ?: null, $tipo ?: null, $lat === '' ? null : $lat, $lng === '' ? null : $lng, $telefone ?: null];
            if ($id) {
                $pdo->prepare('UPDATE locais SET instituicao_id=?, cidade=?, regiao=?, endereco=?, horario=?, tipo_atendimento=?, latitude=?, longitude=?, telefone=? WHERE id=?')->execute([...$dados, $id]);
            } else {
                $pdo->prepare('INSERT INTO locais (instituicao_id, cidade, regiao, endereco, horario, tipo_atendimento, latitude, longitude, telefone) VALUES (?,?,?,?,?,?,?,?,?)')->execute($dados);
            }
            flash('ok', 'Local salvo.');
        }
    } elseif ($acao === 'excluir' && $id) {
        try {
            $pdo->prepare('DELETE FROM locais WHERE id = ?')->execute([$id]);
            flash('ok', 'Local excluído.');
        } catch (PDOException $ex) {
            flash('erro', 'Não é possível excluir: há campanhas vinculadas a este local.');
        }
    }
    voltar('locais.php');
}

$edit = null;
if ($eid = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT)) {
    $s = $pdo->prepare('SELECT * FROM locais WHERE id = ?');
    $s->execute([$eid]);
    $edit = $s->fetch() ?: null;
}
$instituicoes = $pdo->query('SELECT id, nome FROM instituicoes ORDER BY nome')->fetchAll();
$lista = $pdo->query('SELECT l.*, i.nome AS instituicao FROM locais l JOIN instituicoes i ON i.id = l.instituicao_id ORDER BY l.cidade, i.nome')->fetchAll();

adminTop('Locais');
?>
<?php if (!$instituicoes): ?>
    <div class="card empty">Cadastre uma <a class="link" href="instituicoes.php">instituição</a> antes de adicionar locais.</div>
<?php else: ?>
<div class="card">
    <h2><?= $edit ? 'Editar local' : 'Novo local' ?></h2>
    <form method="post" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="field"><label for="inst">Instituição *</label><select id="inst" name="instituicao_id" required><option value="">Selecione</option>
            <?php foreach ($instituicoes as $i): ?><option value="<?= (int)$i['id'] ?>" <?= (int)($edit['instituicao_id'] ?? 0) === (int)$i['id'] ? 'selected' : '' ?>><?= e($i['nome']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="cidade">Cidade *</label><input id="cidade" name="cidade" required maxlength="100" value="<?= e($edit['cidade'] ?? '') ?>"></div>
        <div class="field"><label for="regiao">Região</label><input id="regiao" name="regiao" maxlength="100" value="<?= e($edit['regiao'] ?? '') ?>"></div>
        <div class="field"><label for="end">Endereço *</label><input id="end" name="endereco" required maxlength="255" value="<?= e($edit['endereco'] ?? '') ?>"></div>
        <div class="field"><label for="hor">Horário de atendimento</label><input id="hor" name="horario" maxlength="160" placeholder="Seg–Sex, 08:00–16:00" value="<?= e($edit['horario'] ?? '') ?>"></div>
        <div class="field"><label for="tipo">Tipo de atendimento</label><input id="tipo" name="tipo_atendimento" maxlength="100" placeholder="Posto fixo, Campanha..." value="<?= e($edit['tipo_atendimento'] ?? '') ?>"></div>
        <div class="field"><label for="telefone">Telefone do local</label><input id="telefone" name="telefone" maxlength="30" value="<?= e($edit['telefone'] ?? '') ?>"></div>
        <div class="field"><label for="lat">Latitude</label><input id="lat" name="latitude" value="<?= e((string)($edit['latitude'] ?? '')) ?>"></div>
        <div class="field"><label for="lng">Longitude</label><input id="lng" name="longitude" value="<?= e((string)($edit['longitude'] ?? '')) ?>"></div>
        <div class="field filters-actions"><button class="btn btn-primary" type="submit">Salvar</button><?php if ($edit): ?><a class="btn btn-secondary" href="locais.php">Cancelar</a><?php endif; ?></div>
    </form>
</div>
<?php endif; ?>
<h2 style="margin-top:30px">Cadastrados</h2>
<?php if ($lista): ?>
<div class="table-wrap"><table><tr><th>Instituição</th><th>Cidade</th><th>Endereço</th><th>Horário</th><th>Telefone</th><th>Atendimento</th><th></th></tr>
<?php foreach ($lista as $r): ?>
<tr><td><?= e($r['instituicao']) ?></td><td><?= e($r['cidade']) ?></td><td><?= e($r['endereco']) ?></td><td><?= e((string)$r['horario']) ?: '—' ?></td><td><?= e((string)$r['telefone']) ?: '—' ?></td><td><?= e((string)$r['tipo_atendimento']) ?: '—' ?></td>
<td class="acoes"><a class="link" href="locais.php?editar=<?= (int)$r['id'] ?>">Editar</a>
<form method="post" onsubmit="return confirm('Excluir este local?');"><?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="link-btn" type="submit">Excluir</button></form></td></tr>
<?php endforeach; ?>
</table></div>
<?php else: ?><div class="card empty">Nenhum local cadastrado.</div><?php endif; ?>
<?php adminBottom(); ?>
