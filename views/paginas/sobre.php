<section class="pagina-interna" aria-labelledby="titulo-pagina">
    <span class="etiqueta">SOBRE</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="introducao"><?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?></p>

    <div class="painel">
        <h2>O que acontece ao clicar no menu?</h2>
        <ol class="passos">
            <li>O navegador acessa <code>index.php?pagina=sobre</code>.</li>
            <li>O <strong>Controller</strong> solicita os dados ao <strong>Model</strong>.</li>
            <li>O <strong>layout</strong> monta o header, o conteúdo e o footer.</li>
        </ol>
        <p>O cabeçalho e o rodapé são reaproveitados nas três páginas.</p>
    </div>
</section>
