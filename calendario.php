<?php
$pageTitle = 'Calendário';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
requireLogin();
$usuario = usuarioLogado();

$meses = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
$diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'salvar') {
        $localId = filter_input(INPUT_POST, 'local_id', FILTER_VALIDATE_INT) ?: 0;
        $data = trim((string)($_POST['data_doacao'] ?? ''));
        $horario = trim((string)($_POST['horario'] ?? ''));
        $obs = trim((string)($_POST['observacoes'] ?? ''));
        $dataOk = preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) && checkdate((int)substr($data, 5, 2), (int)substr($data, 8, 2), (int)substr($data, 0, 4));
        $localCheck = $pdo->prepare('SELECT id FROM locais WHERE id=?');
        $localCheck->execute([$localId]);
        if (!$dataOk || !$localCheck->fetchColumn() || ($horario !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $horario)) || mb_strlen($obs) > 500) {
            flash('erro', 'Confira a data, o local, o horário e as observações.');
        } else {
            $pdo->prepare('INSERT INTO agenda_doacoes (usuario_id,local_id,data_doacao,horario,observacoes) VALUES (?,?,?,?,?)')
                ->execute([$usuario['id'], $localId, $data, $horario !== '' ? $horario : null, $obs !== '' ? $obs : null]);
            $_POST['mes'] = substr($data, 0, 7);
            flash('ok', 'Sua intenção de doação foi adicionada ao calendário. Confirme o atendimento com a instituição.');
        }
    } elseif ($acao === 'excluir') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $pdo->prepare('DELETE FROM agenda_doacoes WHERE id=? AND usuario_id=?')->execute([$id, $usuario['id']]);
        flash('ok', 'Compromisso removido do seu calendário.');
    }
    $mesVolta = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string)($_POST['mes'] ?? '')) ? $_POST['mes'] : date('Y-m');
    header('Location: calendario.php?mes=' . urlencode($mesVolta));
    exit;
}

$mes = $_GET['mes'] ?? date('Y-m');
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $mes)) $mes = date('Y-m');
$primeiro = new DateTimeImmutable($mes . '-01');
$ultimo = $primeiro->modify('last day of this month');
$totalDias = (int)$primeiro->format('t');
$diaSemanaInicio = (int)$primeiro->format('w');
$anterior = $primeiro->modify('-1 month')->format('Y-m');
$proximo = $primeiro->modify('+1 month')->format('Y-m');
$tituloMes = $meses[(int)$primeiro->format('n')] . ' de ' . $primeiro->format('Y');
$hoje = date('Y-m-d');

$stmt = $pdo->prepare("SELECT c.id,c.nome,c.data_campanha,c.horario,c.cidade,c.status,i.nome AS instituicao,l.endereco
    FROM campanhas c JOIN instituicoes i ON i.id=c.instituicao_id JOIN locais l ON l.id=c.local_id
    WHERE c.data_campanha BETWEEN ? AND ? ORDER BY c.data_campanha,c.id");
$stmt->execute([$primeiro->format('Y-m-d'), $ultimo->format('Y-m-d')]);
$campanhas = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT a.*,l.cidade,l.endereco,l.telefone,i.nome AS instituicao
    FROM agenda_doacoes a JOIN locais l ON l.id=a.local_id JOIN instituicoes i ON i.id=l.instituicao_id
    WHERE a.usuario_id=? AND a.data_doacao BETWEEN ? AND ? ORDER BY a.data_doacao,a.horario,a.id");
$stmt->execute([$usuario['id'], $primeiro->format('Y-m-d'), $ultimo->format('Y-m-d')]);
$meusPlanos = $stmt->fetchAll();
$eventos = [];
foreach ($campanhas as $ev) $eventos[(int)date('j', strtotime($ev['data_campanha']))][] = ['tipo'=>'campanha','dados'=>$ev];
foreach ($meusPlanos as $ev) $eventos[(int)date('j', strtotime($ev['data_doacao']))][] = ['tipo'=>'pessoal','dados'=>$ev];
$locais = $pdo->query('SELECT l.id,l.cidade,l.endereco,i.nome AS instituicao FROM locais l JOIN instituicoes i ON i.id=l.instituicao_id ORDER BY l.cidade,i.nome')->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="page-header"><div class="container"><div class="eyebrow">Agenda pessoal</div><h1>Meu calendário de doação</h1><p class="muted">Escolha uma data e um local para registrar seu planejamento de doação.</p></div></section>
<section class="section"><div class="container">
<div class="notice"><strong>Atenção:</strong> este calendário é um lembrete pessoal, não confirma uma vaga nem substitui o agendamento oficial. Antes de ir, confirme horários, requisitos e necessidade de agendamento diretamente com a instituição. A equipe de saúde avaliará a aptidão para doar.</div>

<div class="card" style="margin-bottom:28px">
    <h2>Adicionar uma data para doar</h2>
    <?php if (!$locais): ?>
        <p class="muted">Ainda não há locais cadastrados. Consulte novamente mais tarde.</p>
    <?php else: ?>
    <form method="post" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="mes" value="<?= e($mes) ?>">
        <div class="field span-2"><label for="local-doacao">Onde pretende doar? *</label><select id="local-doacao" name="local_id" required><option value="">Selecione um local</option><?php foreach ($locais as $l): ?><option value="<?= (int)$l['id'] ?>"><?= e($l['instituicao'] . ' — ' . $l['endereco'] . ', ' . $l['cidade']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="data-doacao">Dia e data *</label><input id="data-doacao" type="date" name="data_doacao" min="<?= e($hoje) ?>" required><small id="dia-escolhido" class="muted">Selecione uma data para ver o dia da semana.</small></div>
        <div class="field"><label for="horario-doacao">Horário (opcional)</label><input id="horario-doacao" type="time" name="horario"></div>
        <div class="field span-2"><label for="obs-doacao">Observações (opcional)</label><textarea id="obs-doacao" name="observacoes" rows="2" maxlength="500" placeholder="Ex.: lembrar de confirmar o horário com o posto"></textarea></div>
        <div class="field filters-actions"><button class="btn btn-primary" type="submit">Salvar no meu calendário</button></div>
    </form>
    <?php endif; ?>
</div>

<div class="card">
    <div class="cal-nav">
        <a class="btn btn-secondary btn-sm" href="calendario.php?mes=<?= $anterior ?>" aria-label="Mês anterior">← Anterior</a>
        <h2><?= e($tituloMes) ?></h2>
        <a class="btn btn-secondary btn-sm" href="calendario.php?mes=<?= $proximo ?>" aria-label="Próximo mês">Próximo →</a>
    </div>
    <div class="calendar-wrap"><table class="calendar">
        <thead><tr><th>Dom</th><th>Seg</th><th>Ter</th><th>Qua</th><th>Qui</th><th>Sex</th><th>Sáb</th></tr></thead><tbody>
        <?php $celula=0; echo '<tr>'; for($i=0;$i<$diaSemanaInicio;$i++){echo '<td class="vazio"></td>';$celula++;}
        for($d=1;$d<=$totalDias;$d++){
            $dataCompleta=$primeiro->format('Y-m-').str_pad((string)$d,2,'0',STR_PAD_LEFT);
            echo '<td'.($dataCompleta===$hoje?' class="hoje"':'').'>' . $d;
            foreach($eventos[$d]??[] as $item){$ev=$item['dados']; if($item['tipo']==='campanha') echo '<div class="calendar-event">Campanha: '.e($ev['nome']).'<br>'.e($ev['horario']).'</div>'; else echo '<div class="calendar-event" style="background:#e8f5ee;color:#17643b">Minha doação: '.e($ev['horario'] ? substr($ev['horario'],0,5) : 'horário a confirmar').'<br>'.e($ev['cidade']).'</div>';}
            echo '</td>';$celula++;if($celula%7===0 && $d<$totalDias) echo '</tr><tr>';
        }
        while($celula%7!==0){echo '<td class="vazio"></td>';$celula++;} echo '</tr>'; ?>
        </tbody></table></div>
    <p class="muted" style="margin-top:12px">As campanhas públicas e os lembretes pessoais aparecem identificados de formas diferentes.</p>
</div>

<h2 style="margin-top:36px">Meus lembretes em <?= e($meses[(int)$primeiro->format('n')]) ?></h2>
<?php if ($meusPlanos): ?><div class="timeline">
<?php foreach($meusPlanos as $plano): $dataObj=new DateTimeImmutable($plano['data_doacao']); ?>
    <div class="timeline-item"><strong><?= $dataObj->format('d/m') ?></strong><div style="flex:1"><h3><?= e(ucfirst($diasSemana[(int)$dataObj->format('w')])) ?> — <?= e($plano['instituicao']) ?></h3><p class="muted"><?= e($plano['endereco']) ?> • <?= e($plano['cidade']) ?><?= $plano['horario'] ? ' • ' . e(substr($plano['horario'],0,5)) : '' ?></p><?php if($plano['observacoes']): ?><p><?= e($plano['observacoes']) ?></p><?php endif; ?></div>
    <form method="post" onsubmit="return confirm('Remover este lembrete?')"><?= csrf_field() ?><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$plano['id'] ?>"><input type="hidden" name="mes" value="<?= e($mes) ?>"><button class="link-btn" type="submit">Excluir</button></form></div>
<?php endforeach; ?></div><?php else: ?><div class="card empty">Você ainda não adicionou lembretes pessoais para este mês.</div><?php endif; ?>

<h2 style="margin-top:36px">Campanhas cadastradas em <?= e($meses[(int)$primeiro->format('n')]) ?></h2>
<?php if($campanhas): ?><div class="timeline"><?php foreach($campanhas as $ev): ?><a class="timeline-item" href="campanhas.php?abrir=<?= (int)$ev['id'] ?>&status=todas"><strong><?= date('d/m',strtotime($ev['data_campanha'])) ?></strong><div><h3><?= e($ev['nome']) ?></h3><p class="muted"><?= e($ev['instituicao']) ?> • <?= e($ev['endereco']) ?> • <?= e($ev['cidade']) ?> • <?= e($ev['horario']) ?></p></div></a><?php endforeach; ?></div><?php else: ?><div class="card empty">Nenhuma campanha pública cadastrada para este mês.</div><?php endif; ?>
</div></section>
<script>
(() => {
 const campo = document.getElementById('data-doacao');
 const saida = document.getElementById('dia-escolhido');
 if (!campo || !saida) return;
 const dias = ['domingo','segunda-feira','terça-feira','quarta-feira','quinta-feira','sexta-feira','sábado'];
 campo.addEventListener('change', () => {
   if (!campo.value) { saida.textContent = 'Selecione uma data para ver o dia da semana.'; return; }
   const [ano, mes, dia] = campo.value.split('-').map(Number);
   const data = new Date(ano, mes - 1, dia);
   saida.textContent = dias[data.getDay()] + ', ' + dia.toString().padStart(2,'0') + '/' + mes.toString().padStart(2,'0') + '/' + ano;
 });
})();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
