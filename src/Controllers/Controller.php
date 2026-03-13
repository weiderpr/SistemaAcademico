<?php
namespace Controllers;

/**
 * Controller Base
 * Fornece métodos utilitários para renderizar Views e redirecionamentos.
 */
class Controller {

    /**
     * Renderiza uma view específica, injetando dados.
     * 
     * @param string $view Nome do arquivo PHP dentro de src/Views (ex: 'login/index')
     * @param array $data Dados a serem extraídos para a view (ex: ['titulo' => 'Login'])
     */
    protected function render($view, $data = []) {
        // Extrai as variáveis para que fiquem disponíveis no escopo da view
        extract($data);
        
        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        $layoutFile = __DIR__ . '/../Views/layout.php';

        if (file_exists($viewFile)) {
            // Inicia o buffer de saída
            ob_start();
            // Carrega o conteúdo específico da view
            require_once $viewFile;
            // Pega o conteúdo gerado
            $content = ob_get_clean();

            // Renderiza o Layout Principal, injetando o $content dentro dele
            if (file_exists($layoutFile)) {
                require_once $layoutFile;
            } else {
                echo $content;
            }
        } else {
            die("View '$view' não encontrada.");
        }
    }

    /**
     * Redireciona para uma URL específica usando header
     */
    protected function redirect($url) {
        header("Location: /public/index.php?url=" . $url);
        exit();
    }
}
