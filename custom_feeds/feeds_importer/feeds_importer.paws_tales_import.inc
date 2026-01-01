<?php
/**
 * @file
 *  Schedules Paws & Tales broadcasts.
 */

$feeds_importer = new stdClass();
$feeds_importer->disabled = FALSE; /* Edit this to true to make a default feeds_importer disabled initially */
$feeds_importer->api_version = 1;
$feeds_importer->id = 'paws_tales_import';
$feeds_importer->config = array(
  'name' => 'Paws & Tales Scheduler',
  'description' => 'Schedule Paws & Tales episodes.',
  'fetcher' => array(
    'plugin_key' => 'FeedsFileFetcher',
    'config' => array(
      'allowed_extensions' => 'csv',
      'direct' => 0,
      'directory' => 'private://feeds',
      'allowed_schemes' => array(
        'public' => 'public',
        'private' => 'private',
      ),
    ),
  ),
  'parser' => array(
    'plugin_key' => 'FeedsCSVParser',
    'config' => array(
      'delimiter' => ',',
      'no_headers' => 0,
      'encoding' => 'UTF-8',
    ),
  ),
  'processor' => array(
    'plugin_key' => 'FeedsNodeProcessor',
    'config' => array(
      'expire' => '-1',
      'author' => '1',
      'authorize' => 1,
      'mappings' => array(
        0 => array(
          'source' => 'episode',
          'target' => 'guid',
          'unique' => 1,
        ),
        1 => array(
          'source' => 'published-date',
          'target' => 'publish_on',
          'unique' => FALSE,
        ),
      ),
      'update_existing' => '2',
      'input_format' => 'filtered_html',
      'skip_hash_check' => 0,
      'bundle' => 'paws_tales',
      'insert_new' => 1,
      'update_non_existent' => 'skip',
      'language' => 'und',
    ),
  ),
  'content_type' => '',
  'update' => 0,
  'import_period' => '-1',
  'expire_period' => 3600,
  'import_on_create' => 1,
  'process_in_background' => 0,
);
