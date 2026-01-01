<?php

namespace Drupal\iflc_misc\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\datetime\Plugin\Field\FieldFormatter\DateTimeDefaultFormatter;

/**
 * Plugin implementation of the 'iflc_date_range_formatter' formatter.
 *
 * @FieldFormatter(
 *   id = "iflc_date_range_formatter",
 *   label = @Translation("Pretty Date Ranges"),
 *   field_types = {
 *     "datetime",
 *     "daterange"
 *   }
 * )
 */
class PrettyDateRangeFormatter extends DateTimeDefaultFormatter {

  /**
   * {@inheritdoc}
   */
  public static function defaultSettings() {
    return [
      'format_type' => 'month_day_year',
    ] + parent::defaultSettings();
  }

  /**
   * {@inheritdoc}
   */
  public function settingsForm(array $form, FormStateInterface $form_state) {
    $form = parent::settingsForm($form, $form_state);
    
    $form['format_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Date format'),
      '#options' => [
        'month_day_year' => $this->t('Month Day, Year'),
        'short' => $this->t('Short'),
        'medium' => $this->t('Medium'),
        'long' => $this->t('Long'),
      ],
      '#default_value' => $this->getSetting('format_type'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {
    $elements = [];

    // Merge field_date items together if they are uninterrupted
    $new_date_items = $this->mergeUninterruptedDates($items);
    
    foreach ($new_date_items as $key => $new_date_item) {
      $start_date = $new_date_item['start_date'];
      $end_date = $new_date_item['end_date'];
      
      if ($start_date->format('Y-m-d') == $end_date->format('Y-m-d')) {
        // Single date
        $elements[$key] = [
          '#markup' => $start_date->format('F j, Y'),
        ];
      } else {
        // Date range
        $start_format = 'F j';
        $end_format = 'j, Y';
        
        // If different months, show month for both
        if ($start_date->format('m') != $end_date->format('m')) {
          $end_format = 'F j, Y';
        }
        
        $elements[$key] = [
          '#markup' => $start_date->format($start_format) . '-' . $end_date->format($end_format),
        ];
      }
    }

    return $elements;
  }

  /**
   * Merge uninterrupted date ranges.
   */
  private function mergeUninterruptedDates(FieldItemListInterface $items) {
    $new_date_items = [];
    $new_date_item = TRUE;

    foreach ($items as $key => $item) {
      $start_date = new \DateTime($item->value);
      $end_date = new \DateTime($item->end_value ?: $item->value);

      if ($new_date_item) {
        $current_start = $start_date;
        $current_end = $end_date;
        $new_date_item = FALSE;
      } else {
        // Check if this is an uninterrupted broadcast
        if ($this->isUninterruptedBroadcast($current_end, $start_date)) {
          $current_end = $end_date;
        } else {
          $new_date_items[] = [
            'start_date' => $current_start,
            'end_date' => $current_end,
          ];
          $current_start = $start_date;
          $current_end = $end_date;
        }
      }
    }

    // Add the last item
    if (isset($current_start)) {
      $new_date_items[] = [
        'start_date' => $current_start,
        'end_date' => $current_end,
      ];
    }

    return $new_date_items;
  }

  /**
   * Check if broadcast is uninterrupted.
   */
  private function isUninterruptedBroadcast(\DateTime $end_date, \DateTime $start_date) {
    $diff = $start_date->getTimestamp() - $end_date->getTimestamp();
    return $diff <= 86400; // 24 hours in seconds
  }

}
