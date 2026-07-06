<?php

namespace Drupal\heritage_college_ai\Service;

use Drupal\Core\Config\ConfigFactoryInterface;
use GuzzleHttp\ClientInterface;

class ClaudeClient {

  protected ClientInterface $httpClient;
  protected ConfigFactoryInterface $configFactory;

  public function __construct(ClientInterface $http_client, ConfigFactoryInterface $config_factory) {
    $this->httpClient = $http_client;
    $this->configFactory = $config_factory;
  }

  public function ask(string $prompt): string {
    $config = $this->configFactory->get('heritage_college_ai.settings');
    $api_key = $config->get('api_key');

    if (empty($api_key)) {
      return 'Claude API key is not configured.';
    }

    $response = $this->httpClient->post('https://api.anthropic.com/v1/messages', [
      'headers' => [
        'x-api-key' => $api_key,
        'anthropic-version' => '2023-06-01',
        'content-type' => 'application/json',
      ],
      'json' => [
        'model' => 'claude-3-5-sonnet-latest',
        'max_tokens' => 1200,
        'messages' => [
          [
            'role' => 'user',
            'content' => $prompt,
          ],
        ],
      ],
    ]);

    $data = json_decode($response->getBody()->getContents(), TRUE);

    return $data['content'][0]['text'] ?? 'No response returned from Claude.';
  }

}