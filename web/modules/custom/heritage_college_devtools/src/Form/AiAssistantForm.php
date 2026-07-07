<?php

namespace Drupal\heritage_college_devtools\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\heritage_college_devtools\AI\ProviderManager;
use Drupal\heritage_college_devtools\AI\PromptBuilder;
use Drupal\heritage_college_devtools\Inspector\ProjectInspector;
use Symfony\Component\DependencyInjection\ContainerInterface;

class AiAssistantForm extends FormBase {
  public function __construct(
    protected ProviderManager $providerManager,
    protected PromptBuilder $promptBuilder,
    protected ProjectInspector $projectInspector,
  ) {}
  public static function create(ContainerInterface $container): self {
    return new static(
      $container->get('heritage_college_devtools.provider_manager'),
      $container->get('heritage_college_devtools.prompt_builder'),
      $container->get('heritage_college_devtools.project_inspector')
    );
  }
  public function getFormId(): string {
    return 'heritage_college_devtools_ai_assistant_form';
  }
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['task_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Task type'),
      '#options' => [
        'explain_error' => 'Explain Drupal error',
        'generate_module' => 'Generate custom module',
        'generate_yaml' => 'Generate configuration YAML',
        'review_code' => 'Review Drupal code',
        'twig_help' => 'Twig/theme help',
        'views_help' => 'Views help',
      ],
    ];
    $form['prompt'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Prompt'),
      '#rows' => 8,
      '#required' => TRUE,
    ];
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Ask AI'),
      '#button_type' => 'primary',
    ];
    if ($response = $form_state->get('ai_response')) {
      $form['response'] = [
        '#type' => 'details',
        '#title' => $this->t('AI Response'),
        '#open' => TRUE,
        'content' => ['#markup' => '<pre>' . htmlspecialchars($response, ENT_QUOTES, 'UTF-8') . '</pre>'],
      ];
    }
    return $form;
  }
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $context = $this->projectInspector->summary();
    $prompt = $this->promptBuilder->build($form_state->getValue('task_type'), $form_state->getValue('prompt'), $context);
    $response = $this->providerManager->ask($prompt, $context);
    $form_state->set('ai_response', $response);
    $form_state->setRebuild(TRUE);
  }
}
