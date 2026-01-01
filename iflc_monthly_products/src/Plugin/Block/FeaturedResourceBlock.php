<?php

namespace Drupal\iflc_monthly_products\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\file\Entity\File;
use Drupal\image\Entity\ImageStyle;

/**
 * Provides a 'Featured Resource' block.
 *
 * @Block(
 * id = "featured_resource",
 * admin_label = @Translation("Featured Resource"),
 * category = @Translation("Custom")
 * )
 */
class FeaturedResourceBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'fr_0' => [
        'title' => $this->t('Featured Resource Title'),
        'link' => '',
      ],
      'fr_1' => [
        'title' => $this->t('Featured Resource Title'),
        'link' => '',
      ],
    ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    foreach (['fr_0', 'fr_1'] as $key => $fieldset_key) {
      $form[$fieldset_key] = [
        '#type' => 'fieldset',
        '#title' => $this->t('Featured Resource: @month_type Months', ['@month_type' => ($key == 0 ? 'Odd' : 'Even')]),
        '#collapsible' => FALSE,
        '#collapsed' => FALSE,
      ];

      $form[$fieldset_key]['title'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product Title'),
        '#default_value' => $this->configuration[$fieldset_key]['title'],
        '#required' => FALSE,
      ];

      $form[$fieldset_key]['link'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product Link'),
        '#default_value' => $this->configuration[$fieldset_key]['link'],
        '#required' => FALSE,
      ];
    }

    $form['fr_0']['#description'] = $this->t('This is the featured resource for "odd" months: January, March, May, July, September, November');
    $form['fr_1']['#description'] = $this->t('This is the featured resource for "even" months: February, April, June, August, October, December');

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['fr_0', 'fr_1'] as $fieldset_key) {
      $this->configuration[$fieldset_key]['title'] = $form_state->getValue($fieldset_key)['title'];
      $this->configuration[$fieldset_key]['link'] = $form_state->getValue($fieldset_key)['link'];
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $fieldset_key = 'fr_' . ((int) date('n') % 2);
    $product_title = $this->configuration[$fieldset_key]['title'];
    $store_link = $this->configuration[$fieldset_key]['link'];

    $build = [
      '#theme' => 'iflc_featured_resource_block',
      '#product_title' => $product_title,
      '#product_link' => $store_link,
    ];

    return $build;
  }

}

