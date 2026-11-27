<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdmin();

function adminTop(string $titulo): void {
    $atual = basename($_SERVER['SCRIPT_NAME']);
    $links = [
        'dashboard.php' => 'Dashboard',
        'usuarios.php' => 'Usuários',
        'campanhas.php' => 'Campanhas',
        'locais.php' => 'Locais',
        'instituicoes.php' => 'Instituições',
        'interessados.php' => 'Interessados',
    ];
    if ($atual === 'usuario.php') { $atual = 'usuarios.php'; }
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($titulo) ?> | Admin VivaSangue</title>
<link rel="icon" href="../assets/img/logo.svg" type="image/svg+xml">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
<aside class="admin-side">
    <a class="brand" href="dashboard.php"><img class="logo" src="../assets/img/logo.svg" alt="" width="36" height="36"><span>Viva<span>Sangue</span></span></a>
    <button class="admin-toggle" type="button" aria-expanded="false" aria-controls="admin-menu">Menu ☰</button>
    <nav id="admin-menu" class="admin-menu" aria-label="Menu administrativo">
        <?php foreach ($links as $arq => $rot): ?>
            <a href="<?= $arq ?>"<?= $atual === $arq ? ' class="ativo" aria-current="page"' : '' ?>><?= e($rot) ?></a>
        <?php endforeach; ?>
        <a href="../index.php">Ver site</a>
        <form method="post" action="../logout.php"><?= csrf_field() ?><button class="admin-logout" type="submit">Sair</button></form>
    </nav>
</aside>
<main class="admin-main">
<h1><?= e($titulo) ?></h1>
<?= flashShow() ?>
<?php
}

function adminBottom(): void {
    ?>
</main>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
<?php
}

function voltar(string $arquivo): void {
    header('Location: ' . $arquivo);
    exit;
}
