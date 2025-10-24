<?php
// Importa o autoload do Composer para carregar as rotas

require __DIR__ . '/../vendor/autoload.php';

// Obtém a URL do navegador

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

echo $url;

if($url == "/"){
  require __DIR__ . '/../app/views/home.php';
}


?>