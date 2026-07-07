<?php

namespace Drupal\heritage_college_devtools\AI;

use Drupal\Core\Config\ConfigFactoryInterface;

class ProviderManager {
  public function __construct(
    protected ConfigFactoryInterface $configFactory,
    protected AiProviderInterface $anthropicProvider,
  ) {}

  public function provider(): AiProviderInterface {
    return $this->anthropicProvider;
  }

  public function ask(string $prompt, array $context = []): string {
    return $this->provider()->ask($prompt, $context);
  }
}
