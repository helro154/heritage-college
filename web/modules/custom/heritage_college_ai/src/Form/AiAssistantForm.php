<?php

namespace Drupal\heritage_college_ai\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\heritage_college_ai\Service\ClaudeClient;
use Symfony\Component\DependencyInjection\ContainerInterface;

class AiAssistantForm extends FormBase {

  protected ClaudeClient $claudeClient;

  public function __construct(ClaudeClient $claude_client) {
    $this->claudeClient = $claude_client;
  }

  public static function create(ContainerInterface $container): self {
    return new static(
      $container->get('heritage_college_ai.claude_client')
    );
  }

  public function getFormId(): string {
    return 'heritage_college_ai_assistant_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['prompt'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Ask the Drupal AI Assistant'),
      '#description' => $this->t('Example: Suggest fields for an Event content type.'),
      '#rows' => 8,
      '#required' => TRUE,
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Ask Claude'),
      '#button_type' => 'primary',
    ];

    if ($response = $form_state->get('ai_response')) {
      $form['response'] = [
        '#type' => 'details',
        '#title' => $this->t('AI Response'),
        '#open' => TRUE,
        'content' => [
          '#markup' => '<pre>' . htmlspecialchars($response) . '</pre>',
        ],
      ];
    }

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $prompt = $form_state->getValue('prompt');
    $response = $this->claudeClient->ask($prompt);

    $form_state->set('ai_response', $response);
    $form_state->setRebuild(TRUE);
  }

}