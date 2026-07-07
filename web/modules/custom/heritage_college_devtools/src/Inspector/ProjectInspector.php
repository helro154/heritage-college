<?php

namespace Drupal\heritage_college_devtools\Inspector;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Extension\ModuleHandlerInterface;
use Drupal\Core\Extension\ThemeHandlerInterface;

class ProjectInspector {
  public function __construct(
    protected ModuleHandlerInterface $moduleHandler,
    protected ThemeHandlerInterface $themeHandler,
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public function summary(): array {
    $node_types = [];
    if ($this->entityTypeManager->hasDefinition('node_type')) {
      foreach ($this->entityTypeManager->getStorage('node_type')->loadMultiple() as $id => $type) {
        $node_types[$id] = $type->label();
      }
    }
    return [
      'Drupal version' => \Drupal::VERSION,
      'Installed module count' => count($this->moduleHandler->getModuleList()),
      'Default theme' => $this->themeHandler->getDefault(),
      'Content types' => $node_types,
    ];
  }
}
