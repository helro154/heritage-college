<?php

namespace Drupal\heritage_college_devtools\AI;

interface AiProviderInterface {
  public function ask(string $prompt, array $context = []): string;
}
