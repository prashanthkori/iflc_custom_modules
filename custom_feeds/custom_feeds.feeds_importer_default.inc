<?php

/**
 * Implements hook_feeds_importer_default().
 */
function custom_feeds_feeds_importer_default() {
  $export = [];

  // Collect all feed importers defined by this module.
  $dir = \Drupal::root() . '/' . drupal_get_path('module', 'custom_feeds') . '/feeds_importer';
  if (is_dir($dir)) {
    foreach (file_scan_directory($dir, '/^feeds_importer\..*\.inc$/') as $filepath => $file) {
      include $filepath;
      if (isset($feeds_importer)) {
        $export[$feeds_importer->id] = $feeds_importer;
      }
    }
  }

  return $export;
}
