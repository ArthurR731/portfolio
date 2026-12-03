# Mini Site PHP MVC — 3 páginas

Exemplo simples para iniciantes com **PHP puro**, sem framework e sem banco de dados.

## Executar

É necessário ter o PHP 8.0 ou superior instalado.

1. Abra o terminal na pasta `mini-site-mvc-php`.
2. Execute:

   ```bash
   php -S localhost:8000
   ```

3. Abra [http://localhost:8000](http://localhost:8000).

Alternativa: coloque a pasta no `htdocs` do XAMPP e visite `http://localhost/mini-site-mvc-php/`.

## Páginas

- `?pagina=inicio` — Início
- `?pagina=sobre` — Sobre
- `?pagina=contato` — Contato
- Outra página (exemplo: `?pagina=teste`) — erro HTTP 404.

## Estrutura e responsabilidades

```text
mini-site-mvc-php/
├── index.php                  # Recebe a rota
├── controllers/
│   └── SiteController.php     # Decide qual página exibir
├── models/
│   └── Pagina.php             # Armazena os dados das 3 páginas
├── views/
│   ├── layout.php             # Monta a estrutura HTML
│   ├── partials/
│   │   ├── header.php         # Cabeçalho e menu
│   │   └── footer.php         # Rodapé
│   └── paginas/
│       ├── inicio.php         # Conteúdo da página inicial
│       ├── sobre.php          # Conteúdo da página sobre
│       ├── contato.php        # Conteúdo da página contato
│       └── erro404.php        # Conteúdo da página de erro
└── public/
    └── css/
        └── estilo.css         # Estilos responsivos
```

## Fluxo

`Navegador → index.php → SiteController → Pagina (Model) → layout + página (View) → HTML`

Os arquivos `header.php` e `footer.php` são reaproveitados nas três páginas. Para adicionar outra página, inclua o item no array de `models/Pagina.php`, crie o arquivo correspondente em `views/paginas/` e acrescente o link ao menu no `views/partials/header.php`.

**Nota:** o endereço `contato@example.com` é fictício; substitua pelo contato desejado. Não existe envio de formulário neste exemplo.
