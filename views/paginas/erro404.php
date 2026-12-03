<section class="pagina-interna" aria-labelledby="titulo-pagina">
    <span class="etiqueta">ERRO 404</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="introducao"><?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
    <a class="botao" href="?pagina=inicio">Voltar ao início</a>
</section>
