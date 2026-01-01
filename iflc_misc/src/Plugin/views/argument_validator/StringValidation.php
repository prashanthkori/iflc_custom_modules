<?php

namespace Drupal\iflc_misc\Plugin\views\argument_validator;

use Drupal\Core\Form\FormStateInterface;
use Drupal\views\Plugin\views\argument_validator\ArgumentValidatorPluginBase;

/**
 * Validates whether an argument is a valid string from allowed values.
 *
 * @ViewsArgumentValidator(
 *   id = "string_validation",
 *   title = @Translation("String validation")
 * )
 */
class StringValidation extends ArgumentValidatorPluginBase {

  /**
   * {@inheritdoc}
   */
  protected function defineOptions() {
    $options = parent::defineOptions();
    $options['allowed_values'] = ['default' => ''];
    return $options;
  }

  /**
   * {@inheritdoc}
   */
  public function buildOptionsForm(&$form, FormStateInterface $form_state) {
    parent::buildOptionsForm($form, $form_state);
    
    $form['allowed_values'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Allowed values'),
      '#description' => $this->t('Enter one value per line.'),
      '#default_value' => $this->options['allowed_values'],
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function validateArgument($argument) {
    if (empty($this->options['allowed_values'])) {
      return TRUE;
    }

    $allowed_values = array_filter(array_map('trim', explode("\n", $this->options['allowed_values'])));
    
    return in_array($argument, $allowed_values);
  }

  /**
   * {@inheritdoc}
   */
  public function processSummaryArguments(&$args) {
    // Filter out any invalid arguments
    if (!empty($this->options['allowed_values'])) {
      $allowed_values = array_filter(array_map('trim', explode("\n", $this->options['allowed_values'])));
      $args = array_intersect($args, $allowed_values);
    }
  }

}
