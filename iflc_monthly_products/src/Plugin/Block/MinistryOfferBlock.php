<?php

namespace Drupal\iflc_monthly_products\Plugin\Block;

/**
 * @file
 * Implements the featured resource and ministry offer blocks.
 */

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\file\Entity\File;
use Drupal\image\Entity\ImageStyle;

/**
 * Provides a 'Ministry Offer' block.
 *
 * @Block(
 * id = "ministry_offer",
 * admin_label = @Translation("Ministry Offer"),
 * category = @Translation("Custom")
 * )
 */
class MinistryOfferBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'mo_0' => [
        'title' => $this->t('Ministry Offer Title'),
        'link' => '',
        'description' => $this->t('Ministry Offer Description'),
        'image' => NULL,
      ],
      'mo_1' => [
        'title' => $this->t('Ministry Offer Title'),
        'link' => '',
        'description' => $this->t('Ministry Offer Description'),
        'image' => NULL,
      ],
    ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    foreach (['mo_0', 'mo_1'] as $key => $fieldset_key) {
      $form[$fieldset_key] = [
        '#type' => 'fieldset',
        '#title' => $this->t('Ministry Offer: @month_type Months', ['@month_type' => ($key == 0 ? 'Odd' : 'Even')]),
        '#collapsible' => FALSE,
        '#collapsed' => FALSE,
      ];

      $form[$fieldset_key]['title'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product Title'),
        '#default_value' => $this->configuration[$fieldset_key]['title'],
        '#required' => TRUE,
      ];

      $form[$fieldset_key]['link'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Product Link'),
        '#default_value' => $this->configuration[$fieldset_key]['link'],
        '#required' => FALSE,
      ];

      $form[$fieldset_key]['description'] = [
        '#type' => 'textarea',
        '#title' => $this->t('Product Description'),
        '#description' => $this->t('The short description of the product. The short description can be retrieved from the store.'),
        '#default_value' => $this->configuration[$fieldset_key]['description'],
        '#required' => TRUE,
      ];

      $form[$fieldset_key]['image'] = [
        '#type' => 'managed_file',
        '#name' => $fieldset_key . '_image',
        '#title' => $this->t('Product Image'),
        '#upload_location' => 'public://ministry_offer/',
        '#default_value' => $this->configuration[$fieldset_key]['image'] ? [$this->configuration[$fieldset_key]['image']] : [],
        '#upload_validators' => [
          'file_validate_extensions' => ['gif png jpg jpeg'],
          'file_validate_size' => [2 * 1024 * 1024],
        ],
      ];
    }

    $form['mo_0']['#description'] = $this->t('This is the ministry offer for "odd" months: January, March, May, July, September, November');
    $form['mo_1']['#description'] = $this->t('This is the ministry offer for "even" months: February, April, June, August, October, December');

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    foreach (['mo_0', 'mo_1'] as $fieldset_key) {
      $this->configuration[$fieldset_key]['title'] = $form_state->getValue($fieldset_key)['title'];
      $this->configuration[$fieldset_key]['link'] = $form_state->getValue($fieldset_key)['link'];
      $this->configuration[$fieldset_key]['description'] = $form_state->getValue($fieldset_key)['description'];
      $this->configuration[$fieldset_key]['image'] = $form_state->getValue($fieldset_key)['image'][0] ?? NULL;
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $fieldset_key = 'mo_' . ((int) date('n') % 2);
    $product_title = $this->configuration[$fieldset_key]['title'];
    $product_description = $this->configuration[$fieldset_key]['description'];
    $product_image_fid = $this->configuration[$fieldset_key]['image'];
    $store_link = $this->configuration[$fieldset_key]['link'];

    $build = [
      '#theme' => 'iflc_monthly_product_block',
      '#product_title' => $product_title,
      '#product_description' => $product_description,
      '#product_link' => $store_link,
    ];

    if ($product_image_fid) {
      $file = File::load($product_image_fid);
      if ($file) {
        $build['#product_image'] = [
          '#theme' => 'image_style',
          '#style_name' => 'medium', // You can define a specific image style
          '#uri' => $file->getFileUri(),
          '#alt' => $product_title,
          '#title' => $product_title,
        ];
      }
    }

    return $build;
  }

}
