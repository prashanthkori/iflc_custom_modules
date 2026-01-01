<?php

namespace Drupal\iflc_misc\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Plugin\Field\FieldFormatter\GenericFileFormatter;

/**
 * Plugin implementation of the 'iflc_file_formatter' formatter.
 *
 * @FieldFormatter(
 *   id = "iflc_file_formatter",
 *   label = @Translation("Friendly Label"),
 *   field_types = {
 *     "file"
 *   }
 * )
 */
class FriendlyFileFormatter extends GenericFileFormatter {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];
    $field_definition = $items->getFieldDefinition();

    foreach ($this->getEntitiesToView($items, $langcode) as $delta => $file) {
      $item = $file->_referringItem;
      
      // Use field label as description if no description is set
      $description = $field_definition->getLabel();
      
      // Set target="_blank" for specific fields
      $link_attributes = [];
      $field_name = $field_definition->getName();
      if (in_array($field_name, ['field_message_mate', 'field_tools_for_parents'])) {
        $link_attributes['target'] = '_blank';
      }

      $elements[$delta] = [
        '#theme' => 'file_link',
        '#file' => $file,
        '#description' => $description,
        '#link_attributes' => $link_attributes,
      ];
    }

    return $elements;
  }

}
