<?php

require __DIR__ . "/Config/Config.php";

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', $uri);

// print_r($uri);
// print_r($_SERVER);
// exit;


// localhost:8080/api/v1/user/list?limit=10
// Parte analisada: /api/v1/user/list?limit=10

if ((isset($uri[1]) && $uri[1] != 'api') || (isset($uri[2]) && $uri[2] != 'v1')) {
    header("HTTP/1.1 404 Not Found");
    exit();
} else if (
        (
            isset($uri[3])
            && ($uri[3]  != 'user')
            && ($uri[3]  != 'users')                   
        ) 
        || !isset($uri[4])
    ) {
    header("HTTP/1.1 404 Not Found");
    exit();
}



require ROOT_PATH . "/Controller/API/UserController.php";

// print_r($uri);    
// exit;

$user = new UserController();

$methodName = $uri[4] . 'Action';
// print_r($uri); 
// print_r($methodName);
// exit;

$user->{$methodName}();




// --------------------------------
// <!-- Start PHP Server -->
// <!-- $ php -S localhost:8080 -->

// <!-- Close PHP Server on Linux -->
// <!-- $ pkill -9 php -->
// --------------------------------
