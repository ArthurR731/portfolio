<?php
// CONTROLLER: consulta o Model e escolhe a View.
require_once __DIR__ . '/../models/Pagina.php';

class SiteController
{
    public function exibir(string $slug): void
    {
        $model = new Pagina();
        $pagina = $model->buscar($slug);

        if ($pagina === null) {
            http_response_code(404);
            $pagina = [
                'slug' => 'erro404',
                'titulo' => 'Página não encontrada',
                'descricao' => 'A página solicitada não existe.'
            ];
        }

        require __DIR__ . '/../views/layout.php';
    }
}
