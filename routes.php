<?php

$page = basename($_SERVER['REQUEST_URI'] ?? '');

$routes = [
    'blj_starterkit'    => 'views/home_view.php', 
    'home'          => 'views/home_view.php',
    'blog'          => 'views/blog_view.php',
    'about'         => 'views/about_view.php'
];

if (array_key_exists($page, $routes)) {
    require $routes[$page];
} 
else {
    require 'views/404_view.php';
    http_response_code(404);
}
