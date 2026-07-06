<?php

namespace Drupal\heritage_college_devtools\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

class DevToolsDashboardForm extends FormBase {

  public function getFormId(): string {
    return 'heritage_college_devtools_dashboard';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['intro'] = [
      '#markup' => '<h2>Heritage College DevTools</h2><p>Developer tools for the Heritage College CMS project.</p>',
    ];

    $form['tools'] = [
      '#theme' => 'item_list',
      '#items' => [
        'AI Assistant',
        'Module Generator',
        'YAML Generator',
        'Route Explorer',
        'Service Explorer',
        'Error Inspector',
      ],
    ];

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {}

}