
<section class="hero">
    <div class="hero-conteudo">
        <span class="destaque">Estudante de Informática</span>
        <h1>Olá, sou <span>Arthur Rocha</span></h1>
        <p>
            Sou estudante de Ensino Médio Técnico em Informática e desenvolvedor web em formação.
            Gosto de criar sites, sistemas e jogos utilizando programação.
        </p>
        <div class="hero-botoes">
            <a href="#projetos" class="btn">Ver projetos</a>
            <a href="https://github.com/ArthurR731" target="_blank" class="btn-secundario">Meu GitHub</a>
        </div>
    </div>
    <div class="hero-avatar">
        <span>AR</span>
    </div>
</section>

<section class="tecnologias">
    <h2>Tecnologias que conheço</h2>
    <div class="tags">
        <span>HTML</span>
        <span>CSS</span>
        <span>JavaScript</span>
        <span>PHP</span>
        <span>MySQL</span>
        <span>Git</span>
        <span>GitHub</span>
        <span>VS Code</span>
    </div>
</section>

<section id="projetos" class="projetos">
    <h2>Meus projetos</h2>
    <p>Alguns dos projetos que desenvolvi durante meus estudos.</p>

    <div class="projetos-grid">

        <div class="card-projeto animar">
            <h3>TechLoja</h3>
            <p>Loja virtual de eletrônicos com exibição de produtos e integração com banco de dados.</p>
            <div class="tags">
                <span>PHP</span>
                <span>JavaScript</span>
                <span>MySQL</span>
            </div>
            <a href="https://github.com/ArthurR731" target="_blank">Ver no GitHub</a>
        </div>

        <div class="card-projeto animar">
            <h3>Violet Vibes</h3>
            <p>Aplicação para organizar músicas e playlists, com cadastro e consulta de dados.</p>
            <div class="tags">
                <span>PHP</span>
                <span>JavaScript</span>
                <span>MySQL</span>
            </div>
            <a href="https://github.com/ArthurR731" target="_blank">Ver no GitHub</a>
        </div>

        <div class="card-projeto animar">
            <h3>Snake</h3>
            <p>Jogo da cobrinha com movimentação, pontuação, comida e sistema de reinício.</p>
            <div class="tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>JavaScript</span>
            </div>
            <a href="https://github.com/ArthurR731" target="_blank">Ver no GitHub</a>
        </div>

        <div class="card-projeto animar">
            <h3>Breakout</h3>
            <p>Jogo em que o jogador controla uma plataforma para rebater a bola e destruir blocos.</p>
            <div class="tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>JavaScript</span>
            </div>
            <a href="https://github.com/ArthurR731" target="_blank">Ver no GitHub</a>
        </div>

        <div class="card-projeto animar">
            <h3>Shooter</h3>
            <p>Jogo de tiro com inimigos, disparos, pontuação, vidas e efeitos de partículas.</p>
            <div class="tags">
                <span>HTML</span>
                <span>CSS</span>
                <span>JavaScript</span>
            </div>
            <a href="https://github.com/ArthurR731" target="_blank">Ver no GitHub</a>
        </div>

    </div>
</section>

<script>
    const cards = document.querySelectorAll(".animar");

    const observador = new IntersectionObserver((entradas) => {
        entradas.forEach((entrada) => {
            if (entrada.isIntersecting) {
                entrada.target.classList.add("visivel");
                observador.unobserve(entrada.target);
            }
        });
    }, {
        threshold: 0.15
    });

    cards.forEach((card) => {
        observador.observe(card);
    });
</script>
