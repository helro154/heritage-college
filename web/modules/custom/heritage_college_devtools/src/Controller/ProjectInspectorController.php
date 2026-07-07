<?php

namespace Drupal\heritage_college_devtools\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\heritage_college_devtools\Inspector\ProjectInspector;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ProjectInspectorController extends ControllerBase {
  public function __construct(protected ProjectInspector $inspector) {}
  public static function create(ContainerInterface $container): self {
    return new static($container->get('heritage_college_devtools.project_inspector'));
  }
  public function overview(): array {
    $rows = [];
    foreach ($this->inspector->summary() as $label => $value) {
      $rows[] = [$label, is_array($value) ? implode(', ', $value) : $value];
    }
    return [
      '#type' => 'table',
      '#header' => ['Item', 'Value'],
      '#rows' => $rows,
    ];
  }
}
