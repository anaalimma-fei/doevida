<?php
require_once __DIR__ . '/../config/auth.php';
$pageTitle = $pageTitle ?? 'VivaSangue';
$paginaAtual = basename($_SERVER['SCRIPT_NAME']);
$usuario = usuarioLogado();
$menu = [
    'index.php' => 'Início',
    'onde-doar.php' => 'Onde doar',
    'campanhas.php' => 'Campanhas',
    'calendario.php' => 'Calendário',
    'quiz.php' => 'Quiz',
    'como-doar.php' => 'Como doar',
    'tipos-sanguineos.php' => 'Tipos sanguíneos',
    'faq.php' => 'Dúvidas',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="VivaSangue — informações sobre doação de sangue, campanhas e locais oficiais.">
    <title><?= e($pageTitle) ?> | VivaSangue</title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
<header class="navbar">
    <a class="brand" href="index.php" aria-label="VivaSangue - página inicial">
        <img class="logo" src="assets/img/logo.svg" alt="" width="36" height="36">
        <span>Viva<span>Sangue</span></span>
    </a>
    <button class="menu-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="menu-principal">☰</button>
    <nav class="nav-links" id="menu-principal" aria-label="Navegação principal">
        <?php foreach ($menu as $arquivo => $rotulo): ?>
            <a href="<?= $arquivo ?>"<?= $paginaAtual === $arquivo ? ' class="ativo" aria-current="page"' : '' ?>><?= e($rotulo) ?></a>
        <?php endforeach; ?>
        <span class="nav-user">
        <?php if ($usuario): ?>
            <span class="nav-hello">Olá, <?= e(explode(' ', $usuario['nome'])[0]) ?></span>
            <?php if ($usuario['perfil'] === 'admin'): ?>
                <a class="btn btn-outline btn-sm" href="admin/dashboard.php">Painel admin</a>
            <?php endif; ?>
            <form method="post" action="logout.php" class="inline-form">
                <?= csrf_field() ?>
                <button class="btn btn-secondary btn-sm" type="submit">Sair</button>
            </form>
        <?php else: ?>
            <a class="btn btn-primary btn-sm" href="login.php">Entrar</a>
        <?php endif; ?>
        </span>
    </nav>
</header>
<main id="conteudo">
<?php if (!empty($_SESSION['flash'])): ?><div class="container flash-wrap"><?= flashShow() ?></div><?php endif; ?>
