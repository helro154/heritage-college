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

    $form['anthropic_api_key'] = [
      '#type' => 'password',
      '#title' => $this->t('Claude / Anthropic API Key'),
      '#description' => $this->t('Stored in Drupal configuration for local demo purposes. Do not commit real API keys.'),
      '#default_value' => $config->get('anthropic_api_key') ?: '',
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('heritage_college_devtools.settings')
      ->set('anthropic_api_key', $form_state->getValue('anthropic_api_key'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}