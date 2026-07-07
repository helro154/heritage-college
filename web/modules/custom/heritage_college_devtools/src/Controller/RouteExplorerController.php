<?php

namespace Drupal\heritage_college_devtools\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\heritage_college_devtools\Inspector\RouteInspector;
use Symfony\Component\DependencyInjection\ContainerInterface;

class RouteExplorerController extends ControllerBase {
  public function __construct(protected RouteInspector $routeInspector) {}
  public static function create(ContainerInterface $container): self {
    return new static($container->get('heritage_college_devtools.route_inspector'));
  }
  public function list(): array {
    $rows = [];
    foreach ($this->routeInspector->find('', 75) as $name => $route) {
      $rows[] = [$name, $route['path'], $route['controller']];
    }
    return [
      '#type' => 'table',
      '#header' => ['Route name', 'Path', 'Controller/Form'],
      '#rows' => $rows,
      '#empty' => $this->t('No routes found.'),
    ];
  }
}
