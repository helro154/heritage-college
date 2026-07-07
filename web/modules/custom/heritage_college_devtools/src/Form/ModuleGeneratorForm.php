<?php

namespace Drupal\heritage_college_devtools\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\heritage_college_devtools\Generator\ModuleGenerator;
use Symfony\Component\DependencyInjection\ContainerInterface;

class ModuleGeneratorForm extends FormBase {
  public function __construct(protected ModuleGenerator $moduleGenerator) {}
  public static function create(ContainerInterface $container): self {
    return new static($container->get('heritage_college_devtools.module_generator'));
  }
  public function getFormId(): string {
    return 'heritage_college_devtools_module_generator_form';
  }
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['machine_name'] = ['#type' => 'textfield', '#title' => $this->t('Module machine name'), '#required' => TRUE, '#default_value' => 'heritage_college_scholarships'];
    $form['module_name'] = ['#type' => 'textfield', '#title' => $this->t('Module name'), '#required' => TRUE, '#default_value' => 'Heritage College Scholarships'];
    $form['description'] = ['#type' => 'textarea', '#title' => $this->t('Description'), '#rows' => 3, '#required' => TRUE, '#default_value' => 'Provides scholarship features for Heritage College.'];
    $form['package'] = ['#type' => 'textfield', '#title' => $this->t('Package'), '#default_value' => 'Heritage College'];
    $form['actions']['submit'] = ['#type' => 'submit', '#value' => $this->t('Generate Preview'), '#button_type' => 'primary'];
    if ($output = $form_state->get('module_preview')) {
      $form['preview'] = ['#type' => 'details', '#title' => $this->t('Generated module files'), '#open' => TRUE, 'content' => ['#markup' => '<pre>' . htmlspecialchars($output, ENT_QUOTES, 'UTF-8') . '</pre>']];
    }
    return $form;
  }
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $machine = $form_state->getValue('machine_name');
    if (!preg_match('/^[a-z][a-z0-9_]*$/', $machine)) {
      $form_state->setErrorByName('machine_name', $this->t('Use lowercase letters, numbers, and underscores only.'));
    }
  }
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $form_state->set('module_preview', $this->moduleGenerator->preview($form_state->getValue('machine_name'), $form_state->getValue('module_name'), $form_state->getValue('description'), $form_state->getValue('package')));
    $form_state->setRebuild(TRUE);
  }
}
