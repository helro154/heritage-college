<?php

namespace Drupal\heritage_college_devtools\AI;

class PromptBuilder {
  public function build(string $task_type, string $prompt, array $context = []): string {
    $context_lines = [];
    foreach ($context as $key => $value) {
      $context_lines[] = $key . ': ' . (is_scalar($value) ? $value : json_encode($value));
    }
    return "You are a senior Drupal architect helping with a Drupal portfolio project called Heritage College CMS.\n"
      . "Task type: {$task_type}\n\n"
      . "Project context:\n" . implode("\n", $context_lines) . "\n\n"
      . "User request:\n{$prompt}\n\n"
      . "Provide Drupal 10/11-compatible guidance, code, YAML, and next steps where useful.";
  }
}
