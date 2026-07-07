<?php

namespace Drupal\heritage_college_devtools\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class DevToolsSettingsForm extends ConfigFormBase {
  protected function getEditableConfigNames(): array {
    return ['heritage_college_devtools.settings'];
  }
  public function getFormId(): string {
    return 'heritage_college_devtools_settings_form';
  }
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('heritage_college_devtools.settings');
    $form['ai_provider'] = [
      '#type' => 'select',
      '#title' => $this->t('AI provider'),
      '#options' => ['anthropic' => 'Anthropic / Claude'],
      '#default_value' => $config->get('ai_provider') ?: 'anthropic',
    ];
    $form['anthropic_api_key'] = [
      '#type' => 'password',
      '#title' => $this->t('Anthropic API Key'),
      '#description' => $this->t('For local demo use. Do not commit real API keys.'),
      '#default_value' => $config->get('anthropic_api_key') ?: '',
    ];
    $form['anthropic_model'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Anthropic model'),
      '#default_value' => $config->get('anthropic_model') ?: 'claude-sonnet-4-5',
    ];
    $form['max_tokens'] = [
      '#type' => 'number',
      '#title' => $this->t('Max tokens'),
      '#default_value' => $config->get('max_tokens') ?: 1200,
      '#min' => 100,
      '#max' => 8000,
    ];
    return parent::buildForm($form, $form_state);
  }
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('heritage_college_devtools.settings')
      ->set('ai_provider', $form_state->getValue('ai_provider'))
      ->set('anthropic_api_key', $form_state->getValue('anthropic_api_key'))
      ->set('anthropic_model', $form_state->getValue('anthropic_model'))
      ->set('max_tokens', (int) $form_state->getValue('max_tokens'))
      ->save();
    parent::submitForm($form, $form_state);
  }
}
