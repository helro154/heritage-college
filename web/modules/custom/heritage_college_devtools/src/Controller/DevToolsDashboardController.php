<?php

namespace Drupal\heritage_college_devtools\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Link;
use Drupal\Core\Url;

class DevToolsDashboardController extends ControllerBase {
  public function dashboard(): array {
    $items = [
      ['AI Assistant', 'heritage_college_devtools.ai_assistant', 'Ask Drupal development questions and generate code guidance.'],
      ['Module Generator', 'heritage_college_devtools.module_generator', 'Preview starter files for a custom Drupal module.'],
      ['Route Explorer', 'heritage_college_devtools.route_explorer', 'Browse project routes.'],
      ['Project Inspector', 'heritage_college_devtools.project_inspector', 'View Drupal version, theme, modules, and content types.'],
      ['Settings', 'heritage_college_devtools.settings', 'Configure AI provider settings.'],
    ];
    $cards = [];
    foreach ($items as $item) {
      $cards[] = [
        '#type' => 'container',
        '#attributes' => ['class' => ['hc-devtools-card']],
        'title' => Link::fromTextAndUrl($item[0], Url::fromRoute($item[1]))->toRenderable(),
        'desc' => ['#markup' => '<p>' . $item[2] . '</p>'],
      ];
    }
    return [
      '#attached' => ['library' => ['heritage_college_devtools/devtools']],
      'intro' => ['#markup' => '<p>Developer toolkit for Heritage College CMS.</p>'],
      'cards' => [
        '#type' => 'container',
        '#attributes' => ['class' => ['hc-devtools-grid']],
        'items' => $cards,
      ],
    ];
  }
}
