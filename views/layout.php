
<?php
$arquivoPagina = __DIR__ . '/paginas/' . $pagina['slug'] . '.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Arthur Rocha | Portfólio</title>
    <link rel="stylesheet" href="public/css/estilo.css">

    <style>
        #voltar-topo {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 50px;
            height: 50px;
            border: 1px solid #8b5cf6;
            border-radius: 14px;
            background: #211a3a;
            color: #c4b5fd;
            font-size: 24px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: 0.3s;
            z-index: 1000;
        }

        #voltar-topo.visivel {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #voltar-topo:hover {
            background: #7c3aed;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
        }
    </style>
</head>
<body>
    <a class="pular-conteudo" href="#conteudo">Pular para o conteúdo</a>

    <?php require __DIR__ . '/partials/header.php'; ?>

    <main class="container conteudo" id="conteudo">
        <?php require $arquivoPagina; ?>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>

    <button id="voltar-topo" aria-label="Voltar ao topo">↑</button>

    <script>
        const botaoTopo = document.getElementById("voltar-topo");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                botaoTopo.classList.add("visivel");
            } else {
                botaoTopo.classList.remove("visivel");
            }
        });

        botaoTopo.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>
</body>
</html>
