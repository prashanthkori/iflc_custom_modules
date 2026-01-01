<?php

namespace Drupal\iflc_misc\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\Core\Link;

/**
 * Plugin implementation of the 'iflc_link_formatter' formatter.
 *
 * @FieldFormatter(
 *   id = "iflc_link_formatter",
 *   label = @Translation("Default"),
 *   field_types = {
 *     "link"
 *   }
 * )
 */
class IflcLinkFormatter extends FormatterBase {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];

    foreach ($items as $delta => $item) {
      $url = $item->getUrl();
      $label = empty($item->title) ? $url->toString() : $item->title;
      
      $options = ['attributes' => ['class' => ['info-link']]];
      
      // Open external links in new tab
      $open_in_new_tab = strpos($url->toString(), 'insightforliving.ca') === FALSE;
      if ($open_in_new_tab) {
        $options['attributes']['target'] = '_blank';
      }

      $elements[$delta] = [
        '#type' => 'link',
        '#title' => $label,
        '#url' => $url,
        '#options' => $options,
      ];
    }

    return $elements;
  }

}
