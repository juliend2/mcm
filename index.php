<?php

require 'vendor/autoload.php';

use Julien\Mcm\Content;

$c = new Content();
$c->getBody();

function not_found() {
  header('Content-Type: text/html');
  http_response_code(404);
  echo "Not found.";
}

function get_admin_handler() {
  header('Content-Type: text/html');
  echo "<html><head><title>MCM</title></head><body>Hello, World!</body></html>";
}

function get_all_pages_handler() {
  return 'bob';
}

function get_page_handler($id) {
  
}

$dispatcher = FastRoute\simpleDispatcher(function(FastRoute\RouteCollector $r) {
  $r->addRoute('GET', '/', 'get_admin_handler');
  $r->addRoute('GET', '/pages', 'get_all_pages_handler');
  // {id} must be a number (\d+)
  $r->addRoute('GET', '/page/{id:\d+}', 'get_page_handler');
  // The /{title} suffix is optional
  $r->addRoute('GET', '/articles/{id:\d+}[/{title}]', 'get_article_handler');
});

// Fetch method and URI from somewhere
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Strip query string (?foo=bar) and decode URI
if (false !== $pos = strpos($uri, '?')) {
  $uri = substr($uri, 0, $pos);
}
$uri = rawurldecode($uri);

function is_in_subdir($uri) {
  if (strlen(trim($uri, '/')) > 0 && trim($uri, '/') === basename(__DIR__)) {
    return true;
  }
  return false;
}

if (is_in_subdir($uri)) {
  $uri = substr($uri, strlen(trim($uri, '/')) + 1);
}

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);
switch ($routeInfo[0]) {
case FastRoute\Dispatcher::NOT_FOUND:
  die('Not found');
  // ... 404 Not Found
  break;
case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
  $allowedMethods = $routeInfo[1];
  die('not allowed');
  // ... 405 Method Not Allowed
  break;
case FastRoute\Dispatcher::FOUND:
  $handler = $routeInfo[1];
  $vars = $routeInfo[2];

  // Call the handler function
  call_user_func($handler, $vars);
  break;
}



