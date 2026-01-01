<?php
/**
 * @file
 *  Importer for daily (Insight for Living) broadcasts.
 *
 *  We use this to import daily broadcasts from the old site.
 */

$feeds_importer = new stdClass();
$feeds_importer->disabled = FALSE; /* Edit this to true to make a default feeds_importer disabled initially */
$feeds_importer->api_version = 1;
$feeds_importer->id = 'daily_broadcasts_import';
$feeds_importer->config = array(
  'name' => 'Daily Broadcasts Importer',
  'description' => 'Update or create daily broadcasts in bulk.',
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
      'author' => '44',
      'authorize' => 1,
      'mappings' => array(
        0 => array(
          'source' => 'path',
          'target' => 'path_alias',
          'pathauto_override' => 0,
          'unique' => 1,
          'language' => 'und',
        ),
        1 => array(
          'source' => 'title',
          'target' => 'title',
          'unique' => FALSE,
          'language' => 'und',
        ),
        2 => array(
          'source' => 'body',
          'target' => 'body',
          'unique' => FALSE,
          'language' => 'und',
        ),
        3 => array(
          'source' => 'summary',
          'target' => 'body:summary',
          'unique' => FALSE,
          'language' => 'und',
        ),
        4 => array(
          'source' => 'scripture',
          'target' => 'scripture',
          'unique' => FALSE,
          'language' => 'und',
        ),
        5 => array(
          'source' => 'custom-scripture',
          'target' => 'field_custom_scripture_markup',
          'unique' => FALSE,
          'language' => 'und',
        ),
        6 => array(
          'source' => 'purchase-link',
          'target' => 'field_purchase_link',
          'unique' => FALSE,
          'language' => 'und',
        ),
        7 => array(
          'source' => 'topics',
          'target' => 'field_topic',
          'term_search' => '0',
          'autocreate' => 1,
        ),
        8 => array(
          'source' => 'start-date',
          'target' => 'created',
          'unique' => FALSE,
          'language' => 'und',
        ),
        9 => array(
          'source' => 'start-date',
          'target' => 'field_date:start',
          'unique' => FALSE,
          'language' => 'und',
        ),
        10 => array(
          'source' => 'end-date',
          'target' => 'field_date:end',
          'unique' => FALSE,
          'language' => 'und',
        ),
        11 => array(
          'source' => 'message-mate',
          'target' => 'field_message_mate:uri',
          'unique' => FALSE,
          'language' => 'und',
        ),
        12 => array(
          'source' => 'series',
          'target' => 'field_broadcast_series',
          'term_search' => '0',
          'autocreate' => 1,
        ),
      ),
      'update_existing' => '2',
      'update_non_existent' => 'skip',
      'input_format' => 'filtered_html',
      'skip_hash_check' => 1,
      'bundle' => 'audio',
      'insert_new' => '1',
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
