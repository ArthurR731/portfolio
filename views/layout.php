<?php
// VIEW: estrutura HTML compartilhada por todas as páginas.
// O slug só vem do Model (lista permitida) ou do Controller (erro404).
$arquivoPagina = __DIR__ . '/paginas/' . $pagina['slug'] . '.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?> | Mini Site MVC</title>
    <link rel="stylesheet" href="public/css/estilo.css">
</head>
<body>
    <a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container conteudo" id="conteudo">
        <?php require $arquivoPagina; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
