<?php
require_once __DIR__ . "/layouts/header.php";
require_once __DIR__ . "/layouts/footer.php";
//require_once __DIR__ . "./views/equipos/index.php";

// Autocarga de controladores
$url = isset($_GET['url']) ? $_GET['url'] : 'equipos/index';
$urlParts = explode('/', $url);

$controllerName = ucfirst($urlParts[0]) . 'Controller';
$actionName = isset($urlParts[1]) ? $urlParts[1] : 'index';

// Instanciar controlador
$controllerFile = 'controllers/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    $controller->{$actionName}();
} else {
    die("");
}
?>