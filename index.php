<?php
/**
 * Ponto de Entrada / Front Controller
 * Redireciona todas as requisições para os controladores apropriados.
 */

session_start();

// Autoloader simples para as classes na pasta src/
spl_autoload_register(function ($class) {
    // Transforma "Controllers\UsuarioController" em "src/Controllers/UsuarioController.php"
    $path = __DIR__ . '/../src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

// Inclui as configurações de banco (poderia usar namespace e autoload também)
require_once __DIR__ . '/../src/Config/Database.php';

// Roteamento Básico
// URL esperada: /public/index.php?url=controller/acao/parametro
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'login';
$urlParts = explode('/', filter_var($url, FILTER_SANITIZE_URL));

$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'LoginController';
$action = isset($urlParts[1]) ? $urlParts[1] : 'index';

// Passamos o restante da URL como parâmetros para a ação
$params = array_slice($urlParts, 2);

// Verifica se o controlador existe
$controllerClass = "Controllers\\$controllerName";

if (class_exists($controllerClass)) {
    $controller = new $controllerClass();
    
    // Verifica se a ação existe no controlador
    if (method_exists($controller, $action)) {
        // Chama a ação passando os parâmetros
        call_user_func_array([$controller, $action], $params);
    } else {
        // Ação não encontrada (404)
        http_response_code(404);
        echo "Ação '$action' não encontrada no controlador '$controllerName'.";
    }
} else {
    // Controlador não encontrado (404)
    http_response_code(404);
    echo "Controlador '$controllerName' não encontrado.";
}
