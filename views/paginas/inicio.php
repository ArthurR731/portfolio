<section class="hero" aria-labelledby="titulo-pagina">
    <span class="etiqueta">EXEMPLO DE PHP MVC</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="introducao"><?= htmlspecialchars($pagina['descricao'], ENT_QUOTES, 'UTF-8') ?></p>
    <a class="botao" href="?pagina=sobre">Entender o MVC <span aria-hidden="true">→</span></a>
</section>

<section class="secao" aria-labelledby="titulo-recursos">
    <h2 id="titulo-recursos">Três responsabilidades, um mini site</h2>
    <div class="grade">
        <article class="cartao">
            <span class="numero">01</span>
            <h3>Model</h3>
            <p>Guarda e fornece os dados das páginas.</p>
        </article>
        <article class="cartao">
            <span class="numero">02</span>
            <h3>View</h3>
            <p>Apresenta o HTML, o cabeçalho e o rodapé.</p>
        </article>
        <article class="cartao">
            <span class="numero">03</span>
            <h3>Controller</h3>
            <p>Recebe a rota, consulta o Model e escolhe a View.</p>
        </article>
    </div>
</section>
