<?php
$pageTitle = 'Campanhas';
require_once __DIR__ . '/config/database.php';
require __DIR__ . '/includes/header.php';

$cidade = trim($_GET['cidade'] ?? '');
$data   = trim($_GET['data'] ?? '');
$inst   = filter_input(INPUT_GET, 'instituicao', FILTER_VALIDATE_INT) ?: 0;
$tipo   = trim($_GET['tipo'] ?? '');
$status = $_GET['status'] ?? 'ativas';

$where = [];
$params = [];
if ($cidade !== '') { $where[] = 'c.cidade = ?'; $params[] = $cidade; }
if ($data !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) { $where[] = 'c.data_campanha = ?'; $params[] = $data; }
if ($inst) { $where[] = 'c.instituicao_id = ?'; $params[] = $inst; }
if ($tipo !== '' && in_array($tipo, tiposSanguineos(), true)) { $where[] = 'c.tipo_sanguineo_solicitado = ?'; $params[] = $tipo; }
if (in_array($status, ['Agendada', 'Em andamento', 'Encerrada'], true)) {
    $where[] = 'c.status = ?'; $params[] = $status;
} elseif ($status === 'ativas') {
    $where[] = "c.status IN ('Agendada','Em andamento')";
}

$sql = "SELECT c.*, i.nome AS instituicao, i.telefone, i.site_oficial, l.endereco
        FROM campanhas c
        JOIN instituicoes i ON i.id = c.instituicao_id
        JOIN locais l ON l.id = c.local_id"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY c.data_campanha ASC, c.id ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$campanhas = $stmt->fetchAll();

$cidades = $pdo->query('SELECT DISTINCT cidade FROM campanhas ORDER BY cidade')->fetchAll(PDO::FETCH_COLUMN);
$instituicoes = $pdo->query('SELECT id, nome FROM instituicoes ORDER BY nome')->fetchAll();
?>

<section class="page-header"><div class="container"><div class="eyebrow">Campanhas</div><h1>Campanhas de doação</h1><p class="muted">Confira as campanhas cadastradas e confirme os detalhes diretamente com a instituição responsável.</p></div></section>
<section class="section"><div class="container">

<form class="filters" method="get" action="campanhas.php">
    <div class="field"><label for="f-cidade">Cidade</label>
        <select id="f-cidade" name="cidade"><option value="">Todas</option>
        <?php foreach ($cidades as $c): ?><option <?= $cidade === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?>
        </select></div>
    <div class="field"><label for="f-data">Data</label><input id="f-data" type="date" name="data" value="<?= e($data) ?>"></div>
    <div class="field"><label for="f-inst">Instituição</label>
        <select id="f-inst" name="instituicao"><option value="">Todas</option>
        <?php foreach ($instituicoes as $i): ?><option value="<?= (int)$i['id'] ?>" <?= $inst === (int)$i['id'] ? 'selected' : '' ?>><?= e($i['nome']) ?></option><?php endforeach; ?>
        </select></div>
    <div class="field"><label for="f-tipo">Tipo sanguíneo solicitado</label>
        <select id="f-tipo" name="tipo"><option value="">Qualquer</option>
        <?php foreach (tiposSanguineos() as $t): ?><option <?= $tipo === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
        </select></div>
    <div class="field"><label for="f-status">Situação</label>
        <select id="f-status" name="status">
            <option value="ativas" <?= $status === 'ativas' ? 'selected' : '' ?>>Agendadas e em andamento</option>
            <option value="todas" <?= $status === 'todas' ? 'selected' : '' ?>>Todas</option>
            <option value="Encerrada" <?= $status === 'Encerrada' ? 'selected' : '' ?>>Encerradas</option>
        </select></div>
    <div class="field filters-actions"><button class="btn btn-primary" type="submit">Filtrar</button><a class="btn btn-secondary" href="campanhas.php">Limpar</a></div>
</form>

<?php if ($campanhas): ?>
<div class="grid grid-3">
<?php foreach ($campanhas as $c):
    $mapa = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($c['endereco'] . ', ' . $c['cidade']);
?>
<article class="card campaign-card" data-campanha-id="<?= (int)$c['id'] ?>">
    <span class="badge <?= $c['status'] === 'Encerrada' ? 'off' : '' ?>"><?= e($c['status']) ?></span>
    <h3><?= e($c['nome']) ?></h3>
    <p class="muted"><?= e($c['instituicao']) ?></p>
    <p><strong>Data:</strong> <?= dataBR($c['data_campanha']) ?> • <?= e($c['horario']) ?><br>
       <strong>Local:</strong> <?= e($c['endereco']) ?>, <?= e($c['cidade']) ?><?php if ($c['tipo_sanguineo_solicitado']): ?><br><strong>Tipo solicitado:</strong> <?= e($c['tipo_sanguineo_solicitado']) ?><?php endif; ?></p>
    <p><a class="link" href="<?= e($mapa) ?>" target="_blank" rel="noopener">Ver localização no mapa</a></p>
    <button class="btn btn-primary js-detalhes" type="button"
        data-id="<?= (int)$c['id'] ?>"
        data-nome="<?= e($c['nome']) ?>"
        data-instituicao="<?= e($c['instituicao']) ?>"
        data-data="<?= e(dataBR($c['data_campanha'])) ?>"
        data-horario="<?= e($c['horario']) ?>"
        data-local="<?= e($c['endereco'] . ' — ' . $c['cidade']) ?>"
        data-status="<?= e($c['status']) ?>"
        data-tipo="<?= e((string)$c['tipo_sanguineo_solicitado']) ?>"
        data-info="<?= e((string)$c['informacoes']) ?>"
        data-telefone="<?= e((string)$c['telefone']) ?>"
        data-site="<?= e((string)$c['site_oficial']) ?>"
        data-mapa="<?= e($mapa) ?>">Ver detalhes</button>
</article>
<?php endforeach; ?>
</div>
<?php else: ?>
    <div class="card empty">Nenhuma campanha encontrada para os filtros escolhidos.</div>
<?php endif; ?>
</div></section>

<dialog id="modal-campanha" class="modal" aria-labelledby="m-nome">
    <div class="modal-body">
        <button class="modal-close" type="button" aria-label="Fechar">×</button>
        <span class="badge" id="m-status"></span>
        <h2 id="m-nome"></h2>
        <ul class="info-list">
            <li><strong>Instituição:</strong> <span id="m-instituicao"></span></li>
            <li><strong>Data e horário:</strong> <span id="m-data"></span> • <span id="m-horario"></span></li>
            <li><strong>Local:</strong> <span id="m-local"></span></li>
            <li id="m-tipo-li"><strong>Tipo sanguíneo solicitado:</strong> <span id="m-tipo"></span></li>
            <li id="m-telefone-li"><strong>Telefone:</strong> <span id="m-telefone"></span></li>
        </ul>
        <p class="muted" id="m-info"></p>
        <p class="links-row"><a class="btn btn-outline btn-sm" id="m-mapa" target="_blank" rel="noopener" href="#">Ver no mapa</a>
        <a class="btn btn-outline btn-sm" id="m-site" target="_blank" rel="noopener" href="#">Site oficial</a></p>
        <hr>
        <h3>Tenho interesse</h3>
        <p class="muted">Registre seu interesse. Esta ação não é um agendamento: confirme com a instituição.</p>
        <form id="form-interesse" data-nome="<?= e($usuario['nome'] ?? '') ?>" data-email="<?= e($usuario['email'] ?? '') ?>">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="campanha_id" id="m-campanha-id">
            <div class="field"><label for="i-nome">Nome</label><input id="i-nome" name="nome" required maxlength="120"></div>
            <div class="field"><label for="i-email">E-mail</label><input id="i-email" type="email" name="email" required maxlength="160"></div>
            <label class="check"><input type="checkbox" name="consentimento" required> Concordo em compartilhar meu nome e e-mail com a equipe do VivaSangue para esta finalidade (LGPD).</label>
            <button class="btn btn-primary" type="submit">Registrar interesse</button>
            <p id="i-msg" class="form-msg" role="status"></p>
        </form>
    </div>
</dialog>

<?php require __DIR__ . '/includes/footer.php'; ?>
