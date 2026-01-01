<?php

namespace Drupal\iflc_misc\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Defines a form for configuring IFLC content settings.
 */
class ContentConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['iflc_misc.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'iflc_content_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('iflc_misc.settings');

    $form['omm_content'] = [
      '#type' => 'textarea',
      '#title' => $this->t('One-minute message description'),
      '#default_value' => $config->get('omm_content') ?: $this->t('Insights is our one-minute broadcast.'),
      '#description' => $this->t('This is the description that would display for OMM items in the search page.'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->configFactory->getEditable('iflc_misc.settings');
    
    $config
      ->set('omm_content', $form_state->getValue('omm_content'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
