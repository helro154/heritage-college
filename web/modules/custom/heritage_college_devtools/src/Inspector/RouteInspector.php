<?php

namespace Drupal\heritage_college_devtools\Inspector;

use Drupal\Core\Routing\RouteProviderInterface;

class RouteInspector {
  public function __construct(protected RouteProviderInterface $routeProvider) {}

  public function find(string $contains = 'heritage_college', int $limit = 100): array {
    $routes = [];
    foreach ($this->routeProvider->getAllRoutes() as $name => $route) {
      if ($contains === '' || str_contains($name, $contains) || str_contains($route->getPath(), $contains)) {
        $routes[$name] = [
          'path' => $route->getPath(),
          'controller' => $route->getDefault('_controller') ?: $route->getDefault('_form') ?: '',
        ];
      }
      if (count($routes) >= $limit) {
        break;
      }
    }
    return $routes;
  }
}
