<?php
// MODEL: disponibiliza os dados das páginas.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'Olá, mundo!',
                'descricao' => 'Um mini site demonstrando o padrão MVC com PHP puro.'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre o projeto',
                'descricao' => 'Conheça como Model, View e Controller trabalham juntos.'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Contato',
                'descricao' => 'Uma terceira página para demonstrar a navegação.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}
