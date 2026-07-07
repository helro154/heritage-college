<?php

namespace Drupal\heritage_college_devtools\AI;

use Drupal\Core\Config\ConfigFactoryInterface;
use GuzzleHttp\ClientInterface;
use Psr\Log\LoggerInterface;

class AnthropicProvider implements AiProviderInterface {
  public function __construct(
    protected ClientInterface $httpClient,
    protected ConfigFactoryInterface $configFactory,
    protected LoggerInterface $logger,
  ) {}

  public function ask(string $prompt, array $context = []): string {
    $config = $this->configFactory->get('heritage_college_devtools.settings');
    $api_key = $config->get('anthropic_api_key');
    if (empty($api_key)) {
      return 'Anthropic API key is not configured. Add it under DevTools Settings.';
    }

    try {
      $response = $this->httpClient->post('https://api.anthropic.com/v1/messages', [
        'headers' => [
          'x-api-key' => $api_key,
          'anthropic-version' => '2023-06-01',
          'content-type' => 'application/json',
        ],
        'json' => [
          'model' => $config->get('anthropic_model') ?: 'claude-sonnet-4-5',
          'max_tokens' => (int) ($config->get('max_tokens') ?: 1200),
          'messages' => [
            ['role' => 'user', 'content' => $prompt],
          ],
        ],
        'timeout' => 60,
      ]);
      $data = json_decode($response->getBody()->getContents(), TRUE);
      return $data['content'][0]['text'] ?? 'No text response returned from Anthropic.';
    }
    catch (\Throwable $e) {
      $this->logger->error('Anthropic request failed: @message', ['@message' => $e->getMessage()]);
      return 'AI request failed: ' . $e->getMessage();
    }
  }
}
