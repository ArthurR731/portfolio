<?php
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'Olá, sou Arthur Rocha',
                'descricao' => 'Estudante de tecnologia e desenvolvedor web em formação. Conheça meus projetos e habilidades.'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre mim',
                'descricao' => 'Conheça minha trajetória, meus conhecimentos e meus objetivos na área da tecnologia.'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Vamos conversar?',
                'descricao' => 'Entre em contato comigo e conheça mais sobre meu trabalho.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}