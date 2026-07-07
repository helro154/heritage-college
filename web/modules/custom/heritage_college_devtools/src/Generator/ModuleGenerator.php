<?php

namespace Drupal\heritage_college_devtools\Generator;

class ModuleGenerator {
  public function preview(string $machine, string $name, string $description, string $package = 'Heritage College'): string {
    $class = $this->className($machine);
    $output = [];
    $output[] = "{$machine}.info.yml\n--------------------\n" . $this->infoYml($name, $description, $package);
    $output[] = "{$machine}.routing.yml\n--------------------\n" . $this->routingYml($machine, $name, $class);
    $output[] = "src/Controller/{$class}Controller.php\n--------------------\n" . $this->controllerPhp($machine, $name, $description, $class);
    return implode("\n", $output);
  }

  protected function infoYml(string $name, string $description, string $package): string {
    return "name: {$name}\ntype: module\ndescription: '{$description}'\ncore_version_requirement: ^10 || ^11\npackage: {$package}\n";
  }

  protected function routingYml(string $machine, string $name, string $class): string {
    return "{$machine}.dashboard:\n  path: '/admin/heritage-college/{$machine}'\n  defaults:\n    _controller: '\\Drupal\\{$machine}\\Controller\\{$class}Controller::dashboard'\n    _title: '{$name}'\n  requirements:\n    _permission: 'administer site configuration'\n";
  }

  protected function controllerPhp(string $machine, string $name, string $description, string $class): string {
    return "<?php\n\nnamespace Drupal\\{$machine}\\Controller;\n\nuse Drupal\\Core\\Controller\\ControllerBase;\n\nclass {$class}Controller extends ControllerBase {\n\n  public function dashboard(): array {\n    return [\n      '#markup' => '<h2>{$name}</h2><p>{$description}</p>',\n    ];\n  }\n\n}\n";
  }

  protected function className(string $machine): string {
    return str_replace(' ', '', ucwords(str_replace('_', ' ', $machine)));
  }
}
