<?php
/**
 * @file
 *  Importer for OMM broadcasts. We use this to create OMMs by bulk.
 */

$feeds_importer = new stdClass();
$feeds_importer->disabled = FALSE; /* Edit this to true to make a default feeds_importer disabled initially */
$feeds_importer->api_version = 1;
$feeds_importer->id = 'omm_import';
$feeds_importer->config = array(
  'name' => 'OMM Importer',
  'description' => 'Creates OMM broadcasts.',
  'fetcher' => array(
    'plugin_key' => 'FeedsFileFetcher',
    'config' => array(
      'allowed_extensions' => 'csv',
      'direct' => 0,
      'directory' => 'public://feeds',
      'allowed_schemes' => array(
        'public' => 'public',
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
          'source' => 'Short Feature Title',
          'target' => 'title',
          'unique' => FALSE,
        ),
        1 => array(
          'source' => 'path',
          'target' => 'path_alias',
          'unique' => FALSE,
        ),
        2 => array(
          'source' => 'published-date',
          'target' => 'guid',
          'unique' => 1,
        ),
        3 => array(
          'source' => 'published-date',
          'target' => 'created',
          'unique' => FALSE,
        ),
        4 => array(
          'source' => 'series',
          'target' => 'field_broadcast_series',
          'unique' => FALSE,
        ),
        5 => array(
          'source' => 'on-air date',
          'target' => 'field_date:start',
          'unique' => FALSE,
        ),
      ),
      'update_existing' => '2',
      'input_format' => 'filtered_html',
      'skip_hash_check' => 1,
      'bundle' => 'audio',
      'update_non_existent' => 'skip',
      'insert_new' => 1,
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
